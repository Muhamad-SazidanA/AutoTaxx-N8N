// users.js - User table filter, search, and select all

document.addEventListener("DOMContentLoaded", function () {
    // Tab filter
    document.querySelectorAll(".table-tab").forEach(function (tab) {
        tab.addEventListener("click", function () {
            document
                .querySelectorAll(".table-tab")
                .forEach((t) => t.classList.remove("active"));
            tab.classList.add("active");
            const filter = tab.getAttribute("data-filter");
            filterUserRows(
                filter,
                document.querySelector(".table-search-input").value,
            );
        });
    });

    // Search
    const searchInput = document.querySelector(".table-search-input");
    if (searchInput) {
        searchInput.addEventListener("input", function () {
            const activeTab = document.querySelector(".table-tab.active");
            const filter = activeTab
                ? activeTab.getAttribute("data-filter")
                : "all";
            filterUserRows(filter, searchInput.value);
        });
    }

    // Select all
    const selectAll = document.getElementById("selectAllUser");
    if (selectAll) {
        selectAll.addEventListener("change", function () {
            document
                .querySelectorAll("#userTableBody .user-checkbox")
                .forEach((cb) => {
                    cb.checked = selectAll.checked;
                });
        });
    }

    // Uncheck select all if any row unchecked
    document.querySelectorAll("#userTableBody .user-checkbox").forEach((cb) => {
        cb.addEventListener("change", function () {
            const all = document.querySelectorAll(
                "#userTableBody .user-checkbox",
            );
            const checked = Array.from(all).filter((x) => x.checked).length;
            selectAll.checked = checked === all.length;
            selectAll.indeterminate = checked > 0 && checked < all.length;
        });
    });
});

function filterUserRows(role, search) {
    search = (search || "").toLowerCase();
    document.querySelectorAll("#userTableBody tr").forEach(function (row) {
        // Get role from data attribute if available, fallback to badge text
        let userRole = row.getAttribute("data-role");
        if (!userRole) {
            // fallback: parse pill text
            const pill = row.querySelector(".status-pill");
            if (pill) {
                const pillText = pill.textContent.trim().toLowerCase();
                userRole =
                    pillText === "admin"
                        ? "admin"
                        : pillText === "user"
                          ? "user"
                          : pillText;
            } else {
                userRole = "";
            }
        }
        userRole = userRole.toLowerCase();
        const name =
            row.querySelector(".cell-nama")?.textContent.toLowerCase() || "";
        const email =
            row.querySelector(".scrollable-col")?.textContent.toLowerCase() ||
            "";
        let show = true;
        if (role && role !== "all") {
            show = userRole === role;
        }
        if (show && search) {
            show = name.includes(search) || email.includes(search);
        }
        row.style.display = show ? "" : "none";
    });
}
