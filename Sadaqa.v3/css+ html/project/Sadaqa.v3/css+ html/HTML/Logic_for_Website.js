// Contact us
if (window.location.pathname.endsWith("/contact-us.php")) {
    var contact_form = document.querySelector(".contact-form");
    var inputs = contact_form.querySelectorAll("input:not([type=hidden]), textarea");

    // Function to show an error message under a specific field
    function show_error(input, message_text) {
        var error_msg = document.createElement("p"); // Create a separate <p> for each error
        error_msg.className = "form-error-msg";
        error_msg.style.marginTop = "7px";
        error_msg.style.padding = "7px 10px";
        error_msg.style.fontWeight = "bold";
        error_msg.style.textAlign = "center";
        error_msg.style.color = "red";
        error_msg.textContent = message_text;
        input.parentNode.appendChild(error_msg);
    }

    contact_form.addEventListener("submit", function (event) {
        // 1. Remove any previous error or success messages before re-checking
        var old_messages = contact_form.querySelectorAll(".form-error-msg, .form-success-msg");
        old_messages.forEach(function (msg) {
            msg.remove();
        });

        var hasError = false; // Track if any field fails validation
        var firstInvalidInput = null;

        // 2. Check ALL inputs and textareas without returning early
        for (var i = 0; i < inputs.length; i++) {
            if (inputs[i].value.trim() === "") {
                show_error(inputs[i], "هذا الحقل مطلوب.");
                if (!firstInvalidInput) firstInvalidInput = inputs[i];
                hasError = true;
            }
        }

        // Validate email only if it is not empty
        var emailInput = contact_form.querySelector("input[type='email']");
        var emailValue = emailInput.value.trim();
        if (emailValue !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
            show_error(emailInput, "الرجاء إدخال بريد إلكتروني صالح.");
            if (!firstInvalidInput) firstInvalidInput = emailInput;
            hasError = true;
        }

        // Validate phone only if it is not empty
        var phoneInput = contact_form.querySelector("input[type='tel']");
        var phoneValue = phoneInput.value.trim();
        if (phoneValue !== "" && !/^\d{10}$/.test(phoneValue)) {
            show_error(phoneInput, "الرجاء إدخال رقم هاتف صالح (10 أرقام).");
            if (!firstInvalidInput) firstInvalidInput = phoneInput;
            hasError = true;
        }

        // 3. Stop submission if any errors were found
        if (hasError) {
            event.preventDefault(); // Only stop the form when there are errors
            if (firstInvalidInput) firstInvalidInput.focus();
        }

    });
}


// Admin: filter campaigns by name while typing
if (window.location.pathname.endsWith("/admin.php")) {
    var admin_search = document.querySelector(".search-box .search-input");
    admin_search.addEventListener("input", function () {
        var query = admin_search.value.trim();
        document.querySelectorAll(".admin-campaign-item").forEach(function (item) {
            var found = item.querySelector(".admin-campaign-name").textContent.includes(query);
            item.style.display = found ? "" : "none";
        });
    });
}

// Admin Add-campaign
if (window.location.pathname.endsWith("/add-campaign.php")) {
    var add_campaign_form = document.querySelector(".campaign-form");
    var inputs = add_campaign_form.querySelectorAll("input[required], select[required], textarea[required]");

    // Create a separate <p> for each error
    function show_error(input, message_text) {
        var error_msg = document.createElement("p");
        error_msg.className = "form-error-msg";
        error_msg.style.marginTop = "7px";
        error_msg.style.padding = "7px 10px";
        error_msg.style.fontWeight = "bold";
        error_msg.style.textAlign = "center";
        error_msg.style.color = "red";
        error_msg.textContent = message_text;
        input.parentNode.appendChild(error_msg);
    }

    add_campaign_form.addEventListener("submit", function (event) {
        // 1. Remove previous error or success messages
        var old_messages = add_campaign_form.querySelectorAll(".form-error-msg, .form-success-msg");
        old_messages.forEach(function (msg) {
            msg.remove();
        });

        // 2. Declare tracking variables
        var hasError = false;
        var firstInvalidInput = null;

        // 3. Check all inputs, selects, and textareas
        for (var i = 0; i < inputs.length; i++) {
            var field = inputs[i];

            if (field.value.trim() === "") {
                show_error(field, "هذا الحقل مطلوب.");
                if (!firstInvalidInput) firstInvalidInput = field;
                hasError = true;
            } else if (field.type === "number" && Number(field.value) <= 0) {
                show_error(field, "يرجى إدخال مبلغ صحيح أكبر من صفر.");
                if (!firstInvalidInput) firstInvalidInput = field;
                hasError = true;
            }
        }

        // 4. Stop submission if any errors were found
        if (hasError) {
            event.preventDefault(); // Only stop the form when there are errors
            if (firstInvalidInput) firstInvalidInput.focus();
        }

    });
}

