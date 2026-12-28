const CATEGORIES = [
  { name: "Burgers", img: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=80" },
  { name: "Pizza", img: "https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=700&q=80" },
  { name: "Pasta", img: "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=700&q=80" },
  { name: "Sandwiches", img: "https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=700&q=80" },
  { name: "BBQ", img: "https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=700&q=80" },
  { name: "Rice & Biryani", img: "https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=700&q=80" },
  { name: "Desserts", img: "https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=700&q=80" },
  { name: "Beverages", img: "https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=700&q=80" },
  { name: "Fast Food", img: "https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=700&q=80" }
];

const DISHES = [
  { id: 1, name: "24K Gold Wagyu & Truffle Ribeye", category: "BBQ", price: 68.00, availability: "Available", featured: true, offer: true, chef: true, ingredients: ["A5 Wagyu Ribeye", "Black Truffle", "Bone Marrow", "24K Gold Leaf"], desc: "Seared over charcoal with black truffle jus and 24K gold leaf.", images: ["https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1000&q=85", "https://images.unsplash.com/photo-1558030006-450675393462?auto=format&fit=crop&w=1000&q=85"] },
  { id: 2, name: "Royal Truffle Wagyu Burger", category: "Burgers", price: 29.50, availability: "Available", featured: true, offer: false, chef: true, ingredients: ["Wagyu Beef Patty", "Aged Comté", "Truffle Aioli", "Brioche Bun"], desc: "Double Wagyu smash patty with melted Comté cheese and black truffle aioli.", images: ["https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1000&q=85", "https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1000&q=85"] },
  { id: 3, name: "Tartufo & Burrata Wood-Fired Pizza", category: "Pizza", price: 32.00, availability: "Available", featured: true, offer: true, chef: false, ingredients: ["Sourdough Crust", "Creamy Burrata", "Truffle Cream", "Wild Mushrooms"], desc: "Wood-fired sourdough pizza topped with fresh burrata and truffle cream.", images: ["https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1000&q=85", "https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1000&q=85"] },
  { id: 4, name: "Saffron Lobster Tagliolini", category: "Pasta", price: 38.00, availability: "Limited Today", featured: true, offer: false, chef: true, ingredients: ["Fresh Tagliolini", "Lobster Tail", "Saffron Threads", "Lemon Butter"], desc: "Hand-cut pasta tossed in velvety saffron and lobster reduction.", images: ["https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1000&q=85", "https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=1000&q=85"] },
  { id: 5, name: "Kashmiri Saffron Lamb Biryani", category: "Rice & Biryani", price: 34.00, availability: "Available", featured: true, offer: true, chef: true, ingredients: ["Aged Basmati", "Tender Lamb", "Saffron Milk", "Caramelized Onions"], desc: "Aromatic slow-cooked lamb biryani layered with saffron basmati rice.", images: ["https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=1000&q=85", "https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=1000&q=85"] },
  { id: 6, name: "Valrhona Gold Lava Fondant", category: "Desserts", price: 19.50, availability: "Available", featured: true, offer: false, chef: false, ingredients: ["Valrhona Dark Chocolate", "Madagascar Vanilla Gelato", "Salted Caramel"], desc: "Warm molten dark chocolate fondant served with artisanal gelato.", images: ["https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1000&q=85"] },
  { id: 7, name: "Smoked Brisket Sourdough Club", category: "Sandwiches", price: 24.00, availability: "Available", featured: false, offer: true, chef: false, ingredients: ["Smoked Beef Brisket", "Swiss Gruyère", "Sourdough", "Herb Mayo"], desc: "Slow-smoked brisket and melted Gruyère on toasted sourdough.", images: ["https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=1000&q=85"] },
  { id: 8, name: "Blood Orange & Saffron Spritz", category: "Beverages", price: 14.00, availability: "Available", featured: false, offer: false, chef: false, ingredients: ["Blood Orange", "Saffron", "Rosemary", "Sparkling Water"], desc: "Refreshing citrus botanical spritz infused with saffron and rosemary.", images: ["https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1000&q=85"] },
  { id: 9, name: "Crispy Truffle Parmesan Tenders", category: "Fast Food", price: 21.00, availability: "Available", featured: false, offer: true, chef: false, ingredients: ["Chicken Tenderloins", "Aged Parmesan", "Truffle Honey Glaze"], desc: "Golden crispy tenders finished with parmesan and truffle honey.", images: ["https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=1000&q=85"] }
];

const ORDER_STAGES = ["Pending", "Confirmed", "Preparing", "Ready for Pickup", "Out for Delivery", "Delivered", "Cancelled"];

let state = {
  user: null,
  cart: [],
  orders: [
    { id: 101, number: "RST-50101", customer: "Guest Member", total: 68.00, status: "Preparing", items: ["1× 24K Gold Wagyu & Truffle Ribeye"] }
  ],
  selectedCategory: "All",
  onlyFeatured: false,
  onlyOffers: false,
  page: 1,
  perPage: 6,
  pendingAction: null,
  modalQty: 1,
  currentDishId: 1
};

let revChartInstance = null;
let ordChartInstance = null;
let logoutInProgress = false;

document.addEventListener("DOMContentLoaded", async () => {
  renderCategories();
  renderPopularAndSpecials();
  renderChefRecs();
  renderMenuCategoryPills();
  renderMenuCatalog();
  updateCartBadge();
  setDefaultReservationDate();
  await restoreSession();
});

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "";
}

