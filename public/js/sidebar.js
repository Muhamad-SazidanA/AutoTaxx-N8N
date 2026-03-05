// Admin Sidebar JavaScript - Nanonets Style
(function () {
    "use strict";

    // Get elements
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");

    // Popover Triggers
    const supportTrigger = document.getElementById("supportTrigger");
    const accountTrigger = document.getElementById("accountTrigger");

    // Popovers
    const supportPopover = document.getElementById("supportPopover");
    const accountPopover = document.getElementById("accountPopover");

    // Modals
    const accountModal = document.getElementById("accountModal");
    const openSettingsBtn = document.getElementById("openSettingsBtn");
    const closeAccountModalBtn = document.getElementById("closeAccountModal");

    // Existing Profile Dropdown Elements (keep for backward compatibility)
    const profileSection = document.querySelector(".profile-section");
    const profileTrigger = document.querySelector(".profile-trigger");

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

        // Close any open popovers when toggling sidebar
        closeAllPopovers();

        // Save state to localStorage
        localStorage.setItem("sidebarCollapsed", isCollapsed);

        // Trigger resize event for any charts or responsive elements
        window.dispatchEvent(new Event("resize"));
    }

    // Add click event to sidebar toggle button
    sidebarToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        if (window.innerWidth <= 1024) {
            sidebar.classList.toggle("open");
        } else {
            toggleSidebar();
        }
    });

    // ==========================================
    // Popover Logic (Support & Account)
    // ==========================================

    function togglePopover(trigger, popover) {
        if (!trigger || !popover) return;

        // Check if currently visible
        const isVisible = popover.classList.contains("visible");

        // Close all first
        closeAllPopovers();

        if (!isVisible) {
            // Show it
            positionPopover(trigger, popover);
            popover.classList.add("visible");
        }
    }

    function positionPopover(trigger, popover) {
        const rect = trigger.getBoundingClientRect();
        const isCollapsed = sidebar.classList.contains("collapsed");

        // Reset styles
        popover.style.left = "";
        popover.style.bottom = "";
        popover.style.top = "";
        popover.style.transform = "";

        if (window.innerWidth <= 768) {
            // Mobile: Center above bottom nav/footer
            popover.style.left = "50%";
            popover.style.transform = "translateX(-50%) translateY(0)";
            popover.style.bottom = "80px";
            return;
        }

        const viewportHeight = window.innerHeight;
        // Align popover bottom with trigger bottom, opening upward
        const bottomOffset = viewportHeight - rect.bottom + 4;

        if (isCollapsed) {
            // Collapsed: Show to the RIGHT of the icon
            const leftPos = rect.right + 10;
            popover.style.left = `${leftPos}px`;
            popover.style.bottom = `${bottomOffset}px`;
        } else {
            // Expanded: Show to the right of the sidebar
            popover.style.left = "230px";
            popover.style.bottom = `${bottomOffset}px`;
        }
    }

    function closeAllPopovers() {
        if (supportPopover) supportPopover.classList.remove("visible");
        if (accountPopover) accountPopover.classList.remove("visible");
        // Also close old profile dropdown if it exists
        if (profileSection) profileSection.classList.remove("open");
    }

    // Event Listeners for Popovers
    if (supportTrigger) {
        supportTrigger.addEventListener("click", function (e) {
            e.stopPropagation();
            togglePopover(supportTrigger, supportPopover);
        });
    }

    if (accountTrigger) {
        accountTrigger.addEventListener("click", function (e) {
            e.stopPropagation();
            togglePopover(accountTrigger, accountPopover);
        });
    }

    // Modal Logic
    if (openSettingsBtn && accountModal) {
        openSettingsBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            closeAllPopovers(); // Close popover before opening modal
            accountModal.classList.add("visible");
            document.body.classList.add("modal-open");
        });
    }

    if (closeAccountModalBtn) {
        closeAccountModalBtn.addEventListener("click", function () {
            accountModal.classList.remove("visible");
            document.body.classList.remove("modal-open");
        });
    }

    // Close modal when clicking outside content
    if (accountModal) {
        accountModal.addEventListener("click", function (e) {
            if (e.target === accountModal) {
                accountModal.classList.remove("visible");
                document.body.classList.remove("modal-open");
            }
        });
    }

    // Global click outside listener
    document.addEventListener("click", function (e) {
        const safeZones = [
            sidebar,
            sidebarToggle,
            supportTrigger,
            accountTrigger,
            supportPopover,
            accountPopover,
            profileTrigger,
            profileSection,
        ];

        let isInsideSafeZone = false;
        for (const zone of safeZones) {
            if (zone && zone.contains(e.target)) {
                isInsideSafeZone = true;
                break;
            }
        }

        // Handle mobile: close sidebar when clicking outside
        if (window.innerWidth <= 1024) {
            if (
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)
            ) {
                if (sidebar.classList.contains("open")) {
                    sidebar.classList.remove("open");
                }
            }
        }

        if (!isInsideSafeZone) {
            closeAllPopovers();
        }
    });

    // Handle window resize
    let resizeTimer;
    window.addEventListener("resize", function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            // Reset mobile state if window is resized to desktop
            if (window.innerWidth > 1024) {
                sidebar.classList.remove("open");
            }
            closeAllPopovers(); // Close on resize to avoid positioning bugs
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

    // Tooltip functionality for collapsed sidebar (nav items only)
    function createTooltip(element, text) {
        const tooltip = document.createElement("div");
        tooltip.className = "nav-tooltip";
        tooltip.textContent = text;
        document.body.appendChild(tooltip);
        return tooltip;
    }

    function showTooltip(element, tooltip) {
        if (!sidebar.classList.contains("collapsed")) return;

        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.right + 12 + "px";
        tooltip.style.top =
            rect.top + rect.height / 2 - tooltip.offsetHeight / 2 + "px";
        tooltip.classList.add("visible");
    }

    function hideTooltip(tooltip) {
        tooltip.classList.remove("visible");
    }

    // Add tooltips to nav items
    navLinks.forEach((link) => {
        const textElement = link.querySelector(".nav-text");
        if (textElement) {
            const text = textElement.textContent.trim();
            const tooltip = createTooltip(link, text);

            link.addEventListener("mouseenter", () =>
                showTooltip(link, tooltip),
            );
            link.addEventListener("mouseleave", () => hideTooltip(tooltip));
        }
    });

    // Clean up tooltips when sidebar is expanded
    sidebar.addEventListener("transitionend", function () {
        if (!sidebar.classList.contains("collapsed")) {
            const tooltips = document.querySelectorAll(".nav-tooltip");
            tooltips.forEach((t) => t.classList.remove("visible"));
        }
    });

    console.log("Admin sidebar initialized (Enhanced)");
})();
