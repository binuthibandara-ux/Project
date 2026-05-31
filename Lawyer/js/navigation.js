// js/navigation.js
document.addEventListener("DOMContentLoaded", function () {
    loadNavigationMenu();
});

function loadNavigationMenu() {
    const navContainer = document.getElementById("navigation-sidebar-container");
    if (!navContainer) return;

    // Asynchronously fetch the isolated navbar template
    fetch("navigation.html")
        .then(response => {
            if (!response.ok) throw new Error("Navigation structural file could not be parsed.");
            return response.text();
        })
        .then(htmlMarkup => {
            // Inject navigation into current interface layout slot
            navContainer.innerHTML = htmlMarkup;
            highlightActiveLink();
        })
        .catch(err => console.error("Navigation Injection Engine Failure:", err));
}

function highlightActiveLink() {
    // Detect current running script page context path name string
    const currentPath = window.location.pathname;
    const pageFilename = currentPath.substring(currentPath.lastIndexOf('/') + 1);

    // Clear active flags across layout scope elements and map targeted configurations
    if (pageFilename === "dashboard.html" || pageFilename === "") {
        setActiveTab("nav-dashboard");
    } else if (pageFilename === "appointments.html") {
        setActiveTab("nav-appointments");
    } else if (pageFilename === "availability.html") {
        setActiveTab("nav-availability");
    } else if (pageFilename === "cases.html") {
        setActiveTab("nav-cases");
    } else if (pageFilename === "documents.html") {
        setActiveTab("nav-documents");
    }
}

function setActiveTab(elementId) {
    const targetLink = document.getElementById(elementId);
    if (targetLink) {
        targetLink.classList.add("active");
    }
}