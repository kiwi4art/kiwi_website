(function () {
    "use strict";

    const money = new Intl.NumberFormat("en-AE", {
        style: "currency",
        currency: "AED",
        maximumFractionDigits: 0,
    });

    const keys = {
        cart: "saffron-sage-cart",
        orders: "saffron-sage-orders",
        bookings: "saffron-sage-bookings",
        favorites: "saffron-sage-favorites",
        coupon: "saffron-sage-coupon",
        theme: "saffron-sage-theme",
    };

    const menuCards = Array.from(document.querySelectorAll("[data-menu-card]"));
    const menuGrid = document.querySelector("[data-menu-grid]");
    const menuSearch = document.querySelector("#restaurantMenuSearch");
    const menuFilters = Array.from(document.querySelectorAll("[data-menu-filter]"));
    const menuEmpty = document.querySelector("[data-menu-empty]");
    const cartShell = document.querySelector("[data-restaurant-cart]");
    const cartItemsNode = document.querySelector("[data-cart-items]");
    const cartEmptyNode = document.querySelector("[data-cart-empty]");
    const cartCountNodes = Array.from(document.querySelectorAll("[data-cart-count]"));
    const favoriteCountNode = document.querySelector("[data-favorite-count]");
    const subtotalNode = document.querySelector("[data-cart-subtotal]");
    const deliveryNode = document.querySelector("[data-cart-delivery]");
    const discountNode = document.querySelector("[data-cart-discount]");
    const totalNode = document.querySelector("[data-cart-total]");
    const bookingCartTotal = document.querySelector("[data-booking-cart-total]");
    const couponInput = document.querySelector("[data-coupon-input]");
    const orderPanel = document.querySelector("[data-order-panel]");
    const profilePanel = document.querySelector("[data-profile-panel]");
    const toastNode = document.querySelector("[data-restaurant-toast]");
    const bookingList = document.querySelector("[data-booking-list]");
    const orderList = document.querySelector("[data-order-list]");
    const profileHistory = document.querySelector("[data-profile-history]");
    const profileOrderCount = document.querySelector("[data-profile-order-count]");
    const profileBookingCount = document.querySelector("[data-profile-booking-count]");
    const liveStatus = document.querySelector("[data-live-status]");
    const statusRail = document.querySelector("[data-status-rail]");
    const themeButtons = Array.from(document.querySelectorAll("[data-theme-toggle]"));

    const defaultOrders = [
        {
            id: "SS-2048",
            date: "18 Jun 2026",
            status: "Preparing",
            progress: 3,
            type: "Delivery",
            total: 224,
            items: ["Saffron Sea Bass", "Rose Milk Cake"],
        },
        {
            id: "SS-2031",
            date: "17 Jun 2026",
            status: "Completed",
            progress: 6,
            type: "Pickup",
            total: 142,
            items: ["Garden Mezze Board", "Citrus Mint Spritz"],
        },
    ];

    const defaultBookings = [
        {
            id: "BK-418",
            date: "19 Jun 2026",
            time: "7:30 PM",
            guests: "4",
            seating: "Indoor dining",
            payment: "Booking deposit",
            status: "Accepted",
            total: 198,
            preorderCount: 3,
        },
        {
            id: "BK-406",
            date: "21 Jun 2026",
            time: "9:00 PM",
            guests: "2",
            seating: "Outdoor terrace",
            payment: "Pay at restaurant",
            status: "Pending",
            total: 0,
            preorderCount: 0,
        },
    ];

    let selectedCategory = "all";
    let toastTimer = null;

    const readJson = (key, fallback) => {
        try {
            const raw = window.localStorage.getItem(key);
            return raw ? JSON.parse(raw) : fallback;
        } catch (error) {
            return fallback;
        }
    };

    const writeJson = (key, value) => {
        try {
            window.localStorage.setItem(key, JSON.stringify(value));
        } catch (error) {
            // Embedded previews can disable storage.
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

    function readTheme() {
        try {
            return window.localStorage.getItem(keys.theme) || "dark";
        } catch (error) {
            return "dark";
        }
    }

    function applyTheme(theme, shouldPersist = true) {
        const normalizedTheme = theme === "light" ? "light" : "dark";
        document.documentElement.dataset.restaurantTheme = normalizedTheme;

        if (shouldPersist) {
            try {
                window.localStorage.setItem(keys.theme, normalizedTheme);
            } catch (error) {
                // Embedded previews can disable storage.
            }
        }

        themeButtons.forEach((button) => {
            const icon = button.querySelector("i");
            const isLight = normalizedTheme === "light";
            button.setAttribute("aria-label", isLight ? "Switch to dark mode" : "Switch to light mode");
            button.setAttribute("title", isLight ? "Switch to dark mode" : "Switch to light mode");
            if (icon) icon.className = isLight ? "bi bi-moon-stars" : "bi bi-brightness-high";
        });
    }

    if (!hasStoredValue(keys.orders)) writeJson(keys.orders, defaultOrders);
    if (!hasStoredValue(keys.bookings)) writeJson(keys.bookings, defaultBookings);
    if (!hasStoredValue(keys.favorites)) writeJson(keys.favorites, ["saffron-sea-bass", "rose-milk-cake"]);
    if (!hasStoredValue(keys.coupon)) writeJson(keys.coupon, { applied: true, code: "TABLE10" });

    let cart = readJson(keys.cart, {});
    let orders = readJson(keys.orders, defaultOrders);
    let bookings = readJson(keys.bookings, defaultBookings);
    let favorites = new Set(readJson(keys.favorites, []));
    let coupon = readJson(keys.coupon, { applied: true, code: "TABLE10" });

    const catalog = new Map();
    menuCards.forEach((card) => {
        catalog.set(card.dataset.itemId, itemFromCard(card));
    });

    function itemFromCard(card) {
        return {
            id: card.dataset.itemId,
            name: card.dataset.itemName,
            category: card.dataset.itemCategory,
            price: Number(card.dataset.itemPrice || 0),
            available: card.dataset.itemAvailable === "true",
            icon: card.dataset.itemIcon || "bi-stars",
            accentA: card.dataset.itemAccentA || "#ffb657",
            accentB: card.dataset.itemAccentB || "#67e8f9",
        };
    }

    function showToast(message) {
        if (!toastNode) return;
        toastNode.textContent = message;
        toastNode.classList.add("show");
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toastNode.classList.remove("show"), 2600);
    }

    function cartArray() {
        return Object.values(cart);
    }

    function cartTotals() {
        const subtotal = cartArray().reduce((sum, item) => sum + item.price * item.qty, 0);
        const delivery = subtotal > 0 ? 14 : 0;
        const discount = coupon.applied && subtotal > 0 ? Math.round(subtotal * 0.1) : 0;
        return {
            subtotal,
            delivery,
            discount,
            total: Math.max(subtotal + delivery - discount, 0),
            count: cartArray().reduce((sum, item) => sum + item.qty, 0),
        };
    }

    function saveCart() {
        writeJson(keys.cart, cart);
        renderCart();
    }

    function renderCart() {
        const totals = cartTotals();
        cartCountNodes.forEach((node) => {
            node.textContent = String(totals.count);
        });

        if (subtotalNode) subtotalNode.textContent = money.format(totals.subtotal);
        if (deliveryNode) deliveryNode.textContent = money.format(totals.delivery);
        if (discountNode) discountNode.textContent = `-${money.format(totals.discount)}`;
        if (totalNode) totalNode.textContent = money.format(totals.total);
        if (bookingCartTotal) bookingCartTotal.textContent = money.format(totals.total);
        if (cartEmptyNode) cartEmptyNode.hidden = totals.count > 0;

        if (!cartItemsNode) return;
        cartItemsNode.innerHTML = "";

        cartArray().forEach((item) => {
            const row = document.createElement("article");
            row.className = "cart-item";
            row.style.setProperty("--dish-a", item.accentA);
            row.style.setProperty("--dish-b", item.accentB);
            row.innerHTML = `
                <span class="cart-item-visual"><i class="bi ${escapeHtml(item.icon)}"></i></span>
                <div>
                    <h3>${escapeHtml(item.name)}</h3>
                    <span>${money.format(item.price)} each</span>
                    <div class="cart-item-controls" aria-label="${escapeHtml(item.name)} quantity">
                        <button type="button" data-cart-decrease="${escapeHtml(item.id)}" aria-label="Decrease ${escapeHtml(item.name)}">-</button>
                        <strong>${item.qty}</strong>
                        <button type="button" data-cart-increase="${escapeHtml(item.id)}" aria-label="Increase ${escapeHtml(item.name)}">+</button>
                    </div>
                </div>
                <button type="button" data-cart-remove="${escapeHtml(item.id)}" aria-label="Remove ${escapeHtml(item.name)}"><i class="bi bi-trash"></i></button>
                <input class="cart-item-note" type="text" data-cart-note="${escapeHtml(item.id)}" value="${escapeHtml(item.note || "")}" placeholder="Item note">
            `;
            cartItemsNode.appendChild(row);
        });
    }

    function openCart() {
        if (!cartShell) return;
        cartShell.classList.add("open");
        cartShell.setAttribute("aria-hidden", "false");
    }

    function closeCart() {
        if (!cartShell) return;
        cartShell.classList.remove("open");
        cartShell.setAttribute("aria-hidden", "true");
    }

    function addToCart(card) {
        const item = itemFromCard(card);
        if (!item.available) {
            showToast(`${item.name} is currently unavailable.`);
            return;
        }

        cart[item.id] = cart[item.id] || { ...item, qty: 0, note: "" };
        cart[item.id].qty += 1;
        saveCart();
        showToast(`${item.name} added to pre-order.`);
        openCart();
    }

    function filterMenu() {
        const query = (menuSearch?.value || "").trim().toLowerCase();
        let visible = 0;

        menuCards.forEach((card) => {
            const itemText = `${card.dataset.itemName} ${card.dataset.itemCategory} ${card.dataset.itemTags} ${card.textContent}`.toLowerCase();
            const matchesCategory = selectedCategory === "all" || card.dataset.itemCategory === selectedCategory;
            const matchesSearch = !query || itemText.includes(query);
            const shouldShow = matchesCategory && matchesSearch;
            card.classList.toggle("is-hidden", !shouldShow);
            if (shouldShow) visible += 1;
        });

        if (menuEmpty) menuEmpty.hidden = visible > 0;
        if (window.AOS) window.AOS.refreshHard();
    }

    function setCategory(category) {
        selectedCategory = category;
        menuFilters.forEach((button) => {
            const active = button.dataset.menuFilter === category;
            button.classList.toggle("active", active);
            button.setAttribute("aria-pressed", active ? "true" : "false");
        });
        filterMenu();
    }

    function saveFavorites() {
        writeJson(keys.favorites, Array.from(favorites));
        renderFavorites();
    }

    function renderFavorites() {
        menuCards.forEach((card) => {
            const button = card.querySelector("[data-favorite-menu-item]");
            if (!button) return;
            const isFavorite = favorites.has(card.dataset.itemId);
            button.classList.toggle("active", isFavorite);
            button.setAttribute("aria-pressed", isFavorite ? "true" : "false");
            const icon = button.querySelector("i");
            if (icon) icon.className = isFavorite ? "bi bi-heart-fill" : "bi bi-heart";
        });

        if (favoriteCountNode) favoriteCountNode.textContent = String(favorites.size);
    }

    function renderBookings() {
        if (profileBookingCount) profileBookingCount.textContent = String(bookings.length);
        if (!bookingList) return;

        bookingList.innerHTML = bookings.slice(0, 5).map((booking) => `
            <article class="booking-row">
                <div>
                    <strong>${escapeHtml(booking.id)} / ${escapeHtml(booking.time)}</strong>
                    <span>${escapeHtml(booking.date)} / ${escapeHtml(booking.guests)} guests / ${escapeHtml(booking.seating)} / ${booking.preorderCount} pre-order items</span>
                </div>
                <em>${escapeHtml(booking.status)}</em>
            </article>
        `).join("");
    }

    function renderOrders() {
        if (profileOrderCount) profileOrderCount.textContent = String(orders.length);
        const latest = orders[0] || defaultOrders[0];

        if (liveStatus) liveStatus.textContent = latest.status;
        if (statusRail) {
            Array.from(statusRail.children).forEach((step, index) => {
                step.classList.toggle("done", index < Number(latest.progress || 1));
            });
        }

        if (!orderList) return;
        orderList.innerHTML = orders.slice(0, 5).map((order) => `
            <article class="order-row">
                <div>
                    <strong>Order #${escapeHtml(order.id)}</strong>
                    <span>${escapeHtml(order.date)} / ${escapeHtml(order.type)} / ${escapeHtml(order.items.join(", "))}</span>
                </div>
                <em>${escapeHtml(order.status)}</em>
            </article>
        `).join("");
    }

    function renderProfileHistory() {
        if (!profileHistory) return;

        const orderRows = orders.slice(0, 3).map((order) => `
            <article class="history-row">
                <div>
                    <strong>Order #${escapeHtml(order.id)}</strong>
                    <span>${escapeHtml(order.type)} / ${money.format(order.total)} / ${escapeHtml(order.items.join(", "))}</span>
                </div>
                <em>${escapeHtml(order.status)}</em>
            </article>
        `);

        const bookingRows = bookings.slice(0, 3).map((booking) => `
            <article class="history-row">
                <div>
                    <strong>${escapeHtml(booking.id)} / ${escapeHtml(booking.time)}</strong>
                    <span>${escapeHtml(booking.date)} / ${escapeHtml(booking.guests)} guests / ${money.format(booking.total)}</span>
                </div>
                <em>${escapeHtml(booking.status)}</em>
            </article>
        `);

        profileHistory.innerHTML = [...orderRows, ...bookingRows].join("");
    }

    function saveOrders() {
        writeJson(keys.orders, orders);
        renderOrders();
        renderProfileHistory();
    }

    function saveBookings() {
        writeJson(keys.bookings, bookings);
        renderBookings();
        renderProfileHistory();
    }

    function openPanel(panel) {
        if (!panel) return;
        panel.hidden = false;
    }

    function closePanel(panel) {
        if (!panel) return;
        panel.hidden = true;
    }

    function openOrderPanel() {
        if (cartTotals().count === 0) {
            showToast("Add a dish before checkout.");
            document.querySelector("#menu")?.scrollIntoView({ behavior: "smooth", block: "start" });
            return;
        }
        closeCart();
        openPanel(orderPanel);
    }

    function todayLabel() {
        return new Intl.DateTimeFormat("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric",
        }).format(new Date());
    }

    function createOrderFromForm(form) {
        const formData = new FormData(form);
        const items = cartArray();
        const totals = cartTotals();
        const id = `SS-${Math.floor(3000 + Math.random() * 6000)}`;

        orders = [
            {
                id,
                date: todayLabel(),
                status: "Pending",
                progress: 1,
                type: String(formData.get("order_type") || "Delivery"),
                total: totals.total,
                items: items.map((item) => item.name),
            },
            ...orders,
        ];

        cart = {};
        saveCart();
        saveOrders();
        closePanel(orderPanel);
        showToast(`Order #${id} placed and sent to admin.`);
    }

    function createBookingFromForm(form) {
        const formData = new FormData(form);
        const time = String(formData.get("time") || "").trim();
        if (!time) {
            showToast("Choose an available booking time.");
            return;
        }

        const items = cartArray();
        const totals = cartTotals();
        const id = `BK-${Math.floor(500 + Math.random() * 500)}`;
        bookings = [
            {
                id,
                date: String(formData.get("booking_date") || todayLabel()),
                time,
                guests: String(formData.get("guests") || "2"),
                seating: String(formData.get("seating") || "Indoor dining"),
                payment: String(formData.get("payment") || "Pay at restaurant"),
                status: "Pending",
                total: totals.total,
                preorderCount: items.reduce((sum, item) => sum + item.qty, 0),
            },
            ...bookings,
        ];

        if (items.length) {
            cart = {};
            saveCart();
        }

        saveBookings();
        showToast(`${id} confirmed as a pending booking with linked pre-order.`);
    }

    menuCards.forEach((card) => {
        card.querySelector("[data-add-menu-item]")?.addEventListener("click", () => addToCart(card));
        card.querySelector("[data-favorite-menu-item]")?.addEventListener("click", () => {
            const item = itemFromCard(card);
            if (favorites.has(item.id)) {
                favorites.delete(item.id);
                showToast(`${item.name} removed from favorites.`);
            } else {
                favorites.add(item.id);
                showToast(`${item.name} saved to favorites.`);
            }
            saveFavorites();
        });
    });

    menuFilters.forEach((button) => {
        button.addEventListener("click", () => setCategory(button.dataset.menuFilter));
    });

    menuSearch?.addEventListener("input", filterMenu);

    document.querySelectorAll("[data-cart-open]").forEach((button) => {
        button.addEventListener("click", openCart);
    });

    document.querySelector("[data-cart-close]")?.addEventListener("click", closeCart);
    document.querySelector("[data-cart-close-link]")?.addEventListener("click", closeCart);

    cartShell?.addEventListener("click", (event) => {
        if (event.target === cartShell) closeCart();
    });

    cartItemsNode?.addEventListener("click", (event) => {
        const button = event.target.closest("button");
        if (!button) return;

        const increaseId = button.dataset.cartIncrease;
        const decreaseId = button.dataset.cartDecrease;
        const removeId = button.dataset.cartRemove;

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

    cartItemsNode?.addEventListener("input", (event) => {
        const input = event.target.closest("[data-cart-note]");
        if (!input) return;
        const item = cart[input.dataset.cartNote];
        if (!item) return;
        item.note = input.value;
        writeJson(keys.cart, cart);
    });

    document.querySelector("[data-apply-coupon]")?.addEventListener("click", () => {
        const code = String(couponInput?.value || "").trim().toUpperCase();
        coupon = {
            applied: code === "TABLE10",
            code,
        };
        writeJson(keys.coupon, coupon);
        renderCart();
        showToast(coupon.applied ? "TABLE10 applied for 10% off." : "Coupon is not valid in this demo.");
    });

    document.querySelectorAll("[data-order-panel-open]").forEach((button) => {
        button.addEventListener("click", openOrderPanel);
    });

    document.querySelector("[data-order-panel-close]")?.addEventListener("click", () => closePanel(orderPanel));
    orderPanel?.addEventListener("click", (event) => {
        if (event.target === orderPanel) closePanel(orderPanel);
    });

    document.querySelector("[data-order-form]")?.addEventListener("submit", (event) => {
        event.preventDefault();
        if (cartTotals().count === 0) {
            showToast("Add a dish before placing the order.");
            return;
        }
        createOrderFromForm(event.currentTarget);
    });

    document.querySelectorAll("[data-booking-time]").forEach((button) => {
        button.addEventListener("click", () => {
            document.querySelectorAll("[data-booking-time]").forEach((item) => {
                item.classList.toggle("active", item === button);
                item.setAttribute("aria-pressed", item === button ? "true" : "false");
            });
            const selectedTime = document.querySelector("[data-selected-booking-time]");
            if (selectedTime) selectedTime.value = button.dataset.bookingTime || "";
        });
    });

    document.querySelector("[data-booking-form]")?.addEventListener("submit", (event) => {
        event.preventDefault();
        createBookingFromForm(event.currentTarget);
    });

    document.querySelectorAll("[data-profile-open]").forEach((button) => {
        button.addEventListener("click", () => openPanel(profilePanel));
    });

    document.querySelector("[data-profile-close]")?.addEventListener("click", () => closePanel(profilePanel));
    profilePanel?.addEventListener("click", (event) => {
        if (event.target === profilePanel) closePanel(profilePanel);
    });

    document.querySelector("[data-profile-form]")?.addEventListener("submit", (event) => {
        event.preventDefault();
        showToast("Customer profile updated.");
    });

    document.querySelectorAll("[data-admin-tab]").forEach((button) => {
        button.addEventListener("click", () => {
            const target = button.dataset.adminTab;
            document.querySelectorAll("[data-admin-tab]").forEach((tab) => {
                const active = tab === button;
                tab.classList.toggle("active", active);
                tab.setAttribute("aria-pressed", active ? "true" : "false");
            });
            document.querySelectorAll("[data-admin-panel]").forEach((panel) => {
                panel.classList.toggle("active", panel.dataset.adminPanel === target);
            });
        });
    });

    document.querySelector("[data-contact-form]")?.addEventListener("submit", (event) => {
        event.preventDefault();
        showToast("Demo request prepared for Kiwi4Art.");
    });

    themeButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const currentTheme = document.documentElement.dataset.restaurantTheme === "light" ? "light" : "dark";
            const nextTheme = currentTheme === "light" ? "dark" : "light";
            applyTheme(nextTheme);
            showToast(nextTheme === "light" ? "Light glass mode enabled." : "Dark glass mode enabled.");
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        closeCart();
        closePanel(orderPanel);
        closePanel(profilePanel);
    });

    if (couponInput && coupon.code) couponInput.value = coupon.code;

    applyTheme(readTheme(), false);
    renderCart();
    renderFavorites();
    renderBookings();
    renderOrders();
    renderProfileHistory();
    filterMenu();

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