async function apiRequest(url, method = "GET", data = null) {
  const token = csrfToken();
  const options = {
    method,
    credentials: "same-origin",
    cache: "no-store",
    headers: {
      "Accept": "application/json",
      "X-Requested-With": "XMLHttpRequest"
    }
  };

  if (method.toUpperCase() !== "GET" && method.toUpperCase() !== "HEAD") {
    if (!token) {
      throw new Error("CSRF token page par nahi mila. Page refresh karke dobara login karein.");
    }
    options.headers["X-CSRF-TOKEN"] = token;
  }

  if (data !== null) {
    options.headers["Content-Type"] = "application/json";
    options.body = JSON.stringify(data);
  }

  const response = await fetch(url, options);
  let result = {};

  try {
    result = await response.json();
  } catch (_) {
    result = {};
  }

  if (!response.ok) {
    let message = result.message || "Request failed. Please try again.";
    if (response.status === 419) {
      message = "CSRF/session mismatch (419). Page refresh karein, phir dobara login karke request submit karein.";
    }
    const error = new Error(message);
    error.errors = result.errors || {};
    error.status = response.status;
    throw error;
  }

  return result;
}

async function restoreSession() {
  try {
    const result = await apiRequest('/account');
    if (result.user) {
      state.user = result.user;
      updateNavbarAuth();
      unlockProtectedSections();
      if (state.user.role === 'admin') {
        renderProtectedAdminZone();
        loadAdminUsers();
        loadAdminRequests();
      } else {
        renderProtectedCustomerZone();
      }
    }
  } catch (_) {
    state.user = null;
    updateNavbarAuth();
  }
}

function requireAuth(actionFn, message = "Please login or register first to place orders, open your cart, or access your dashboard.") {
  if (state.user) { actionFn(); return true; }
  state.pendingAction = actionFn;
  openAuthModal("login", message);
  return false;
}

function openAuthModal(tab = "login", alertMsg = null) {
  const alert = document.getElementById("authGateAlert");
  alert.textContent = alertMsg || "Log in to your registered account, or create a new account first.";
  switchAuthTab(tab);
  bootstrap.Modal.getOrCreateInstance(document.getElementById("authGateModal")).show();
}

function switchAuthTab(tab) {
  document.getElementById("modalLoginForm").classList.toggle("d-none", tab !== "login");
  document.getElementById("modalRegisterForm").classList.toggle("d-none", tab !== "register");
  document.getElementById("tabLoginBtn").classList.toggle("active", tab === "login");
  document.getElementById("tabRegisterBtn").classList.toggle("active", tab === "register");
  clearAuthErrors();
}

