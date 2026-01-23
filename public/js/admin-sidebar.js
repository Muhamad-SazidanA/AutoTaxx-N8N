// Admin Sidebar JavaScript
(function () {
    "use strict";

    // Get elements
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const mainContent = document.getElementById("mainContent");

    // Check if elements exist
    if (!sidebar || !sidebarToggle) {
        console.warn("Sidebar elements not found");
        return;
    }

    // Load saved state from localStorage
    const savedState = localStorage.getItem("sidebarCollapsed");
    if (savedState === "true") {
        sidebar.classList.add("collapsed");
        document.body.classList.add("sidebar-collapsed");
    }

    // Toggle sidebar
    function toggleSidebar() {
        sidebar.classList.toggle("collapsed");

        // Update body class for modal positioning
        const isCollapsed = sidebar.classList.contains("collapsed");
        if (isCollapsed) {
            document.body.classList.add("sidebar-collapsed");
        } else {
            document.body.classList.remove("sidebar-collapsed");
        }

        // Save state to localStorage
        localStorage.setItem("sidebarCollapsed", isCollapsed);

        // Trigger resize event for any charts or responsive elements
        window.dispatchEvent(new Event("resize"));
    }

    // Add click event to toggle button
    sidebarToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        if (window.innerWidth <= 1024) {
            sidebar.classList.toggle("open");
        } else {
            toggleSidebar();
        }
    });

    // Handle mobile: close sidebar when clicking outside
    if (window.innerWidth <= 1024) {
        document.addEventListener("click", function (e) {
            if (
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)
            ) {
                if (sidebar.classList.contains("open")) {
                    sidebar.classList.remove("open");
                }
            }
        });
    }

    // Handle window resize
    let resizeTimer;
    window.addEventListener("resize", function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            // Reset mobile state if window is resized to desktop
            if (window.innerWidth > 1024) {
                sidebar.classList.remove("open");
            }
        }, 250);
    });

    // Add smooth scroll behavior to navigation links
    const navLinks = sidebar.querySelectorAll(".nav-item");
    navLinks.forEach((link) => {
        link.addEventListener("click", function () {
            // Remove active class from all links
            navLinks.forEach((l) => l.classList.remove("active"));
            // Add active class to clicked link
            this.classList.add("active");

            // On mobile, close sidebar after clicking a link
            if (window.innerWidth <= 1024) {
                sidebar.classList.remove("open");
            }
        });
    });

    // Add tooltip functionality when sidebar is collapsed
    function createTooltip(element, text) {
        const tooltip = document.createElement("div");
        tooltip.className = "nav-tooltip";
        tooltip.textContent = text;
        tooltip.style.cssText = `
            position: fixed;
            background: #1f2937;
            color: #ffffff;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
            z-index: 10000;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        `;
        document.body.appendChild(tooltip);

        return tooltip;
    }

    function showTooltip(element, tooltip) {
        if (!sidebar.classList.contains("collapsed")) return;

        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.right + 12 + "px";
        tooltip.style.top =
            rect.top + rect.height / 2 - tooltip.offsetHeight / 2 + "px";
        tooltip.style.opacity = "1";
    }

    function hideTooltip(tooltip) {
        tooltip.style.opacity = "0";
    }

    // Add tooltips to nav items
    navLinks.forEach((link) => {
        const textElement = link.querySelector(".nav-text");
        if (textElement) {
            const text = textElement.textContent.trim();
            const tooltip = createTooltip(link, text);

            link.addEventListener("mouseenter", () =>
                showTooltip(link, tooltip)
            );
            link.addEventListener("mouseleave", () => hideTooltip(tooltip));
        }
    });

    // Clean up tooltips when sidebar is expanded
    sidebar.addEventListener("transitionend", function () {
        if (!sidebar.classList.contains("collapsed")) {
            const tooltips = document.querySelectorAll(".nav-tooltip");
            tooltips.forEach((t) => (t.style.opacity = "0"));
        }
    });

    // Add tooltip for user profile when sidebar is collapsed
    const userProfile = document.getElementById("userProfile");
    if (userProfile) {
        let profileTooltip = null;

        function createProfileTooltip() {
            const tooltip = document.createElement("div");
            tooltip.className = "user-profile-tooltip";
            const userName =
                document.querySelector(".user-name")?.textContent?.trim() ||
                "User";
            const userRole =
                document.querySelector(".user-role")?.textContent?.trim() ||
                "User";
            tooltip.innerHTML = `
                <div class="user-detail-name">${userName}</div>
                <div class="user-detail-role">${userRole}</div>
            `;
            document.body.appendChild(tooltip);
            return tooltip;
        }

        userProfile.addEventListener("mouseenter", function () {
            if (!sidebar.classList.contains("collapsed")) return;

            if (!profileTooltip) {
                profileTooltip = createProfileTooltip();
            }

            const rect = userProfile.getBoundingClientRect();
            profileTooltip.style.left = rect.right + 16 + "px";
            profileTooltip.style.top =
                rect.top +
                rect.height / 2 -
                profileTooltip.offsetHeight / 2 +
                "px";
            profileTooltip.classList.add("visible");
        });

        userProfile.addEventListener("mouseleave", function () {
            if (profileTooltip) {
                profileTooltip.classList.remove("visible");
            }
        });
    }

    console.log("Admin sidebar initialized");
})();
