
// ======================================
// YMCA SIERRA LEONE - JAVASCRIPT
// Responsive Navigation Menu
// ======================================

document.querySelectorAll("[data-nav-toggle]").forEach((button) => {

    const navId = button.getAttribute("aria-controls");
    const navigation = document.getElementById(navId);

    if (!navigation) return;

    // Open and close the navigation menu
    button.addEventListener("click", () => {

        const isOpen = navigation.classList.toggle("is-open");

        button.setAttribute("aria-expanded", String(isOpen));

    });

    // Close menu when a navigation link is clicked
    navigation.querySelectorAll("a").forEach((link) => {

        link.addEventListener("click", () => {

            navigation.classList.remove("is-open");
            button.setAttribute("aria-expanded", "false");

        });

    });

    // Close menu when Escape key is pressed
    document.addEventListener("keydown", (event) => {

        if (event.key === "Escape") {

            navigation.classList.remove("is-open");
            button.setAttribute("aria-expanded", "false");

        }

    });

});


// ======================================
// PASSWORD VISIBILITY TOGGLE
// ======================================

document.querySelectorAll("[data-password-toggle]").forEach((button) => {

    button.addEventListener("click", () => {

        const inputId = button.getAttribute("aria-controls");
        const passwordInput = document.getElementById(inputId);

        if (!passwordInput) return;

        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";

        button.textContent = isPassword ? "Hide" : "Show";

        button.setAttribute(
            "aria-label",
            isPassword ? "Hide password" : "Show password"
        );

    });

});


// ======================================
// SIGNUP PASSWORD VALIDATION
// ======================================

const signupForm = document.querySelector(
    'form[action="signup.php"]'
);

if (signupForm) {

    const password = document.getElementById("signup-password");
    const confirmPassword = document.getElementById("confirm-password");

    if (password && confirmPassword) {

        function checkPasswords() {

            if (confirmPassword.value === "") {
                confirmPassword.setCustomValidity("");
            } else if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity(
                    "Passwords do not match."
                );
            } else {
                confirmPassword.setCustomValidity("");
            }

        }

        password.addEventListener("input", checkPasswords);
        confirmPassword.addEventListener("input", checkPasswords);

        signupForm.addEventListener("submit", checkPasswords);

    }

}


/* =========================================
   YMCA SIERRA LEONE
   RESOURCE LIBRARY FUNCTIONALITY
========================================= */

const resourceSearch = document.querySelector("#resource-search");
const resourceSort = document.querySelector("[data-resource-sort]");
const resourceGrid = document.querySelector("[data-resource-grid]");

if (resourceSearch && resourceSort && resourceGrid) {

    const resourceCards = Array.from(
        resourceGrid.querySelectorAll("[data-resource-card]")
    );

    const categoryButtons = document.querySelectorAll(
        "[data-resource-category]"
    );

    let activeCategory = "all";

    // Create a message for empty search results
    const emptyMessage = document.createElement("p");

    emptyMessage.textContent = "No resources found. Try another search or category.";

    emptyMessage.setAttribute("role", "status");
    emptyMessage.setAttribute("aria-live", "polite");
    emptyMessage.hidden = true;

    resourceGrid.after(emptyMessage);

    // Search, filter and sort resources
    function updateResources() {

        const searchText = resourceSearch.value
            .trim()
            .toLowerCase();

        let visibleCount = 0;

        resourceCards.forEach((card) => {

            const category = card.dataset.category || "";
            const cardText = card.textContent.toLowerCase();

            const matchesSearch = cardText.includes(searchText);

            const matchesCategory =
                activeCategory === "all" ||
                category === activeCategory;

            const shouldShow = matchesSearch && matchesCategory;

            card.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }

        });

        // Display empty results message
        emptyMessage.hidden = visibleCount !== 0;

    }

    // Search resources while typing
    resourceSearch.addEventListener("input", updateResources);

    // Filter resources by category
    categoryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            activeCategory = button.dataset.resourceCategory;

            categoryButtons.forEach((categoryButton) => {

                const isActive =
                    categoryButton === button;

                categoryButton.classList.toggle(
                    "is-active",
                    isActive
                );

                categoryButton.setAttribute(
                    "aria-pressed",
                    String(isActive)
                );

            });

            updateResources();

        });

    });

    // Sort resources
    resourceSort.addEventListener("change", () => {

        const sortType = resourceSort.value;

        const sortedCards = [...resourceCards];

        if (sortType === "az") {

            sortedCards.sort((a, b) => {

                const titleA =
                    a.querySelector("h2")?.textContent.trim() || "";

                const titleB =
                    b.querySelector("h2")?.textContent.trim() || "";

                return titleA.localeCompare(titleB);

            });

        } else {

            sortedCards.sort((a, b) => {

                return (
                    Number(b.dataset.newest || 0) -
                    Number(a.dataset.newest || 0)
                );

            });

        }

        sortedCards.forEach((card) => {
            resourceGrid.appendChild(card);
        });

        updateResources();

    });

    // Run when the page loads
    updateResources();

}