function clearAuthErrors() {
  document.querySelectorAll('#authGateModal .auth-error').forEach(el => el.remove());
  document.querySelectorAll('#authGateModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
}

function showAuthError(error, formId) {
  clearAuthErrors();
  const form = document.getElementById(formId);
  const errors = error.errors || {};
  const messages = Object.values(errors).flat();
  const message = messages[0] || error.message || 'Something went wrong. Please try again.';
  const alert = document.createElement('div');
  alert.className = 'alert alert-danger auth-error py-2 small mt-2';
  alert.textContent = message;
  form.querySelector('button[type="submit"]')?.before(alert);
  const fieldMap = formId === 'modalLoginForm'
    ? { email: 'mLoginEmail', password: 'mLoginPass' }
    : { name: 'mRegName', email: 'mRegEmail', password: 'mRegPass' };
  Object.keys(errors).forEach(key => document.getElementById(fieldMap[key])?.classList.add('is-invalid'));
}

function completeAuthentication(userObj) {
  state.user = userObj;
  updateNavbarAuth();
  const authModal = document.getElementById("authGateModal");
  if (authModal && window.bootstrap?.Modal) bootstrap.Modal.getOrCreateInstance(authModal).hide();
  toast(`Welcome, ${userObj.name}!`);
  unlockProtectedSections();

  if (userObj.role === "admin") {
    state.pendingAction = null;
    renderProtectedAdminZone();
    loadAdminUsers();
    loadAdminRequests();
    document.getElementById("protected-admin-zone")?.scrollIntoView({ behavior: "smooth", block: "start" });
  } else {
    renderProtectedCustomerZone();
  }

  if (userObj.role !== 'admin' && typeof state.pendingAction === "function") {
    const fn = state.pendingAction;
    state.pendingAction = null;
    fn();
  } else if (userObj.role !== 'admin') {
    state.pendingAction = null;
    document.getElementById("protected-customer-zone")?.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

document.getElementById("modalLoginForm").addEventListener("submit", async e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;
  clearAuthErrors();
  const button = e.currentTarget.querySelector('button[type="submit"]');
  button.disabled = true;
  try {
    const result = await apiRequest('/login', 'POST', {
      email: document.getElementById('mLoginEmail').value.trim(),
      password: document.getElementById('mLoginPass').value
    });
    completeAuthentication(result.user);
  } catch (error) {
    showAuthError(error, 'modalLoginForm');
  } finally { button.disabled = false; }
});

document.getElementById("modalRegisterForm").addEventListener("submit", async e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;
  clearAuthErrors();
  const password = document.getElementById('mRegPass').value;
  const confirmation = document.getElementById('mRegPassConfirm').value;
  if (password !== confirmation) {
    showAuthError({ message: 'Password and confirmation do not match.' }, 'modalRegisterForm');
    document.getElementById('mRegPassConfirm').classList.add('is-invalid');
    return;
  }
  const button = e.currentTarget.querySelector('button[type="submit"]');
  button.disabled = true;
  try {
    const result = await apiRequest('/register', 'POST', {
      name: document.getElementById('mRegName').value.trim(),
      email: document.getElementById('mRegEmail').value.trim(),
      password,
      password_confirmation: confirmation
    });
    document.getElementById("modalRegisterForm").reset();
    document.getElementById('authGateAlert').textContent = result.message;
    switchAuthTab('login');
    document.getElementById('mLoginEmail').value = result.user.email;
    toast('Account saved in database. Please log in.');
  } catch (error) {
    showAuthError(error, 'modalRegisterForm');
  } finally { button.disabled = false; }
});

async function logoutUser() {
  if (logoutInProgress || !state.user) return;
  logoutInProgress = true;

  // Clear the visible session immediately so logout responds to the first click.
  state.user = null;
  state.cart = [];
  state.pendingAction = null;
  document.getElementById("protected-customer-zone")?.classList.remove("unlocked");
  document.getElementById("protected-admin-zone")?.classList.remove("unlocked");
  updateNavbarAuth();
  updateCartBadge();
  toast("You have logged out.");

  try {
    const result = await apiRequest('/logout', 'POST');
    if (result.csrf_token) {
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      if (csrfMeta) csrfMeta.content = result.csrf_token;
    }
  } catch (error) {
    // The browser is already logged out visually; report a server/session issue clearly.
    toast(`Logout session update failed: ${error.message}. Please refresh once.`);
  } finally {
    logoutInProgress = false;
  }
}

function updateNavbarAuth() {
  const box = document.getElementById("navAuthArea");
  const dashboardButton = document.getElementById("dashboardNavButton");
  if (!box) return;

  if (state.user) {
    box.innerHTML = `
      <button type="button" class="btn btn-outline-gold btn-sm px-3 py-2" onclick="logoutUser()">
        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
      </button>
    `;
    if (dashboardButton) dashboardButton.innerHTML = state.user.role === 'admin'
      ? '<i class="fa-solid fa-shield-halved text-saffron me-1"></i> Admin Dashboard'
      : '<i class="fa-solid fa-gauge-high text-saffron me-1"></i> My Dashboard';
  } else {
    box.innerHTML = `
      <button type="button" class="btn btn-gold btn-sm px-3 py-2" onclick="openAuthModal('login')">
        <i class="fa-regular fa-user me-1"></i> Login / Register
      </button>
    `;
    if (dashboardButton) dashboardButton.innerHTML = '<i class="fa-solid fa-gauge-high text-saffron me-1"></i> Dashboard';
  }
}

function unlockProtectedSections() {
  const customerZone = document.getElementById("protected-customer-zone");
  const adminZone = document.getElementById("protected-admin-zone");
  customerZone?.classList.remove("unlocked");
  adminZone?.classList.remove("unlocked");
  if (!state.user) return;

  if (state.user.role === "admin") {
    adminZone?.classList.add("unlocked");
  } else {
    customerZone?.classList.add("unlocked");
  }
}

function handleProtectedNav(target) {
  requireAuth(() => {
    unlockProtectedSections();
    if (state.user.role === "admin") {
      renderProtectedAdminZone();
      loadAdminUsers();
      loadAdminRequests();
      document.getElementById("protected-admin-zone")?.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
      renderProtectedCustomerZone();
      document.getElementById("protected-customer-zone")?.scrollIntoView({ behavior: "smooth", block: "start" });
    }
  }, "Please login or register first to access your Dashboard.");
}

function handleCartButtonClick() {
  requireAuth(() => {
    unlockProtectedSections();
    renderProtectedCustomerZone();
    document.getElementById("protected-customer-zone").scrollIntoView({ behavior: "smooth" });
  }, "Please login or register first to view your Cart and place orders.");
}

function handleOrderNowClick(dishId) {
  requireAuth(() => {
    addDishToCart(dishId, 1);
    unlockProtectedSections();
    renderProtectedCustomerZone();
    document.getElementById("protected-customer-zone").scrollIntoView({ behavior: "smooth" });
  }, "Please login or register first before placing an order.");
}

function handleAddToCartClick(dishId, qty = 1) {
  requireAuth(() => {
    addDishToCart(dishId, qty);
    unlockProtectedSections();
    renderProtectedCustomerZone();
  }, "Please login or register first to add items to your order cart.");
}

function addDishToCart(dishId, qty = 1) {
  const dish = DISHES.find(d => d.id === dishId);

  if (!dish || dish.availability === "Sold Out") {
    toast("Dish unavailable.");
    return;
  }

  const existing = state.cart.find(i => i.dishId === dishId);

  if (existing) {
    existing.qty += qty;
  } else {
    state.cart.push({ dishId, qty });
  }

  updateCartBadge();
  renderProtectedCustomerZone();

  toast(`Added ${qty}× ${dish.name} to cart.`);
}

function updateCartBadge() {
  const count = state.cart.reduce((s, i) => s + i.qty, 0);
  document.getElementById("navCartBadge").textContent = count;
}

function renderCategories() {
  document.getElementById("categoriesGrid").innerHTML = CATEGORIES.map(c => `
    <div class="col-6 col-md-4 col-lg-3">
      <div class="cat-tile" onclick="selectCategoryFromCard('${c.name}')">
        <img src="${c.img}" alt="${c.name}" loading="lazy" />
        <div class="cat-tile-caption">
          <h5 class="text-cream mb-0 fw-bold">${c.name}</h5>
          <small class="text-gold">View ${c.name} &rarr;</small>
        </div>
      </div>
    </div>
  `).join("");
}

function selectCategoryFromCard(catName) {
  state.selectedCategory = catName;
  state.page = 1;

  renderMenuCategoryPills();
  renderMenuCatalog();

  document.getElementById("menu-section").scrollIntoView({ behavior: "smooth" });
}

function buildDishCard(dish) {
  const stClass = dish.availability === "Available"
    ? "st-available"
    : dish.availability === "Limited Today"
      ? "st-limited"
      : "st-soldout";

  return `
    <div class="col-md-6 col-lg-4">
      <div class="dish-card">
        <div class="dish-img-box" onclick="openDishModal(${dish.id})">
          <img src="${dish.images[0]}" alt="${dish.name}" loading="lazy" />
          <span class="badge-cat">${dish.category}</span>
          <span class="badge-avail ${stClass}">${dish.availability}</span>
        </div>

        <div class="dish-card-body">
          <h5 class="text-cream fw-bold mb-1" style="cursor:pointer;" onclick="openDishModal(${dish.id})">${dish.name}</h5>
          <p class="small text-muted-lux flex-grow-1 mb-3">${dish.desc}</p>

          <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
            <span class="fs-5 fw-bold text-gold">$${dish.price.toFixed(2)}</span>

            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-gold btn-sm" onclick="openDishModal(${dish.id})">Details</button>
              <button type="button" class="btn btn-gold btn-sm" onclick="handleAddToCartClick(${dish.id})">Add to Cart</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  `;
}

function renderPopularAndSpecials() {
  document.getElementById("popularDishesGrid").innerHTML = DISHES
    .filter(d => d.featured)
    .slice(0, 6)
    .map(buildDishCard)
    .join("");

  const left = DISHES.slice(0, 5);
  const right = DISHES.slice(4, 9);

  const rowHtml = d => `
    <div class="special-row d-flex justify-content-between align-items-center gap-2">
      <div>
        <strong class="text-dark d-block" style="cursor:pointer;" onclick="openDishModal(${d.id})">${d.name}</strong>
        <small class="text-secondary">${d.category} &bull; ${d.ingredients.join(", ")}</small>
      </div>

      <div class="text-end flex-shrink-0">
        <div class="fw-bold text-saffron">$${d.price.toFixed(2)}</div>
        <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 mt-1" onclick="handleAddToCartClick(${d.id})">+ Add</button>
      </div>
    </div>
  `;

  document.getElementById("specialLeftCol").innerHTML = left.map(rowHtml).join("");
  document.getElementById("specialRightCol").innerHTML = right.map(rowHtml).join("");
}

function renderChefRecs() {
  document.getElementById("chefRecsGrid").innerHTML = DISHES
    .filter(d => d.chef)
    .slice(0, 3)
    .map(buildDishCard)
    .join("");
}

function renderMenuCategoryPills() {
  const list = ["All", ...CATEGORIES.map(c => c.name)];

  document.getElementById("menuCategoryPills").innerHTML = list.map(cat => `
    <button type="button" class="pill-btn ${state.selectedCategory === cat ? "active" : ""}" onclick="setMenuCategory('${cat}')">${cat}</button>
  `).join("");
}

function setMenuCategory(cat) {
  state.selectedCategory = cat;
  state.page = 1;

  renderMenuCategoryPills();
  renderMenuCatalog();
}

function toggleMenuFlag(flag) {
  if (flag === "featured") {
    state.onlyFeatured = !state.onlyFeatured;
    document.getElementById("btnFilterFeatured").classList.toggle("active", state.onlyFeatured);
  } else {
    state.onlyOffers = !state.onlyOffers;
    document.getElementById("btnFilterOffers").classList.toggle("active", state.onlyOffers);
  }

  state.page = 1;
  renderMenuCatalog();
}

function enableOffersFromBanner() {
  state.onlyOffers = true;
  document.getElementById("btnFilterOffers").classList.add("active");

  state.page = 1;
  renderMenuCatalog();
}

function resetAllMenuFilters() {
  state.selectedCategory = "All";
  state.onlyFeatured = false;
  state.onlyOffers = false;
  state.page = 1;

  document.getElementById("menuSearchInput").value = "";
  document.getElementById("menuSortSelect").value = "default";
  document.getElementById("btnFilterFeatured").classList.remove("active");
  document.getElementById("btnFilterOffers").classList.remove("active");

  renderMenuCategoryPills();
  renderMenuCatalog();
}

function resetMenuPageAndRender() {
  state.page = 1;
  renderMenuCatalog();
}

function renderMenuCatalog() {
  const q = (document.getElementById("menuSearchInput")?.value || "").trim().toLowerCase();
  const sort = document.getElementById("menuSortSelect")?.value || "default";

  let items = DISHES.filter(d => {
    const okCat = state.selectedCategory === "All" || d.category === state.selectedCategory;
    const okFeat = !state.onlyFeatured || d.featured;
    const okOff = !state.onlyOffers || d.offer;
    const okQ = !q ||
      d.name.toLowerCase().includes(q) ||
      d.desc.toLowerCase().includes(q) ||
      d.ingredients.join(" ").toLowerCase().includes(q);

    return okCat && okFeat && okOff && okQ;
  });

  if (sort === "price-asc") {
    items.sort((a, b) => a.price - b.price);
  }

  if (sort === "price-desc") {
    items.sort((a, b) => b.price - a.price);
  }

  const totalPages = Math.max(1, Math.ceil(items.length / state.perPage));
  state.page = Math.min(state.page, totalPages);

  const start = (state.page - 1) * state.perPage;
  const slice = items.slice(start, start + state.perPage);

  document.getElementById("menuCatalogGrid").innerHTML = slice.length
    ? slice.map(buildDishCard).join("")
    : `<div class="col-12 text-center py-5 text-muted-lux">No dishes found.</div>`;

  document.getElementById("menuStatusText").textContent =
    `Showing ${slice.length} of ${items.length} dishes • Page ${state.page} of ${totalPages}`;

  document.getElementById("menuPaginationControls").innerHTML = `
    <button type="button" class="btn btn-outline-gold btn-sm" ${state.page <= 1 ? "disabled" : ""} onclick="goMenuPage(${state.page - 1})">Previous</button>
    <span class="small text-gold fw-semibold">Page ${state.page} / ${totalPages}</span>
    <button type="button" class="btn btn-outline-gold btn-sm" ${state.page >= totalPages ? "disabled" : ""} onclick="goMenuPage(${state.page + 1})">Next</button>
  `;
}

function goMenuPage(p) {
  state.page = p;
  renderMenuCatalog();
}

function openDishModal(id) {
  const d = DISHES.find(x => x.id === id);

  if (!d) return;

  state.currentDishId = id;
  state.modalQty = 1;

  document.getElementById("modalDishTitle").textContent = d.name;

  document.getElementById("modalDishBody").innerHTML = `
    <div class="row g-4">
      <div class="col-md-6">
        <img id="mDishMainImg" src="${d.images[0]}" alt="${d.name}" class="w-100 rounded-3 mb-2" style="height:240px;object-fit:cover;" />

        <div class="d-flex gap-2">
          ${d.images.map((img, i) => `
            <img src="${img}" class="thumb-pic ${i === 0 ? "active" : ""}" onclick="switchModalImg(this, '${img}')" />
          `).join("")}
        </div>
      </div>

      <div class="col-md-6">
        <span class="badge bg-dark border border-warning text-gold mb-2">${d.category} &bull; ${d.availability}</span>
        <div class="fs-3 fw-bold text-gold mb-2">$${d.price.toFixed(2)}</div>
        <p class="small text-muted-lux">${d.desc}</p>

        <div class="small text-gold fw-semibold mb-1">Ingredients:</div>

        <div class="d-flex flex-wrap gap-1 mb-3">
          ${d.ingredients.map(ing => `<span class="badge bg-dark border border-secondary text-cream">${ing}</span>`).join("")}
        </div>

        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center bg-obsidian rounded-pill px-2 border border-warning border-opacity-25">
            <button type="button" class="btn btn-sm text-cream" onclick="changeModalQty(-1)">-</button>
            <span id="mDishQtyVal" class="px-2 fw-bold text-gold">1</span>
            <button type="button" class="btn btn-sm text-cream" onclick="changeModalQty(1)">+</button>
          </div>

          <button type="button" class="btn btn-gold flex-grow-1" onclick="addFromModal()">Add to Cart</button>
        </div>
      </div>
    </div>
  `;

  bootstrap.Modal.getOrCreateInstance(document.getElementById("dishDetailsModal")).show();
}

function switchModalImg(el, src) {
  document.getElementById("mDishMainImg").src = src;

  document.querySelectorAll("#modalDishBody .thumb-pic").forEach(t => {
    t.classList.remove("active");
  });

  el.classList.add("active");
}

function changeModalQty(delta) {
  state.modalQty = Math.max(1, state.modalQty + delta);
  document.getElementById("mDishQtyVal").textContent = state.modalQty;
}

function addFromModal() {
  const qty = state.modalQty;
  const id = state.currentDishId;

  bootstrap.Modal.getOrCreateInstance(document.getElementById("dishDetailsModal")).hide();
  handleAddToCartClick(id, qty);
}

function renderProtectedCustomerZone() {
  if (!state.user) return;

  document.getElementById("authChkName").value = state.user.name || "";
  document.getElementById("authChkEmail").value = state.user.email || "";
  document.getElementById("authChkPhone").value = state.user.phone || "";
  document.getElementById("authProfName").value = state.user.name || "";
  document.getElementById("authProfPhone").value = state.user.phone || "";

  let subtotal = 0;
  const cartBox = document.getElementById("authCartItems");

  cartBox.innerHTML = state.cart.length
    ? state.cart.map(c => {
        const d = DISHES.find(x => x.id === c.dishId);

        if (!d) return "";

        subtotal += d.price * c.qty;

        return `
          <div class="d-flex justify-content-between small py-1 border-bottom border-secondary border-opacity-25">
            <span>${c.qty}× ${d.name}</span>
            <span class="text-gold">$${(d.price * c.qty).toFixed(2)}</span>
          </div>
        `;
      }).join("")
    : `<div class="small text-muted-lux">Your cart is empty. Add dishes from the menu above.</div>`;

  const delivery = subtotal === 0 ? 0 : (subtotal >= 60 ? 0 : 5);

  document.getElementById("authSubtotal").textContent = `$${subtotal.toFixed(2)}`;
  document.getElementById("authDelivery").textContent = delivery === 0 && subtotal > 0 ? "FREE" : `$${delivery.toFixed(2)}`;
  document.getElementById("authTotal").textContent = `$${(subtotal + delivery).toFixed(2)}`;

  document.getElementById("authOrdersList").innerHTML = state.orders.map(o => `
    <div class="p-3 mb-2 rounded-3 bg-obsidian border border-secondary border-opacity-25">
      <div class="d-flex justify-content-between">
        <strong class="text-gold">${o.number}</strong>
        <span class="badge bg-warning text-dark">${o.status}</span>
      </div>

      <div class="text-muted-lux">${o.items.join(", ")}</div>
      <div class="fw-bold text-cream mt-1">Total: $${o.total.toFixed(2)} (Cash on Delivery)</div>
    </div>
  `).join("");
}

document.getElementById("authCheckoutForm").addEventListener("submit", e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;
  if (!/^[\p{L}][\p{L} .'-]{1,99}$/u.test(document.getElementById("authChkName").value.trim())) {
    document.getElementById("authChkName").setCustomValidity("Enter a valid name using letters only.");
    document.getElementById("authChkName").reportValidity();
    document.getElementById("authChkName").setCustomValidity("");
    return;
  }
  if (!/^[\p{L}][\p{L} .'-]{1,59}$/u.test(document.getElementById("authChkCity").value.trim())) {
    document.getElementById("authChkCity").setCustomValidity("City must contain letters only, not numbers.");
    document.getElementById("authChkCity").reportValidity();
    document.getElementById("authChkCity").setCustomValidity("");
    return;
  }

  if (!requireAuth(() => {}, "Please login or register first to place an order.")) return;

  if (!state.cart.length) {
    toast("Please add at least one dish to your cart first.");
    return;
  }

  let subtotal = 0;

  const itemLabels = state.cart.map(c => {
    const d = DISHES.find(x => x.id === c.dishId);
    subtotal += d.price * c.qty;

    return `${c.qty}× ${d.name}`;
  });

  const delivery = subtotal >= 60 ? 0 : 5;
  const num = "RST-" + Math.floor(10000 + Math.random() * 90000);

  state.orders.unshift({
    id: Date.now(),
    number: num,
    customer: document.getElementById("authChkName").value.trim(),
    total: subtotal + delivery,
    status: "Pending",
    items: itemLabels
  });

  state.cart = [];

  updateCartBadge();
  renderProtectedCustomerZone();

  if (state.user.role === "admin") {
    renderProtectedAdminZone();
  }

  toast(`Order ${num} placed (Cash on Delivery)!`);
});

document.getElementById("authProfileForm").addEventListener("submit", e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;

  if (!state.user) return;

  state.user.name = document.getElementById("authProfName").value.trim();
  state.user.phone = document.getElementById("authProfPhone").value.trim();

  updateNavbarAuth();
  toast("Profile updated.");
});

function renderProtectedAdminZone() {
  if (!state.user || state.user.role !== "admin") return;

  const rev = state.orders
    .filter(o => o.status !== "Cancelled")
    .reduce((s, o) => s + o.total, 0);

  document.getElementById("adminStatsRow").innerHTML = `
    <div class="col-6 col-md-3">
      <div class="glass-box p-3">
        <div class="fs-4 fw-bold text-gold">${state.orders.length}</div>
        <small class="text-muted-lux">Total Orders</small>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="glass-box p-3">
        <div class="fs-4 fw-bold text-saffron">$${rev.toFixed(2)}</div>
        <small class="text-muted-lux">Revenue</small>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="glass-box p-3">
        <div class="fs-4 fw-bold text-cream">${DISHES.length}</div>
        <small class="text-muted-lux">Menu Items</small>
      </div>
    </div>

    <div class="col-6 col-md-3">
      <div class="glass-box p-3">
        <div class="fs-4 fw-bold text-gold">${state.orders.filter(o => o.status === "Pending").length}</div>
        <small class="text-muted-lux">Pending</small>
      </div>
    </div>
  `;

  document.getElementById("adminOrdersBody").innerHTML = state.orders.map(o => `
    <tr>
      <td class="text-gold fw-bold">${o.number}</td>
      <td>${o.customer}</td>
      <td>$${o.total.toFixed(2)}</td>
      <td><span class="badge bg-warning text-dark">${o.status}</span></td>

      <td>
        <select class="form-select form-select-sm lux-select w-auto" onchange="updateAdminOrder(${o.id}, this.value)">
          ${ORDER_STAGES.map(st => `<option value="${st}" ${o.status === st ? "selected" : ""}>${st}</option>`).join("")}
        </select>
      </td>
    </tr>
  `).join("");

  const c1 = document.getElementById("revChartCanvas");
  const c2 = document.getElementById("ordChartCanvas");
  if (typeof Chart === "undefined" || !c1 || !c2) return;

  if (revChartInstance) revChartInstance.destroy();
  if (ordChartInstance) ordChartInstance.destroy();

  revChartInstance = new Chart(c1, {
    type: "line",
    data: {
      labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Today"],
      datasets: [{
        label: "Revenue ($)",
        data: [480, 620, 540, 790, 930, 1180, Math.round(rev)],
        borderColor: "#d4af37",
        backgroundColor: "rgba(212,175,55,0.16)",
        fill: true,
        tension: 0.35
      }]
    },
    options: {
      plugins: {
        legend: {
          labels: { color: "#f6f0e4" }
        }
      },
      scales: {
        x: { ticks: { color: "#a8a194" } },
        y: { ticks: { color: "#a8a194" } }
      }
    }
  });

  ordChartInstance = new Chart(c2, {
    type: "bar",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Current"],
      datasets: [{
        label: "Orders",
        data: [150, 185, 220, 205, 255, state.orders.length + 180],
        backgroundColor: "#f97316",
        borderRadius: 8
      }]
    },
    options: {
      plugins: {
        legend: {
          labels: { color: "#f6f0e4" }
        }
      },
      scales: {
        x: { ticks: { color: "#a8a194" } },
        y: { ticks: { color: "#a8a194" } }
      }
    }
  });
}

