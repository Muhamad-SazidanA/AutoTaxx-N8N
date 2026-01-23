// app.js - Core functionality and utilities

// Toast notification system
window.showToast = function (message, type = "success") {
    const toast = document.getElementById("toast");
    const toastMessage = toast.querySelector(".toast-message");
    const successIcon = toast.querySelector(".toast-icon-success");
    const errorIcon = toast.querySelector(".toast-icon-error");

    toastMessage.textContent = message;

    // Show/hide icons based on type
    if (type === "success") {
        successIcon.style.display = "block";
        errorIcon.style.display = "none";
        toast.classList.add("toast-success");
        toast.classList.remove("toast-error");
    } else {
        successIcon.style.display = "none";
        errorIcon.style.display = "block";
        toast.classList.add("toast-error");
        toast.classList.remove("toast-success");
    }

    toast.classList.remove("hidden");
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => {
            toast.classList.add("hidden");
        }, 300);
    }, 3000);
};

// Format currency
window.formatCurrency = function (amount) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount);
};

// Format date
window.formatDate = function (dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
};

// CSRF Token setup for AJAX requests
window.setupCSRF = function () {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.csrfToken = token.getAttribute("content");
    }
};

// Initialize on page load
document.addEventListener("DOMContentLoaded", function () {
    setupCSRF();
});
