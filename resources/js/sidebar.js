$(document).ready(function () {

    const sidebar = $("#sidebar");
    const toggleBtn = $("#toggleSidebar");

    /* =========================
       RESTORE SIDEBAR STATE
    ========================== */

    if (localStorage.getItem("sidebarCollapsed") === "true") {
        sidebar.addClass("collapsed");
    }

    /* =========================
       TOGGLE SIDEBAR
    ========================== */

    toggleBtn.on("click", function () {
        sidebar.toggleClass("collapsed");

        localStorage.setItem(
            "sidebarCollapsed",
            sidebar.hasClass("collapsed")
        );
    });

});