function updateAdminOrder(id, status) {
  const o = state.orders.find(x => x.id === id);

  if (o) {
    o.status = status;

    renderProtectedCustomerZone();
    renderProtectedAdminZone();

    toast(`Order ${o.number} status: ${status}`);
  }
}


async function loadAdminUsers() {
  if (!state.user || state.user.role !== 'admin') return;
  const body = document.getElementById('adminUsersBody');
  const summary = document.getElementById('adminUserSummary');
  if (!body || !summary) return;
  try {
    const result = await apiRequest('/admin/users');
    summary.textContent = `Total accounts: ${result.total} | Customers: ${result.customers} | Admins: ${result.admins}`;
    body.innerHTML = result.users.map(user => `
      <tr>
        <td>${user.id}</td><td>${escapeHtml(user.name)}</td><td>${escapeHtml(user.email)}</td>
        <td>${escapeHtml(user.phone || '—')}</td>
        <td><span class="badge ${user.role === 'admin' ? 'bg-warning text-dark' : 'bg-secondary'}">${escapeHtml(user.role)}</span></td>
        <td>${new Date(user.created_at).toLocaleString()}</td>
      </tr>`).join('') || '<tr><td colspan="6">No accounts found.</td></tr>';
  } catch (error) {
    summary.textContent = error.message;
    body.innerHTML = '<tr><td colspan="6">Could not load users.</td></tr>';
  }
}