// ==========================================
// YMCA SIERRA LEONE - EVENTS FUNCTIONALITY
// ==========================================

const eventCards = document.querySelectorAll("[data-event-card]");
const eventMonth = document.querySelector("[data-event-month]");
const registeredOnly = document.querySelector("[data-event-registered]");

const eventCategoryButtons = document.querySelectorAll(
    "[data-event-category]"
);

if (eventCards.length > 0) {

    let activeEventCategory = "all";

    // Create an empty results message
    const eventEmptyMessage = document.createElement("p");

    eventEmptyMessage.textContent =
        "No events found. Try changing your filters.";

    eventEmptyMessage.setAttribute("role", "status");
    eventEmptyMessage.setAttribute("aria-live", "polite");
    eventEmptyMessage.hidden = true;

    const eventList = eventCards[0].parentElement;

    eventList.after(eventEmptyMessage);

    // Filter events
    function filterEvents() {

        let visibleEvents = 0;

        eventCards.forEach((event) => {

            const category = event.dataset.category || "";
            const month = event.dataset.month || "";
            const isRegistered =
                event.dataset.registered === "true";

            const categoryMatch =
                activeEventCategory === "all" ||
                category === activeEventCategory;

            const monthMatch =
                !eventMonth ||
                eventMonth.value === "all" ||
                month === eventMonth.value;

            const registeredMatch =
                !registeredOnly ||
                !registeredOnly.checked ||
                isRegistered;

            const shouldShow =
                categoryMatch &&
                monthMatch &&
                registeredMatch;

            event.hidden = !shouldShow;

            if (shouldShow) {
                visibleEvents++;
            }

        });

        eventEmptyMessage.hidden = visibleEvents !== 0;

    }

    // Category filtering
    eventCategoryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            activeEventCategory =
                button.dataset.eventCategory;

            eventCategoryButtons.forEach((categoryButton) => {

                const active = categoryButton === button;

                categoryButton.classList.toggle("is-active", active);

                categoryButton.setAttribute(
                    "aria-pressed",
                    String(active)
                );

            });

            filterEvents();

        });

    });

    // Month filtering
    if (eventMonth) {
        eventMonth.addEventListener("change", filterEvents);
    }

    // Registered events filtering
    if (registeredOnly) {
        registeredOnly.addEventListener("change", filterEvents);
    }

    // Run filters when the page loads
    filterEvents();

}


// ==========================================
// EVENT REGISTRATION FUNCTIONALITY
// ==========================================

const registrationButtons = document.querySelectorAll(
    "[data-register-event]"
);

registrationButtons.forEach((button) => {

    const eventCard = button.closest("[data-event-card]");

    if (!eventCard) return;

    const eventId = eventCard.dataset.eventId;

    if (!eventId) return;

    const storageKey = `ymca-registration-${eventId}`;

    // Restore saved registration
    function updateRegistrationUI(isRegistered) {

        eventCard.dataset.registered = String(isRegistered);

        button.textContent = isRegistered
            ? "Cancel Registration"
            : "Register";

        button.setAttribute(
            "aria-pressed",
            String(isRegistered)
        );

    }

    // Check saved registration
    const savedRegistration =
        localStorage.getItem(storageKey) === "true";

    updateRegistrationUI(savedRegistration);

    // Register or cancel registration
    button.addEventListener("click", () => {

        const isRegistered =
            eventCard.dataset.registered === "true";

        const newRegistrationStatus = !isRegistered;

        localStorage.setItem(
            storageKey,
            String(newRegistrationStatus)
        );

        updateRegistrationUI(newRegistrationStatus);

        // Update registered-only filtering
        const registeredFilter = document.querySelector(
            "[data-event-registered]"
        );

        if (registeredFilter) {
            registeredFilter.dispatchEvent(
                new Event("change", { bubbles: true })
            );
        }

        alert(
            newRegistrationStatus
                ? "You have successfully registered for this event!"
                : "Your event registration has been cancelled."
        );

    });

});