// My-campaigns
if (window.location.pathname.endsWith("/my-campaigns.php")) {
    // Select the three buttons by ID
    var active_btn = document.getElementById("activeBtn");
    var pending_btn = document.getElementById("pendingBtn");
    var inactive_btn = document.getElementById("inactiveBtn");

    // Select the three campaign content boxes by ID
    var active_box = document.getElementById("activeBox");
    var pending_box = document.getElementById("pendingBox");
    var inactive_box = document.getElementById("inactiveBox");

    // Function to hide all boxes and deactivate all buttons
    function hide_all_campaigns() {
        active_btn.classList.remove("active");
        pending_btn.classList.remove("active");
        inactive_btn.classList.remove("active");

        active_box.classList.remove("active-content");
        pending_box.classList.remove("active-content");
        inactive_box.classList.remove("active-content");
    }

    // Event listener for Active campaigns button
    active_btn.addEventListener("click", function () {
        hide_all_campaigns(); // Hide all boxes first
        active_btn.classList.add("active"); // Highlight active button
        active_box.classList.add("active-content"); // Show active campaigns box
    });

    // Event listener for Pending campaigns button
    pending_btn.addEventListener("click", function () {
        hide_all_campaigns(); // Hide all boxes first
        pending_btn.classList.add("active"); // Highlight pending button
        pending_box.classList.add("active-content"); // Show pending campaigns box
    });

    // Event listener for Inactive campaigns button
    inactive_btn.addEventListener("click", function () {
        hide_all_campaigns(); // Hide all boxes first
        inactive_btn.classList.add("active"); // Highlight inactive button
        inactive_box.classList.add("active-content"); // Show inactive campaigns box
    });
}

// User Add-campaign
if (window.location.pathname.endsWith("/user-add-campaign.php")) {
    var user_add_campaign_form = document.querySelector(".campaign-form");
    var inputs = user_add_campaign_form.querySelectorAll("input[required], select[required], textarea[required]");

    // Create a separate <p> for each error
    function show_error(input, message_text) {
        var error_msg = document.createElement("p");
        error_msg.className = "form-error-msg";
        error_msg.style.marginTop = "7px";
        error_msg.style.padding = "7px 10px";
        error_msg.style.fontWeight = "bold";
        error_msg.style.textAlign = "center";
        error_msg.style.color = "red";
        error_msg.textContent = message_text;
        input.parentNode.appendChild(error_msg);
    }

    user_add_campaign_form.addEventListener("submit", function (event) {
        // 1. Remove previous error or success messages
        var old_messages = user_add_campaign_form.querySelectorAll(".form-error-msg, .form-success-msg");
        old_messages.forEach(function (msg) {
            msg.remove();
        });

        // 2. Declare tracking variables
        var hasError = false;
        var firstInvalidInput = null;

        // 3. Check all inputs, selects, and textareas
        for (var i = 0; i < inputs.length; i++) {
            var field = inputs[i];

            if (field.value.trim() === "") {
                show_error(field, "هذا الحقل مطلوب.");
                if (!firstInvalidInput) firstInvalidInput = field;
                hasError = true;
            } else if (field.type === "number" && Number(field.value) <= 0) {
                show_error(field, "يرجى إدخال مبلغ صحيح أكبر من صفر.");
                if (!firstInvalidInput) firstInvalidInput = field;
                hasError = true;
            }
        }

        // 4. Stop submission if any errors were found
        if (hasError) {
            event.preventDefault(); // Only stop the form when there are errors
            if (firstInvalidInput) firstInvalidInput.focus();
        }

    });
}

// Function to set the quick donation amount when a preset button is clicked
function setAmount(amount) {
    var amountInput = document.getElementById("donationAmount"); // Select the donation amount input field
    if (amountInput) {
        amountInput.value = amount; // Set the value of the donation amount input field to the selected amount

        // Check if an existing error message is displayed and remove it
        var existingError = document.getElementById("amountErrorMsg");
        if (existingError) {
            existingError.remove();
        }
    }
}