async function submitAdminRequest() {
  if (!state.user || state.user.role !== 'customer') {
    toast('Please log in with a customer account first.');
    return;
  }

  const button = document.getElementById('adminRequestButton');
  const status = document.getElementById('adminRequestStatus');
  if (!button || !status) return;

  button.disabled = true;
  status.textContent = 'Submitting your request...';

  try {
    const result = await apiRequest('/admin-requests', 'POST');
    status.textContent = result.message || 'Your request has been submitted.';
    button.textContent = 'Request Pending';
    toast('Admin access request submitted.');
  } catch (error) {
    status.textContent = error.message;
    if (error.status === 409) {
      button.textContent = 'Request Pending';
    } else {
      button.disabled = false;
    }
  }
}

async function loadAdminRequests() {
  const panel = document.getElementById('adminRequestsPanel');
  const body = document.getElementById('adminRequestsBody');
  const summary = document.getElementById('adminRequestSummary');

  if (!panel || !body || !summary) return;
  if (!state.user || state.user.email !== 'haya@gmail.com') {
    panel.classList.add('d-none');
    return;
  }

  panel.classList.remove('d-none');
  summary.textContent = 'Loading requests...';

  try {
    const result = await apiRequest('/admin/requests');
    const requests = result.requests || [];
    summary.textContent = `${requests.length} request(s)`;

    body.innerHTML = requests.map(item => `
      <tr>
        <td>${item.id}</td>
        <td>${escapeHtml(item.name)}</td>
        <td>${escapeHtml(item.email)}</td>
        <td><span class="badge ${item.status === 'approved' ? 'bg-success' : item.status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark'}">${escapeHtml(item.status)}</span></td>
        <td>${new Date(item.created_at).toLocaleString()}</td>
        <td>
          ${item.status === 'pending' ? `
            <button type="button" class="btn btn-success btn-sm me-1" onclick="updateAdminRequest(${item.id}, 'approved')">Approve</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="updateAdminRequest(${item.id}, 'rejected')">Reject</button>
          ` : 'Processed'}
        </td>
      </tr>
    `).join('') || '<tr><td colspan="6" class="text-center">No admin access requests yet.</td></tr>';
  } catch (error) {
    summary.textContent = error.message;
    body.innerHTML = '<tr><td colspan="6" class="text-center">Could not load requests.</td></tr>';
  }
}