// ======================================
// YMCA SIERRA LEONE - JAVASCRIPT
// Responsive Navigation Menu
// ======================================

document.querySelectorAll("[data-nav-toggle]").forEach((button) => {

    const navId = button.getAttribute("aria-controls");
    const navigation = document.getElementById(navId);

    if (!navigation) return;

    // Open and close the navigation menu
    button.addEventListener("click", () => {

        const isOpen = navigation.classList.toggle("is-open");

        button.setAttribute("aria-expanded", String(isOpen));

    });

    // Close menu when a navigation link is clicked
    navigation.querySelectorAll("a").forEach((link) => {

        link.addEventListener("click", () => {

            navigation.classList.remove("is-open");
            button.setAttribute("aria-expanded", "false");

        });

    });

    // Close menu when Escape key is pressed
    document.addEventListener("keydown", (event) => {

        if (event.key === "Escape") {

            navigation.classList.remove("is-open");
            button.setAttribute("aria-expanded", "false");

        }

    });

});


// ======================================
// PASSWORD VISIBILITY TOGGLE
// ======================================

document.querySelectorAll("[data-password-toggle]").forEach((button) => {

    button.addEventListener("click", () => {

        const inputId = button.getAttribute("aria-controls");
        const passwordInput = document.getElementById(inputId);

        if (!passwordInput) return;

        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";

        button.textContent = isPassword ? "Hide" : "Show";

        button.setAttribute(
            "aria-label",
            isPassword ? "Hide password" : "Show password"
        );

    });

});


// ======================================
// SIGNUP PASSWORD VALIDATION
// ======================================

const signupForm = document.querySelector(
    'form[action="signup.php"]'
);

if (signupForm) {

    const password = document.getElementById("signup-password");
    const confirmPassword = document.getElementById("confirm-password");

    if (password && confirmPassword) {

        function checkPasswords() {

            if (confirmPassword.value === "") {
                confirmPassword.setCustomValidity("");
            } else if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity(
                    "Passwords do not match."
                );
            } else {
                confirmPassword.setCustomValidity("");
            }

        }

        password.addEventListener("input", checkPasswords);
        confirmPassword.addEventListener("input", checkPasswords);

        signupForm.addEventListener("submit", checkPasswords);

    }

}


/* =========================================
   YMCA SIERRA LEONE
   RESOURCE LIBRARY FUNCTIONALITY
========================================= */

const resourceSearch = document.querySelector("#resource-search");
const resourceSort = document.querySelector("[data-resource-sort]");
const resourceGrid = document.querySelector("[data-resource-grid]");

if (resourceSearch && resourceSort && resourceGrid) {

    const resourceCards = Array.from(
        resourceGrid.querySelectorAll("[data-resource-card]")
    );

    const categoryButtons = document.querySelectorAll(
        "[data-resource-category]"
    );

    let activeCategory = "all";

    // Create a message for empty search results
    const emptyMessage = document.createElement("p");

    emptyMessage.textContent = "No resources found. Try another search or category.";

    emptyMessage.setAttribute("role", "status");
    emptyMessage.setAttribute("aria-live", "polite");
    emptyMessage.hidden = true;

    resourceGrid.after(emptyMessage);

    // Search, filter and sort resources
    function updateResources() {

        const searchText = resourceSearch.value
            .trim()
            .toLowerCase();

        let visibleCount = 0;

        resourceCards.forEach((card) => {

            const category = card.dataset.category || "";
            const cardText = card.textContent.toLowerCase();

            const matchesSearch = cardText.includes(searchText);

            const matchesCategory =
                activeCategory === "all" ||
                category === activeCategory;

            const shouldShow = matchesSearch && matchesCategory;

            card.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }

        });

        // Display empty results message
        emptyMessage.hidden = visibleCount !== 0;

    }

    // Search resources while typing
    resourceSearch.addEventListener("input", updateResources);

    // Filter resources by category
    categoryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            activeCategory = button.dataset.resourceCategory;

            categoryButtons.forEach((categoryButton) => {

                const isActive =
                    categoryButton === button;

                categoryButton.classList.toggle(
                    "is-active",
                    isActive
                );

                categoryButton.setAttribute(
                    "aria-pressed",
                    String(isActive)
                );

            });

            updateResources();

        });

    });

    // Sort resources
    resourceSort.addEventListener("change", () => {

        const sortType = resourceSort.value;

        const sortedCards = [...resourceCards];

        if (sortType === "az") {

            sortedCards.sort((a, b) => {

                const titleA =
                    a.querySelector("h2")?.textContent.trim() || "";

                const titleB =
                    b.querySelector("h2")?.textContent.trim() || "";

                return titleA.localeCompare(titleB);

            });

        } else {

            sortedCards.sort((a, b) => {

                return (
                    Number(b.dataset.newest || 0) -
                    Number(a.dataset.newest || 0)
                );

            });

        }

        sortedCards.forEach((card) => {
            resourceGrid.appendChild(card);
        });

        updateResources();

    });

    // Run when the page loads
    updateResources();

}


