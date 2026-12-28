<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminRequestController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return response()->json([
                'message' => 'Only customers can request admin access.'
            ], 403);
        }

        $existingRequest = DB::table('admin_requests')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return response()->json([
                'message' => 'Your admin request is already pending.'
            ], 409);
        }

        DB::table('admin_requests')->insert([
            'user_id' => $user->id,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Your admin request has been submitted successfully.'
        ], 201);
    }

    public function index()
    {
        abort_unless(
            Auth::check() && Auth::user()->email === 'haya@gmail.com',
            403,
            'Only the Main Admin can view requests.'
        );

        $requests = DB::table('admin_requests')
            ->join('users', 'admin_requests.user_id', '=', 'users.id')
            ->select(
                'admin_requests.id',
                'admin_requests.status',
                'admin_requests.created_at',
                'users.name',
                'users.email'
            )
            ->latest('admin_requests.created_at')
            ->get();

        return response()->json([
            'requests' => $requests
        ]);
    }

    public function update(Request $request, $id)
    {
        abort_unless(
            Auth::check() && Auth::user()->email === 'haya@gmail.com',
            403,
            'Only the Main Admin can approve or reject requests.'
        );

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $result = DB::transaction(function () use ($id, $validated) {
            $adminRequest = DB::table('admin_requests')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$adminRequest || $adminRequest->status !== 'pending') {
                return false;
            }

            if ($validated['status'] === 'approved') {
                User::where('id', $adminRequest->user_id)
                    ->update(['role' => 'admin']);
            }

            DB::table('admin_requests')
                ->where('id', $id)
                ->update([
                    'status' => $validated['status'],
                    'updated_at' => now(),
                ]);

            return true;
        });

        if (!$result) {
            return response()->json([
                'message' => 'Request not found or already processed.'
            ], 404);
        }

        return response()->json([
            'message' => 'Admin request ' . $validated['status'] . ' successfully.'
        ]);
    }
}