// campaign-details
if (window.location.pathname.endsWith("/campaign-details.php")) {

    // Create a new paragraph element to display messages
    var message = document.createElement("p");
    message.id = "amountErrorMsg"; // Set an ID for the message element so it can be removed later
    // style the message element
    message.style.marginTop = "7px";
    message.style.padding = "7px 10px";
    message.style.fontWeight = "bold";
    message.style.textAlign = "center";

    // Function to show an error message
    function show_error(input, message_text) {
        message.style.color = "red";
        message.textContent = message_text;
        input.parentNode.appendChild(message);
        input.focus();
    }

    // Function to validate the donation amount input before adding to cart or donating
    function validateAmount() {
        var amountInput = document.getElementById("donationAmount"); // Select the donation amount input field
        var rawValue = amountInput.value.trim(); // Get the trimmed string value from the input field
        var amountValue = parseFloat(rawValue); // Convert the input value to a floating-point number

        // Check if the donation amount field is empty
        if (rawValue === "") {
            show_error(amountInput, "يرجى إدخال مبلغ التبرع.");
            return null;
        }

        // Check if the donation amount is not a number or is less than or equal to zero
        if (isNaN(amountValue) || amountValue <= 0) {
            show_error(amountInput, "يرجى إدخال مبلغ صحيح أكبر من صفر.");
            return null;
        }

        // Remove any existing error message if the amount is valid
        var existingError = document.getElementById("amountErrorMsg");
        if (existingError) {
            existingError.remove();
        }

        amountInput.value = amountValue.toFixed(2); // Format the valid amount to two decimal places
        return amountValue; // Return the validated donation amount
    }

    // Save the donation in the cart (the database is updated at checkout)
    function addToCart() {
        var amount = validateAmount();
        var box = document.querySelector(".donation-action-box");
        if (amount === null) return false;

        var amountInput = document.getElementById("donationAmount");
        var id = box.dataset.campaignId;
        var cents = Math.round(amount * 100);
        var cart;
        try {
            cart = JSON.parse(localStorage.getItem("sadaqa.cart")) || [];
        } catch (error) {
            cart = [];
        }

        var inCart = cart.filter(function (row) { return row.id === id; })
            .reduce(function (total, row) { return total + row.cents * row.quantity; }, 0);

        if (cents < 100) {
            show_error(amountInput, "أقل مبلغ للتبرع ريال واحد.");
            return false;
        }
        if (inCart + cents > window.SADAQA_CAMPAIGNS[id].remaining) {
            show_error(amountInput, "المبلغ (مع ما في السلة) أكبر من المتبقي للحملة.");
            return false;
        }

        var same = cart.find(function (row) { return row.id === id && row.cents === cents; });
        if (same) same.quantity++;
        else cart.push({ id: id, cents: cents, quantity: 1 });
        localStorage.setItem("sadaqa.cart", JSON.stringify(cart));
        window.dispatchEvent(new Event("pageshow")); // refresh the cart counter
        return true;
    }

    var add_button = document.querySelector(".add-to-cart-btn");
    if (add_button) {
        add_button.addEventListener("click", function () {
            if (addToCart()) document.getElementById("cartStatus").textContent = "تمت الإضافة إلى السلة.";
        });
        document.querySelector(".donate-now-btn").addEventListener("click", function (event) {
            if (!addToCart()) event.preventDefault();
        });
    }
}