// ==========================================
// YMCA SIERRA LEONE - EVENTS FUNCTIONALITY
// ==========================================

const eventCards = document.querySelectorAll("[data-event-card]");
const eventMonth = document.querySelector("[data-event-month]");
const registeredOnly = document.querySelector("[data-event-registered]");

const eventCategoryButtons = document.querySelectorAll(
    "[data-event-category]"
);

if (eventCards.length > 0) {

    let activeEventCategory = "all";

    // Create an empty results message
    const eventEmptyMessage = document.createElement("p");

    eventEmptyMessage.textContent =
        "No events found. Try changing your filters.";

    eventEmptyMessage.setAttribute("role", "status");
    eventEmptyMessage.setAttribute("aria-live", "polite");
    eventEmptyMessage.hidden = true;

    const eventList = eventCards[0].parentElement;

    eventList.after(eventEmptyMessage);

    // Filter events
    function filterEvents() {

        let visibleEvents = 0;

        eventCards.forEach((event) => {

            const category = event.dataset.category || "";
            const month = event.dataset.month || "";
            const isRegistered =
                event.dataset.registered === "true";

            const categoryMatch =
                activeEventCategory === "all" ||
                category === activeEventCategory;

            const monthMatch =
                !eventMonth ||
                eventMonth.value === "all" ||
                month === eventMonth.value;

            const registeredMatch =
                !registeredOnly ||
                !registeredOnly.checked ||
                isRegistered;

            const shouldShow =
                categoryMatch &&
                monthMatch &&
                registeredMatch;

            event.hidden = !shouldShow;

            if (shouldShow) {
                visibleEvents++;
            }

        });

        eventEmptyMessage.hidden = visibleEvents !== 0;

    }

    // Category filtering
    eventCategoryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            activeEventCategory =
                button.dataset.eventCategory;

            eventCategoryButtons.forEach((categoryButton) => {

                const active = categoryButton === button;

                categoryButton.classList.toggle("is-active", active);

                categoryButton.setAttribute(
                    "aria-pressed",
                    String(active)
                );

            });

            filterEvents();

        });

    });

    // Month filtering
    if (eventMonth) {
        eventMonth.addEventListener("change", filterEvents);
    }

    // Registered events filtering
    if (registeredOnly) {
        registeredOnly.addEventListener("change", filterEvents);
    }

    // Run filters when the page loads
    filterEvents();

}


// ==========================================
// EVENT REGISTRATION FUNCTIONALITY
// ==========================================

const registrationButtons = document.querySelectorAll(
    "[data-register-event]"
);

registrationButtons.forEach((button) => {

    const eventCard = button.closest("[data-event-card]");

    if (!eventCard) return;

    const eventId = eventCard.dataset.eventId;

    if (!eventId) return;

    const storageKey = `ymca-registration-${eventId}`;

    // Restore saved registration
    function updateRegistrationUI(isRegistered) {

        eventCard.dataset.registered = String(isRegistered);

        button.textContent = isRegistered
            ? "Cancel Registration"
            : "Register";

        button.setAttribute(
            "aria-pressed",
            String(isRegistered)
        );

    }

    // Check saved registration
    const savedRegistration =
        localStorage.getItem(storageKey) === "true";

    updateRegistrationUI(savedRegistration);

    // Register or cancel registration
    button.addEventListener("click", () => {

        const isRegistered =
            eventCard.dataset.registered === "true";

        const newRegistrationStatus = !isRegistered;

        localStorage.setItem(
            storageKey,
            String(newRegistrationStatus)
        );

        updateRegistrationUI(newRegistrationStatus);

        // Update registered-only filtering
        const registeredFilter = document.querySelector(
            "[data-event-registered]"
        );

        if (registeredFilter) {
            registeredFilter.dispatchEvent(
                new Event("change", { bubbles: true })
            );
        }

        alert(
            newRegistrationStatus
                ? "You have successfully registered for this event!"
                : "Your event registration has been cancelled."
        );

    });

});
