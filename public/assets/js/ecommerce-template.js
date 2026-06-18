(function () {
    "use strict";

    const money = new Intl.NumberFormat("en-US", {
        style: "currency",
        currency: "USD",
    });

    const storageKeys = {
        cart: "luma-commerce-demo-cart",
        favorites: "luma-commerce-demo-favorites",
        profile: "luma-commerce-demo-profile",
        addresses: "luma-commerce-demo-addresses",
        orders: "luma-commerce-demo-orders",
        history: "luma-commerce-demo-history",
    };

    const productCards = Array.from(document.querySelectorAll("[data-product-id]"));
    const catalogCards = productCards.filter((card) => card.hasAttribute("data-catalog-product"));
    const searchInput = document.querySelector("#productSearch");
    const categoryButtons = Array.from(document.querySelectorAll("[data-category-filter]"));
    const productEmpty = document.querySelector("[data-product-empty]");
    const cartDrawer = document.querySelector("[data-cart-drawer]");
    const cartItems = document.querySelector("[data-cart-items]");
    const cartEmpty = document.querySelector("[data-cart-empty]");
    const cartCount = document.querySelector("[data-cart-count]");
    const wishlistCount = document.querySelector("[data-wishlist-count]");
    const accountOrders = document.querySelector("[data-account-orders]");
    const accountFavorites = document.querySelector("[data-account-favorites]");
    const accountAddresses = document.querySelector("[data-account-addresses]");
    const subtotalNode = document.querySelector("[data-cart-subtotal]");
    const shippingNode = document.querySelector("[data-cart-shipping]");
    const totalNode = document.querySelector("[data-cart-total]");
    const checkoutPanel = document.querySelector("[data-checkout-panel]");
    const accountModal = document.querySelector("[data-account-modal]");
    const toastNode = document.querySelector("[data-commerce-toast]");
    const paginatedSections = Array.from(document.querySelectorAll("[data-section-pagination]"));
    const detailProduct = document.querySelector("[data-product-detail]");
    const profileTitle = document.querySelector("[data-profile-title]");
    const profileCardName = document.querySelector("[data-profile-card-name]");
    const profileAvatar = document.querySelector("[data-profile-avatar]");
    const profileSummaryEmail = document.querySelector("[data-profile-summary-email]");
    const profileSummaryPhone = document.querySelector("[data-profile-summary-phone]");
    const profileForm = document.querySelector("[data-profile-form]");
    const addressList = document.querySelector("[data-address-list]");
    const addressForm = document.querySelector("[data-address-form]");
    const addressToggle = document.querySelector("[data-address-toggle]");
    const orderList = document.querySelector("[data-order-list]");
    const historySection = document.querySelector("[data-history-section]");
    const historyList = document.querySelector("[data-history-list]");
    const profileFavoritesList = document.querySelector("[data-profile-favorites-list]");

    let selectedCategory = "all";
    let favoriteOnly = false;
    let toastTimeout = null;

    const readJson = (key, fallback) => {
        try {
            return JSON.parse(window.localStorage.getItem(key)) ?? fallback;
        } catch (error) {
            return fallback;
        }
    };

    const writeJson = (key, value) => {
        try {
            window.localStorage.setItem(key, JSON.stringify(value));
        } catch (error) {
            // Storage can be unavailable in some embedded previews.
        }
    };

    const hasStoredValue = (key) => {
        try {
            return window.localStorage.getItem(key) !== null;
        } catch (error) {
            return false;
        }
    };

    const escapeHtml = (value) =>
        String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");

    const productCatalog = new Map();
    productCards.forEach((card) => {
        if (!productCatalog.has(card.dataset.productId)) {
            productCatalog.set(card.dataset.productId, productFromCard(card));
        }
    });

    const defaultFavoriteIds = ["aurora-table-lamp", "linen-scent-candle"].filter((id) => productCatalog.has(id));
    const defaultHistoryIds = ["modular-desk-tray", "weekender-organizer"].filter((id) => productCatalog.has(id));
    const defaultProfile = {
        name: "Amina Hassan",
        email: "buyer@example.com",
        phone: "+971 50 482 1190",
    };
    const defaultAddresses = [
        {
            id: "home",
            label: "Home",
            recipient: "Amina Hassan",
            phone: "+971 50 482 1190",
            city: "Dubai",
            building: "Building 7, Luma Residence",
            unit: "Apt 1204, Floor 12",
            street: "Dubai Design District",
            notes: "Call when arriving at reception.",
            isDefault: true,
        },
        {
            id: "office",
            label: "Office",
            recipient: "Amina Hassan",
            phone: "+971 52 771 0048",
            city: "Dubai",
            building: "Creative Hub Tower",
            unit: "Suite 604",
            street: "Business Bay",
            notes: "Deliver between 10 AM and 5 PM.",
            isDefault: false,
        },
    ];
    const defaultOrders = [
        {
            id: "LMA-2048",
            date: "17 Jun 2026",
            status: "Out for delivery",
            progress: 3,
            eta: "Today, 6:00 PM",
            total: 102,
            address: "Home",
            items: ["Aurora Table Lamp", "Linen Scent Candle"],
        },
        {
            id: "LMA-2036",
            date: "04 Jun 2026",
            status: "Delivered",
            progress: 4,
            eta: "Delivered 05 Jun 2026",
            total: 86,
            address: "Office",
            items: ["Modular Desk Tray", "Focus Tea Ritual"],
        },
    ];

    if (!hasStoredValue(storageKeys.favorites)) {
        writeJson(storageKeys.favorites, defaultFavoriteIds);
    }

    if (!hasStoredValue(storageKeys.profile)) {
        writeJson(storageKeys.profile, defaultProfile);
    }

    if (!hasStoredValue(storageKeys.addresses)) {
        writeJson(storageKeys.addresses, defaultAddresses);
    }

    if (!hasStoredValue(storageKeys.orders)) {
        writeJson(storageKeys.orders, defaultOrders);
    }

    if (!hasStoredValue(storageKeys.history)) {
        writeJson(storageKeys.history, defaultHistoryIds);
    }

    let cart = readJson(storageKeys.cart, {});
    let favorites = new Set(readJson(storageKeys.favorites, []));
    let profile = readJson(storageKeys.profile, defaultProfile);
    let addresses = readJson(storageKeys.addresses, defaultAddresses);
    let orders = readJson(storageKeys.orders, defaultOrders);
    let history = readJson(storageKeys.history, defaultHistoryIds);

    function showToast(message) {
        if (!toastNode) return;
        toastNode.textContent = message;
        toastNode.classList.add("show");
        window.clearTimeout(toastTimeout);
        toastTimeout = window.setTimeout(() => {
            toastNode.classList.remove("show");
        }, 2600);
    }

    function productFromCard(card) {
        return {
            id: card.dataset.productId,
            name: card.dataset.productName,
            category: card.dataset.productCategory,
            price: Number(card.dataset.productPrice),
            image: card.dataset.productImage,
        };
    }

    function updateFavoriteButtons() {
        productCards.forEach((card) => {
            const buttons = Array.from(document.querySelectorAll(`[data-product-id="${card.dataset.productId}"] [data-favorite-btn]`));
            const isFavorite = favorites.has(card.dataset.productId);
            buttons.forEach((button) => {
                const icon = button.querySelector("i");
                button.classList.toggle("active", isFavorite);
                button.setAttribute("aria-pressed", isFavorite ? "true" : "false");
                if (icon) {
                    icon.className = isFavorite ? "bi bi-heart-fill" : "bi bi-heart";
                }
            });
        });

        const count = favorites.size;
        if (wishlistCount) wishlistCount.textContent = String(count);
        if (accountFavorites) accountFavorites.textContent = String(count);
    }

    function getPaginationItems(section) {
        return Array.from(section.querySelectorAll("[data-page-item]"));
    }

    function getPaginationControls(section) {
        return section.querySelector("[data-pagination-controls]");
    }

    function getEligibleItems(section) {
        return getPaginationItems(section).filter((item) => item.dataset.filterHidden !== "true");
    }

    function renderPagination(section, requestedPage) {
        const pageSize = Number(section.dataset.pageSize || 6);
        const controls = getPaginationControls(section);
        const items = getPaginationItems(section);
        const eligible = getEligibleItems(section);
        const totalPages = Math.max(1, Math.ceil(eligible.length / pageSize));
        const currentPage = Math.min(Math.max(Number(requestedPage || section.dataset.currentPage || 1), 1), totalPages);
        const start = (currentPage - 1) * pageSize;
        const end = start + pageSize;

        section.dataset.currentPage = String(currentPage);
        items.forEach((item) => {
            item.hidden = true;
        });
        eligible.slice(start, end).forEach((item) => {
            item.hidden = false;
        });

        if (!controls) return;
        controls.innerHTML = "";

        const prevButton = document.createElement("button");
        prevButton.className = "pager-button";
        prevButton.type = "button";
        prevButton.textContent = "Prev";
        prevButton.disabled = currentPage === 1;
        prevButton.addEventListener("click", () => renderPagination(section, currentPage - 1));

        const status = document.createElement("span");
        status.className = "pager-status";
        status.dataset.paginationStatus = "";
        status.textContent = `Page ${currentPage} of ${totalPages}`;

        const nextButton = document.createElement("button");
        nextButton.className = "pager-button";
        nextButton.type = "button";
        nextButton.textContent = "Next";
        nextButton.disabled = currentPage === totalPages;
        nextButton.addEventListener("click", () => renderPagination(section, currentPage + 1));

        controls.append(prevButton);

        for (let page = 1; page <= totalPages; page += 1) {
            const pageButton = document.createElement("button");
            pageButton.className = `pager-button${page === currentPage ? " active" : ""}`;
            pageButton.type = "button";
            pageButton.textContent = String(page);
            pageButton.setAttribute("aria-label", `Go to page ${page}`);
            pageButton.addEventListener("click", () => renderPagination(section, page));
            controls.append(pageButton);
        }

        controls.append(status, nextButton);
    }

    function renderAllPagination(resetProductsPage = false) {
        paginatedSections.forEach((section) => {
            const isProductSection = Boolean(section.querySelector("[data-product-grid]"));
            renderPagination(section, resetProductsPage && isProductSection ? 1 : Number(section.dataset.currentPage || 1));
        });

        if (window.AOS) {
            window.AOS.refreshHard();
        }
    }

    function filterProducts(resetProductsPage = true) {
        const query = (searchInput?.value || "").trim().toLowerCase();
        let visibleCount = 0;

        catalogCards.forEach((card) => {
            const name = card.dataset.productName.toLowerCase();
            const category = card.dataset.productCategory;
            const text = card.textContent.toLowerCase();
            const matchesSearch = !query || name.includes(query) || text.includes(query);
            const matchesCategory = selectedCategory === "all" || category === selectedCategory;
            const matchesFavorite = !favoriteOnly || favorites.has(card.dataset.productId);
            const shouldShow = matchesSearch && matchesCategory && matchesFavorite;

            card.dataset.filterHidden = shouldShow ? "false" : "true";
            if (shouldShow) visibleCount += 1;
        });

        if (productEmpty) {
            productEmpty.hidden = visibleCount > 0;
            const title = productEmpty.querySelector("h3");
            const copy = productEmpty.querySelector("p");
            if (favoriteOnly) {
                if (title) title.textContent = "No favorites yet";
                if (copy) copy.textContent = "Save products with the heart button and they will appear here.";
            } else {
                if (title) title.textContent = "No products found";
                if (copy) copy.textContent = "Try another search or category.";
            }
        }

        renderAllPagination(resetProductsPage);
    }

    function setCategory(category) {
        selectedCategory = category;
        favoriteOnly = false;

        categoryButtons.forEach((button) => {
            const isActive = button.dataset.categoryFilter === category;
            button.classList.toggle("active", isActive);
            button.setAttribute("aria-pressed", isActive ? "true" : "false");
        });

        filterProducts();
    }

    function cartArray() {
        return Object.values(cart);
    }

    function cartTotals() {
        const subtotal = cartArray().reduce((sum, item) => sum + item.price * item.qty, 0);
        const shipping = subtotal > 0 ? 8 : 0;
        return {
            subtotal,
            shipping,
            total: subtotal + shipping,
            count: cartArray().reduce((sum, item) => sum + item.qty, 0),
        };
    }

    function renderCart() {
        const totals = cartTotals();

        if (cartCount) cartCount.textContent = String(totals.count);
        if (subtotalNode) subtotalNode.textContent = money.format(totals.subtotal);
        if (shippingNode) shippingNode.textContent = money.format(totals.shipping);
        if (totalNode) totalNode.textContent = money.format(totals.total);
        if (cartEmpty) cartEmpty.hidden = totals.count > 0;
        if (!cartItems) return;

        cartItems.innerHTML = "";

        cartArray().forEach((item) => {
            const row = document.createElement("article");
            row.className = "cart-item";
            row.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div>
                    <h3>${item.name}</h3>
                    <span>${money.format(item.price)} each</span>
                    <div class="cart-qty" aria-label="${item.name} quantity">
                        <button type="button" data-cart-decrease="${item.id}" aria-label="Decrease ${item.name}">-</button>
                        <strong>${item.qty}</strong>
                        <button type="button" data-cart-increase="${item.id}" aria-label="Increase ${item.name}">+</button>
                    </div>
                </div>
                <button class="remove-cart-item" type="button" data-cart-remove="${item.id}" aria-label="Remove ${item.name}">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            cartItems.appendChild(row);
        });
    }

    function saveCart() {
        writeJson(storageKeys.cart, cart);
        renderCart();
    }

    function openCart() {
        if (!cartDrawer) return;
        cartDrawer.classList.add("open");
        cartDrawer.setAttribute("aria-hidden", "false");
    }

    function closeCart() {
        if (!cartDrawer) return;
        cartDrawer.classList.remove("open");
        cartDrawer.setAttribute("aria-hidden", "true");
    }

    function addToCart(card) {
        const product = productFromCard(card);
        addToHistory(product.id);
        cart[product.id] = cart[product.id] || { ...product, qty: 0 };
        cart[product.id].qty += 1;
        saveCart();
        showToast(`${product.name} added to cart.`);
        openCart();
    }

    function toggleFavorite(card) {
        const product = productFromCard(card);
        addToHistory(product.id);
        if (favorites.has(product.id)) {
            favorites.delete(product.id);
            showToast(`${product.name} removed from favorites.`);
        } else {
            favorites.add(product.id);
            showToast(`${product.name} saved to favorites.`);
        }
        writeJson(storageKeys.favorites, Array.from(favorites));
        updateFavoriteButtons();
        renderProfileFavorites();
        filterProducts(false);
    }

    function openPanel(panel) {
        if (!panel) return;
        panel.hidden = false;
    }

    function closePanel(panel) {
        if (!panel) return;
        panel.hidden = true;
    }

    function showFavorites() {
        favoriteOnly = true;
        selectedCategory = "all";
        categoryButtons.forEach((button) => {
            const isActive = button.dataset.categoryFilter === "all";
            button.classList.toggle("active", isActive);
            button.setAttribute("aria-pressed", isActive ? "true" : "false");
        });
        if (searchInput) searchInput.value = "";
        document.querySelector("#products")?.scrollIntoView({ behavior: "smooth", block: "start" });
        filterProducts();
    }

    function getProfileProducts(ids) {
        return ids.map((id) => productCatalog.get(id)).filter(Boolean);
    }

    function renderMiniProductList(node, ids, emptyText) {
        if (!node) return;
        const products = getProfileProducts(ids);

        if (!products.length) {
            node.innerHTML = `<div class="empty-profile-state">${escapeHtml(emptyText)}</div>`;
            return;
        }

        node.innerHTML = products.map((product) => `
            <article class="mini-product-row">
                <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}">
                <div>
                    <h4>${escapeHtml(product.name)}</h4>
                    <p>${escapeHtml(product.category)} / ${money.format(product.price)}</p>
                </div>
                <strong>${money.format(product.price)}</strong>
            </article>
        `).join("");
    }

    function renderProfile() {
        profile = { ...defaultProfile, ...profile };

        if (profileTitle) profileTitle.textContent = profile.name;
        if (profileCardName) profileCardName.textContent = profile.name;
        if (profileAvatar) {
            profileAvatar.textContent = profile.name
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map((part) => part.charAt(0).toUpperCase())
                .join("") || "LC";
        }
        if (profileSummaryEmail) profileSummaryEmail.textContent = profile.email;
        if (profileSummaryPhone) profileSummaryPhone.textContent = profile.phone;
        if (accountOrders) accountOrders.textContent = String(orders.length);
        if (accountAddresses) accountAddresses.textContent = String(addresses.length);

        const nameInput = profileForm?.querySelector("[data-profile-name]");
        const emailInput = profileForm?.querySelector("[data-profile-email]");
        const phoneInput = profileForm?.querySelector("[data-profile-phone]");
        if (nameInput) nameInput.value = profile.name;
        if (emailInput) emailInput.value = profile.email;
        if (phoneInput) phoneInput.value = profile.phone;

        renderAddresses();
        renderOrders();
        renderHistory();
        renderProfileFavorites();
    }

    function renderAddresses() {
        if (!addressList) return;

        if (!addresses.length) {
            addressList.innerHTML = '<div class="empty-profile-state">No saved addresses yet.</div>';
            return;
        }

        addressList.innerHTML = addresses.map((address) => `
            <article class="address-card${address.isDefault ? " default-address" : ""}" data-address-id="${escapeHtml(address.id)}">
                <header class="address-card-main">
                    <span class="address-card-icon"><i class="bi bi-house-door"></i></span>
                    <div>
                        <h4>${escapeHtml(address.label)}</h4>
                        <p>${escapeHtml(address.recipient)}</p>
                    </div>
                    <span class="profile-tag">${address.isDefault ? "Default" : "Saved"}</span>
                </header>
                <dl class="address-card-grid">
                    <div>
                        <dt>Phone</dt>
                        <dd>${escapeHtml(address.phone)}</dd>
                    </div>
                    <div>
                        <dt>City</dt>
                        <dd>${escapeHtml(address.city)}</dd>
                    </div>
                    <div>
                        <dt>Address</dt>
                        <dd>${escapeHtml(address.street)}, ${escapeHtml(address.building)}, ${escapeHtml(address.unit)}, ${escapeHtml(address.city)}</dd>
                    </div>
                    <div>
                        <dt>Delivery notes</dt>
                        <dd>${escapeHtml(address.notes)}</dd>
                    </div>
                </dl>
                <div class="address-actions">
                    ${address.isDefault ? "" : `<button class="commerce-btn commerce-btn-soft mini-action" type="button" data-address-default="${escapeHtml(address.id)}">Make default</button>`}
                    <button class="commerce-btn commerce-btn-soft mini-action" type="button" data-address-remove="${escapeHtml(address.id)}">Remove</button>
                </div>
            </article>
        `).join("");
    }

    function renderOrders() {
        if (!orderList) return;

        if (!orders.length) {
            orderList.innerHTML = '<div class="empty-profile-state">No orders to track yet.</div>';
            return;
        }

        const steps = ["Placed", "Packed", "Shipped", "Delivered"];
        orderList.innerHTML = orders.map((order) => `
            <article class="order-card">
                <header>
                    <div>
                        <h4>Order #${escapeHtml(order.id)}</h4>
                        <p>${escapeHtml(order.date)} / ${escapeHtml(order.items.join(", "))}</p>
                    </div>
                    <span class="order-status${order.status.toLowerCase() === "delivered" ? " delivered" : ""}">${escapeHtml(order.status)}</span>
                </header>
                <div class="order-track" aria-label="Order ${escapeHtml(order.id)} progress">
                    ${steps.map((step, index) => `<span class="${index < order.progress ? "done" : ""}">${step}</span>`).join("")}
                </div>
                <dl>
                    <div>
                        <dt>ETA</dt>
                        <dd>${escapeHtml(order.eta)}</dd>
                    </div>
                    <div>
                        <dt>Ship to</dt>
                        <dd>${escapeHtml(order.address)}</dd>
                    </div>
                    <div>
                        <dt>Total</dt>
                        <dd>${money.format(order.total)}</dd>
                    </div>
                </dl>
            </article>
        `).join("");
    }

    function renderHistory() {
        const cleanedHistory = history.filter((id) => productCatalog.has(id));
        if (cleanedHistory.length !== history.length) {
            history = cleanedHistory;
            writeJson(storageKeys.history, history);
        }

        if (historySection) historySection.hidden = history.length === 0;
        renderMiniProductList(historyList, history, "No viewed products yet.");
    }

    function addToHistory(productId) {
        if (!productCatalog.has(productId)) return;
        history = [productId, ...history.filter((id) => id !== productId)].slice(0, 8);
        writeJson(storageKeys.history, history);
        renderHistory();
    }

    function renderProfileFavorites() {
        renderMiniProductList(profileFavoritesList, Array.from(favorites), "No favorite products yet.");
    }

    function saveProfile() {
        writeJson(storageKeys.profile, profile);
        renderProfile();
    }

    function saveAddresses() {
        writeJson(storageKeys.addresses, addresses);
        renderAddresses();
        if (accountAddresses) accountAddresses.textContent = String(addresses.length);
    }

    function saveOrders() {
        writeJson(storageKeys.orders, orders);
        renderOrders();
        if (accountOrders) accountOrders.textContent = String(orders.length);
    }

    function createAddressId(label) {
        const base = String(label || "address").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "") || "address";
        return `${base}-${Date.now().toString(36)}`;
    }

    function createDemoOrder() {
        const items = cartArray();
        if (!items.length) return;

        const defaultAddress = addresses.find((address) => address.isDefault) || addresses[0];
        orders = [
            {
                id: `LMA-${Math.floor(3000 + Math.random() * 6000)}`,
                date: "18 Jun 2026",
                status: "Placed",
                progress: 1,
                eta: "Processing now",
                total: cartTotals().total,
                address: defaultAddress?.label || "Saved address",
                items: items.map((item) => item.name),
            },
            ...orders,
        ];
        saveOrders();
    }

    function initPoll() {
        document.querySelectorAll("[data-poll-option]").forEach((option) => {
            option.addEventListener("click", () => {
                document.querySelectorAll("[data-poll-option]").forEach((item) => item.classList.remove("active"));
                option.classList.add("active");
                const votes = Math.min(Number(option.dataset.votes || 0) + 6, 100);
                const score = option.querySelector("strong");
                const bar = option.querySelector("i");
                if (score) score.textContent = `${votes}%`;
                if (bar) bar.style.setProperty("--poll-width", `${votes}%`);
                showToast(`Vote saved for ${option.querySelector("span")?.textContent || "this option"}.`);
            });
        });
    }

    function initScrollStory() {
        const steps = Array.from(document.querySelectorAll("[data-story-step]"));
        const progress = document.querySelector("[data-story-progress]");
        const sceneCard = document.querySelector("[data-story-scene-card]");
        if (!steps.length || !sceneCard) return;

        const updateStory = () => {
            const viewportCenter = window.innerHeight * 0.52;
            let activeIndex = 0;

            steps.forEach((step, index) => {
                const rect = step.getBoundingClientRect();
                const distance = Math.abs(rect.top + rect.height * 0.5 - viewportCenter);
                const activeDistance = Math.abs(steps[activeIndex].getBoundingClientRect().top + steps[activeIndex].getBoundingClientRect().height * 0.5 - viewportCenter);
                if (distance < activeDistance) activeIndex = index;
            });

            steps.forEach((step, index) => step.classList.toggle("active", index === activeIndex));

            const activeStep = steps[activeIndex];
            const icon = activeStep.dataset.storyIcon || "bi-compass";
            const title = activeStep.dataset.storyTitle || "Discover";
            sceneCard.innerHTML = `<i class="bi ${icon}"></i><strong>${title}</strong><small>Step ${activeIndex + 1} of ${steps.length}</small>`;
            sceneCard.style.setProperty("--story-rotate", `${-5 + activeIndex * 3}deg`);
            sceneCard.style.setProperty("--story-scale", `${1 + activeIndex * 0.025}`);

            if (progress) {
                progress.style.width = `${((activeIndex + 1) / steps.length) * 100}%`;
            }
        };

        updateStory();
        window.addEventListener("scroll", updateStory, { passive: true });
        window.addEventListener("resize", updateStory);
    }

    function initHeroCanvas() {
        const canvas = document.querySelector("[data-orbit-canvas]");
        if (!canvas) return;

        const context = canvas.getContext("2d");
        const particles = Array.from({ length: 44 }, (_, index) => ({
            angle: (Math.PI * 2 * index) / 44,
            radius: 60 + (index % 9) * 28,
            speed: 0.0016 + (index % 5) * 0.00028,
            size: 2 + (index % 4),
        }));

        const resize = () => {
            const ratio = window.devicePixelRatio || 1;
            canvas.width = Math.round(canvas.offsetWidth * ratio);
            canvas.height = Math.round(canvas.offsetHeight * ratio);
            context.setTransform(ratio, 0, 0, ratio, 0, 0);
        };

        const draw = (time) => {
            const width = canvas.offsetWidth;
            const height = canvas.offsetHeight;
            const scrollShift = window.scrollY * 0.04;
            context.clearRect(0, 0, width, height);

            particles.forEach((particle, index) => {
                const centerX = width * (index % 2 ? 0.78 : 0.26);
                const centerY = height * (index % 3 ? 0.42 : 0.68);
                const angle = particle.angle + time * particle.speed + scrollShift * 0.01;
                const x = centerX + Math.cos(angle) * particle.radius;
                const y = centerY + Math.sin(angle) * particle.radius * 0.54;
                const gradient = context.createRadialGradient(x, y, 0, x, y, particle.size * 8);
                gradient.addColorStop(0, index % 3 === 0 ? "rgba(79,124,255,0.28)" : index % 3 === 1 ? "rgba(255,107,107,0.24)" : "rgba(55,198,163,0.22)");
                gradient.addColorStop(1, "rgba(255,255,255,0)");
                context.fillStyle = gradient;
                context.beginPath();
                context.arc(x, y, particle.size * 8, 0, Math.PI * 2);
                context.fill();
            });

            window.requestAnimationFrame(draw);
        };

        resize();
        window.addEventListener("resize", resize);
        window.requestAnimationFrame(draw);
    }

    function initProductDetail() {
        const mainImage = document.querySelector("[data-detail-main-image]");
        const thumbs = Array.from(document.querySelectorAll("[data-detail-thumb]"));

        thumbs.forEach((thumb) => {
            thumb.addEventListener("click", () => {
                if (mainImage && thumb.dataset.detailThumb) {
                    mainImage.src = thumb.dataset.detailThumb;
                }
                thumbs.forEach((item) => item.classList.toggle("active", item === thumb));
            });
        });

        if (detailProduct?.dataset.productId) {
            addToHistory(detailProduct.dataset.productId);
        }
    }

    productCards.forEach((card) => {
        card.querySelector("[data-add-to-cart]")?.addEventListener("click", () => addToCart(card));
        card.querySelector("[data-favorite-btn]")?.addEventListener("click", () => toggleFavorite(card));
    });

    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => setCategory(button.dataset.categoryFilter));
    });

    searchInput?.addEventListener("input", () => {
        favoriteOnly = false;
        filterProducts();
    });

    document.querySelector("[data-favorites-jump]")?.addEventListener("click", showFavorites);
    document.querySelector("[data-cart-open]")?.addEventListener("click", openCart);
    document.querySelector("[data-cart-close]")?.addEventListener("click", closeCart);
    document.querySelector("[data-checkout-open]")?.addEventListener("click", () => {
        if (cartTotals().count === 0) {
            showToast("Add a product before checkout.");
            return;
        }
        closeCart();
        openPanel(checkoutPanel);
    });
    document.querySelector("[data-checkout-close]")?.addEventListener("click", () => closePanel(checkoutPanel));
    document.querySelectorAll("[data-account-open]").forEach((button) => {
        button.addEventListener("click", () => openPanel(accountModal));
    });
    document.querySelector("[data-account-close]")?.addEventListener("click", () => closePanel(accountModal));
    document.querySelector("[data-profile-show-favorites]")?.addEventListener("click", () => {
        closePanel(accountModal);
        showFavorites();
    });

    profileForm?.addEventListener("submit", (event) => {
        event.preventDefault();
        const formData = new FormData(profileForm);
        profile = {
            name: String(formData.get("name") || defaultProfile.name).trim(),
            email: String(formData.get("email") || defaultProfile.email).trim(),
            phone: String(formData.get("phone") || defaultProfile.phone).trim(),
        };
        saveProfile();
        showToast("Profile information updated.");
    });

    addressToggle?.addEventListener("click", () => {
        if (!addressForm) return;
        addressForm.hidden = !addressForm.hidden;
    });

    document.querySelector("[data-address-cancel]")?.addEventListener("click", () => {
        if (addressForm) addressForm.hidden = true;
    });

    addressForm?.addEventListener("submit", (event) => {
        event.preventDefault();
        const formData = new FormData(addressForm);
        const label = String(formData.get("label") || "Saved address").trim();
        addresses.push({
            id: createAddressId(label),
            label,
            recipient: String(formData.get("recipient") || profile.name).trim(),
            phone: String(formData.get("phone") || profile.phone).trim(),
            city: String(formData.get("city") || "Dubai").trim(),
            building: String(formData.get("building") || "").trim(),
            unit: String(formData.get("unit") || "").trim(),
            street: String(formData.get("street") || "").trim(),
            notes: String(formData.get("notes") || "").trim(),
            isDefault: addresses.length === 0,
        });
        saveAddresses();
        addressForm.hidden = true;
        showToast("Address saved.");
    });

    addressList?.addEventListener("click", (event) => {
        const target = event.target.closest("button");
        if (!target) return;

        const defaultId = target.dataset.addressDefault;
        const removeId = target.dataset.addressRemove;

        if (defaultId) {
            addresses = addresses.map((address) => ({ ...address, isDefault: address.id === defaultId }));
            saveAddresses();
            showToast("Default address updated.");
        }

        if (removeId) {
            const wasDefault = addresses.find((address) => address.id === removeId)?.isDefault;
            addresses = addresses.filter((address) => address.id !== removeId);
            if (wasDefault && addresses.length) {
                addresses = addresses.map((address, index) => ({ ...address, isDefault: index === 0 }));
            }
            saveAddresses();
            showToast("Address removed.");
        }
    });

    cartDrawer?.addEventListener("click", (event) => {
        if (event.target === cartDrawer) closeCart();
    });

    cartItems?.addEventListener("click", (event) => {
        const target = event.target.closest("button");
        if (!target) return;

        const increaseId = target.dataset.cartIncrease;
        const decreaseId = target.dataset.cartDecrease;
        const removeId = target.dataset.cartRemove;

        if (increaseId && cart[increaseId]) {
            cart[increaseId].qty += 1;
        }

        if (decreaseId && cart[decreaseId]) {
            cart[decreaseId].qty -= 1;
            if (cart[decreaseId].qty <= 0) delete cart[decreaseId];
        }

        if (removeId) {
            delete cart[removeId];
        }

        saveCart();
    });

    document.querySelector("[data-checkout-form]")?.addEventListener("submit", (event) => {
        event.preventDefault();
        createDemoOrder();
        cart = {};
        saveCart();
        closePanel(checkoutPanel);
        showToast("Demo order placed and added to tracking.");
    });

    const contactForm = document.querySelector("[data-contact-form]");
    const handleContactSubmit = (event) => {
        event.preventDefault();
        showToast("Demo message prepared for Luma & Co.");
    };

    contactForm?.addEventListener("submit", handleContactSubmit);
    contactForm?.querySelector('button[type="submit"]')?.addEventListener("click", handleContactSubmit);

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        closeCart();
        closePanel(checkoutPanel);
        closePanel(accountModal);
    });

    checkoutPanel?.addEventListener("click", (event) => {
        if (event.target === checkoutPanel) closePanel(checkoutPanel);
    });

    accountModal?.addEventListener("click", (event) => {
        if (event.target === accountModal) closePanel(accountModal);
    });

    updateFavoriteButtons();
    renderCart();
    renderProfile();
    initPoll();
    initScrollStory();
    initHeroCanvas();
    initProductDetail();

    if (catalogCards.length) {
        filterProducts();
    } else {
        renderAllPagination();
    }

    if (window.AOS) {
        window.AOS.init({
            duration: 720,
            easing: "ease-out-cubic",
            once: false,
            mirror: false,
            offset: 90,
        });
    }
})();