// تفاعلات صفحات التبرع والحساب
;(() => {
    const pages = [
    "login.php", "signup.php", "homepage.php",
    "cart.php", "profile.php", "checkout.php",
    "contact-us.php", "admin.php", "add-campaign.php",
    "my-campaigns.php", "user-add-campaign.php", "campaign-details.php", "rank.php"];
    const page = window.location.pathname.split("/").pop();
    if (!pages.includes(page)) return;

    // بيانات الحملات (تأتي من قاعدة البيانات)
    const campaigns = window.SADAQA_CAMPAIGNS || {};

    // مفاتيح التخزين وتنسيق المبالغ
    const cartKey = "sadaqa.cart";
    const money = new Intl.NumberFormat("en-SA", { maximumFractionDigits: 2 });

    // قراءة البيانات المحفوظة
    function readData(key, fallback) {
        try {
            return JSON.parse(localStorage.getItem(key)) ?? fallback;
        } catch {
            return fallback;
        }
    }

    // رسائل الحالة
    function showStatus(region, message, isError = false) {
        region.textContent = message;
        region.style.marginBlock = "10px";
        region.style.color = isError ? "#9b2525" : "var(--primary)";
    }

    // البحث الفوري
    function setupCampaignSearch() {
        const input = document.querySelector(".search-input");
        if (!input || page === "admin.php") return;

        input.setAttribute("aria-label", "ابحث عن حملة");
        input.autocomplete = "off";
        const suggestions = document.createElement("div");
        suggestions.className = "campaign-suggestions";
        suggestions.hidden = true;
        suggestions.setAttribute("aria-label", "اقتراحات البحث");

        // تنسيق قائمة الاقتراحات
        input.parentElement.style.position = "relative";
        Object.assign(suggestions.style, {
            position: "absolute",
            insetInline: "0",
            top: "calc(100% + 6px)",
            zIndex: "1002",
            backgroundColor: "var(--white)",
            border: "1px solid var(--border-light)",
            borderRadius: "12px",
            boxShadow: "0 10px 20px rgba(0, 0, 0, .1)",
            overflow: "hidden"
        });
        input.after(suggestions);

        // تهيئة نص البحث
        const normalize = text => text.trim().toLowerCase()
            .replace(/[\u064B-\u065F\u0670ـ]/g, "")
            .replace(/[أإآ]/g, "ا");

        // تنسيق نتائج البحث
        function styleSuggestion(element) {
            Object.assign(element.style, {
                display: "block",
                padding: "8px 12px",
                margin: "0",
                color: "var(--primary)"
            });
        }

        // عرض الاقتراحات
        function renderSuggestions() {
            const query = normalize(input.value);
            suggestions.replaceChildren();
            suggestions.hidden = !query;
            if (!query) return;

            const matches = Object.entries(campaigns)
                .filter(([, campaign]) => normalize(campaign.name).includes(query))
                .slice(0, 4);

            for (const [id, campaign] of matches) {
                const link = document.createElement("a");
                link.href = `homepage.php#campaign-${id}`;
                link.textContent = campaign.name;
                styleSuggestion(link);
                suggestions.append(link);
            }

            if (!matches.length) {
                const message = document.createElement("p");
                message.setAttribute("role", "status");
                message.textContent = "ما فيه حملة مطابقة.";
                styleSuggestion(message);
                suggestions.append(message);
            }
        }

        // تحديث الاقتراحات
        input.addEventListener("input", renderSuggestions);
        input.addEventListener("focus", renderSuggestions);
        input.addEventListener("keydown", event => {
            const firstMatch = suggestions.querySelector("a");
            if (suggestions.hidden || !firstMatch) return;
            if (event.key === "ArrowDown") {
                event.preventDefault();
                firstMatch.focus();
            }
            if (event.key === "Enter") firstMatch.click();
        });
        // إغلاق الاقتراحات
        input.parentElement.addEventListener("keydown", event => {
            if (event.key !== "Escape" || suggestions.hidden) return;
            input.focus();
            suggestions.hidden = true;
        });
        input.parentElement.addEventListener("focusout", event => {
            if (!input.parentElement.contains(event.relatedTarget)) suggestions.hidden = true;
        });
        document.addEventListener("pointerdown", event => {
            if (!input.parentElement.contains(event.target)) suggestions.hidden = true;
        });
    }

    // فلترة الحملات
    function setupCampaignFilter() {
        const button = document.querySelector("#filterToggle");
        const menu = document.querySelector("#filterMenu");
        if (!button || !menu) return;

        const cards = document.querySelectorAll(".campaigns-grid [data-campaign]");
        if (!cards.length) return;
        const status = document.querySelector("#campaignStatus");
        status.style.marginBlock = "10px";
        status.style.color = "var(--primary)";
        const choices = Array.from(menu.querySelectorAll("input[type=checkbox]"));
        button.setAttribute("aria-label", "تصفية حسب نوع الحملة");
        button.setAttribute("aria-controls", menu.id);

        // فتح وإغلاق الفلتر
        function setOpen(open) {
            menu.classList.toggle("show", open);
            button.setAttribute("aria-expanded", String(open));
        }

        // عرض نتائج الفلتر
        function filterCards() {
            const categories = choices.filter(choice => choice.checked)
                .map(choice => choice.parentElement.textContent.trim());

            for (const card of cards) {
                card.hidden = !categories.includes(campaigns[card.dataset.campaign].category);
            }
            status.hidden = Array.from(cards).some(card => !card.hidden);
        }

        setOpen(false);
        // الانتقال إلى بطاقة الحملة
        function revealSearchResult() {
            const card = Array.from(cards).find(item => `#${item.id}` === location.hash);
            if (!card) return;
            const category = campaigns[card.dataset.campaign].category;
            const choice = choices.find(input => input.parentElement.textContent.trim() === category);
            if (choice) choice.checked = true;
            filterCards();
            card.style.scrollMarginTop = "100px";
            card.scrollIntoView({ block: "nearest" });
        }

        filterCards();
        revealSearchResult();
        window.addEventListener("hashchange", revealSearchResult);
        button.addEventListener("click", () => setOpen(!menu.classList.contains("show")));
        menu.addEventListener("change", filterCards);
        document.addEventListener("click", event => {
            if (!button.parentElement.contains(event.target)) setOpen(false);
        });
        button.parentElement.addEventListener("keydown", event => {
            if (event.key === "Escape") {
                setOpen(false);
                button.focus();
            }
        });
    }

    // قراءة السلة
    function readCart() {
        const rows = readData(cartKey, []);
        if (!Array.isArray(rows)) return [];
        return rows.filter(row => row && Object.hasOwn(campaigns, row.id) &&
            Number.isSafeInteger(row.cents) && row.cents >= 100 &&
            Number.isSafeInteger(row.quantity) && row.quantity >= 1);
    }

    // حساب ملخص السلة
    function cartSummary(cart) {
        return {
            campaignCount: new Set(cart.map(row => row.id)).size,
            quantity: cart.reduce((count, row) => count + row.quantity, 0),
            cents: cart.reduce((total, row) => total + row.cents * row.quantity, 0)
        };
    }

    // عدّاد السلة
    function renderCartBadge(cart) {
        const link = document.querySelector(".cart-trigger");
        if (!link) return;
        let badge = link.querySelector(".cart-badge");
        if (!badge) {
            badge = document.createElement("span");
            badge.className = "cart-badge";
            badge.setAttribute("aria-hidden", "true");

            // تنسيق عدّاد السلة
            link.style.position = "relative";
            link.style.display = "block";
            Object.assign(badge.style, {
                position: "absolute",
                insetInlineEnd: "-8px",
                top: "-8px",
                padding: "1px 5px",
                minWidth: "19px",
                borderRadius: "20px",
                backgroundColor: "var(--primary)",
                color: "white",
                fontSize: "12px",
                lineHeight: "17px",
                textAlign: "center"
            });

            link.append(badge);
        }
        const { campaignCount } = cartSummary(cart);
        badge.hidden = campaignCount === 0;
        badge.textContent = campaignCount;
        link.setAttribute("aria-label", `سلة التبرعات، عدد الحملات: ${campaignCount}`);
    }

    // وظائف السلة
    function setupCart() {
        const list = document.querySelector(".cart-items-list");
        if (!list) return;

        const template = document.querySelector("#cartItemTemplate");
        const checkout = document.querySelector(".checkout-btn");

        // عرض عناصر السلة
        function render(cart) {
            list.replaceChildren();
            for (const [index, row] of cart.entries()) {
                const campaign = campaigns[row.id];
                const item = template.content.firstElementChild.cloneNode(true);
                item.dataset.index = index;
                item.querySelector("img").src = `../images/${campaign.image}`;
                item.querySelector("img").alt = campaign.category;
                item.querySelector(".cart-item-name").textContent = campaign.name;
                item.querySelector(".cart-item-category").textContent = campaign.category;
                item.querySelector("[data-item-subtotal]").textContent = money.format(row.cents * row.quantity / 100);
                item.querySelector(".quantity-value").textContent = row.quantity;
                item.querySelector('[data-action="subtract"]').disabled = row.quantity === 1;
                list.append(item);
            }

            if (!cart.length) {
                const empty = document.createElement("p");
                empty.textContent = "السلة فارغة. اختر حملة من الصفحة الرئيسية.";
                list.append(empty);
            }

            // تحديث ملخص السلة
            const summary = cartSummary(cart);
            document.querySelector(".cart-items-count").textContent = `عدد الحملات: ${summary.campaignCount}`;
            document.querySelector("#summaryCampaignCount").textContent = summary.campaignCount;
            document.querySelector("#summaryDonationCount").textContent = summary.quantity;
            for (const amount of document.querySelectorAll(".summary-amount")) {
                amount.textContent = money.format(summary.cents / 100);
            }
            checkout.disabled = !cart.length;
            renderCartBadge(cart);
        }

        // أزرار السلة
        list.addEventListener("click", event => {
            const button = event.target.closest("button[data-action]");
            if (!button) return;
            const index = Number(button.closest("[data-index]").dataset.index);
            let cart = readCart();
            const row = cart[index];
            if (!row) return;
            // تعديل الكمية وحذف الحملة
            const action = button.dataset.action;
            if (action === "remove") cart.splice(index, 1);
            if (action === "add") row.quantity++;
            if (action === "subtract" && row.quantity > 1) row.quantity--;
            localStorage.setItem(cartKey, JSON.stringify(cart));
            render(cart);
            const replacement = list.children[Math.min(index, cart.length - 1)];
            const nextButton = replacement?.querySelector(`[data-action="${action}"]:not(:disabled)`);
            (nextButton ?? replacement?.querySelector('[data-action="add"]'))?.focus();
        });

        // فتح صفحة الإتمام
        checkout.addEventListener("click", () => { location.href = "checkout.php"; });
        render(readCart());
        window.addEventListener("pageshow", () => render(readCart()));
        window.addEventListener("storage", event => {
            if (event.key === cartKey || event.key === null) render(readCart());
        });
    }

    // زر إظهار كلمة المرور
    function setupPasswordButtons() {
        const eyeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/><path class="eye-slash" d="m4 4 16 16"/></svg>';
        for (const wrapper of document.querySelectorAll(".password-control")) {
            const input = wrapper.querySelector("input");
            const label = input.labels[0].textContent;
            const button = document.createElement("button");
            button.type = "button";
            button.className = "password-toggle";
            button.innerHTML = eyeIcon;
            button.setAttribute("aria-controls", input.id);

            // تنسيق زر العين
            wrapper.style.position = "relative";
            input.style.paddingInlineEnd = "48px";
            Object.assign(button.style, {
                display: "grid",
                placeItems: "center",
                position: "absolute",
                insetInlineEnd: "6px",
                top: "50%",
                transform: "translateY(-50%)",
                width: "38px",
                height: "38px",
                backgroundColor: "transparent",
                border: "0",
                color: "var(--primary)",
                cursor: "pointer"
            });

            const icon = button.querySelector("svg");
            icon.style.width = "22px";
            const slash = icon.querySelector(".eye-slash");

            // إظهار وإخفاء كلمة المرور
            function setVisible(visible) {
                input.type = visible ? "text" : "password";
                button.setAttribute("aria-label", `${visible ? "إخفاء" : "إظهار"} ${label}`);
                slash.style.display = visible ? "" : "none";
            }

            setVisible(false);
            button.addEventListener("click", () => setVisible(input.type === "password"));
            wrapper.append(button);
        }
    }

    // إتمام التبرع التجريبي
    function setupCheckout() {
        const form = document.querySelector("#checkoutForm");
        if (!form) return;
        // تنسيق نموذج الإتمام
        Object.assign(form.style, {
            display: "grid",
            gap: "8px",
            marginBlockStart: "12px"
        });

        const amount = document.querySelector("#checkoutTotal");
        const status = document.querySelector("#checkoutStatus");
        const submit = form.querySelector("button[type=submit]");

        // تفريغ السلة بعد نجاح التبرع
        if (document.body.dataset.donationDone) localStorage.removeItem(cartKey);

        // عرض إجمالي التبرع
        function renderTotal() {
            const summary = cartSummary(readCart());
            amount.textContent = money.format(summary.cents / 100);
            submit.disabled = !summary.quantity;
            return summary;
        }

        if (!renderTotal().quantity && !document.body.dataset.donationDone) showStatus(status, "السلة فارغة. أضف تبرعًا أولًا.");

        // إرسال السلة مع النموذج، والتحقق يتم في PHP
        form.addEventListener("submit", event => {
            if (!renderTotal().quantity) {
                event.preventDefault();
                showStatus(status, "السلة فارغة. أضف تبرعًا أولًا.", true);
                return;
            }
            form.elements.cart.value = JSON.stringify(readCart());
        });

        window.addEventListener("pageshow", renderTotal);
        window.addEventListener("storage", event => {
            if (event.key === cartKey || event.key === null) renderTotal();
        });
    }

    // تشغيل الوظائف
    setupPasswordButtons();
    setupCampaignSearch();
    setupCampaignFilter();
    setupCart();
    setupCheckout();
    renderCartBadge(readCart());
    // تحديث عدّاد السلة
    window.addEventListener("pageshow", () => renderCartBadge(readCart()));
    window.addEventListener("storage", event => {
        if (event.key === cartKey || event.key === null) renderCartBadge(readCart());
    });
})();
