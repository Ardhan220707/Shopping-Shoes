$(document).ready(function() {
    if ($('#productTable').length) {
        $('#productTable').DataTable({
            "pageLength": 10,
            "language": {
                "search": "Cari Cepat:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            }
        });
    }

    $("#sidebarToggle").click(function() {
        $("#sidebar").toggleClass("active");
    });
});