async function updateAdminRequest(id, status) {
  if (!state.user || state.user.email !== 'haya@gmail.com') {
    toast('Only the Main Admin can process requests.');
    return;
  }

  try {
    const result = await apiRequest(`/admin/requests/${id}`, 'PATCH', { status });
    toast(result.message || `Request ${status}.`);
    await loadAdminRequests();
    await loadAdminUsers();
  } catch (error) {
    toast(error.message);
  }
}

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
}

function setDefaultReservationDate() {
  const el = document.getElementById("resDate");

  if (el) {
    const tomorrow = new Date(Date.now() + 86400000).toISOString().split("T")[0];
    el.min = tomorrow;
    el.value = tomorrow;
  }
}

document.getElementById("homeReservationForm").addEventListener("submit", e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;

  const name = document.getElementById("resName").value.trim();
  const date = document.getElementById("resDate").value;
  const time = document.getElementById("resTime").value;
  const guests = document.getElementById("resGuests").value;

  document.getElementById("recentReservationNotice").innerHTML =
    `<i class="fa-solid fa-circle-check me-1"></i> Reservation requested for <strong>${name}</strong> (${guests}) on <strong>${date}</strong> at <strong>${time}</strong>.`;

  e.target.reset();
  setDefaultReservationDate();

  toast("Table reservation submitted!");
});

document.getElementById("contactForm").addEventListener("submit", e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;

  e.target.reset();
  toast("Thank you! Your message has been sent to RESTROVA.");
});

document.getElementById("newsletterForm").addEventListener("submit", e => {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;

  e.target.reset();
  toast("Subscribed to RESTROVA seasonal updates!");
});

function toast(msg) {
  const box = document.getElementById("toastBox");
  const el = document.createElement("div");

  el.className = "lux-toast";
  el.innerHTML = `<i class="fa-solid fa-crown text-gold"></i><span>${msg}</span>`;

  box.appendChild(el);

  setTimeout(() => {
    el.style.opacity = "0";
    el.style.transition = "opacity 0.25s ease";

    setTimeout(() => el.remove(), 250);
  }, 2800);
}