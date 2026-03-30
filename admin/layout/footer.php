</div><!-- Akhir dari elemen #content yang dimulai di header -->
    
    <!-- Library JQuery (Diperlukan oleh banyak plugin) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Library Bootstrap 5 (Untuk komponen UI dan desain responsif) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Library DataTables (Untuk fitur tabel interaktif: pencarian, sorting, pagination) -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <!-- Library SweetAlert2 (Untuk tampilan popup pesan yang modern) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Helper untuk memicu SweetAlert dari PHP (Gunakan prefix path dari header) -->
    <script src="<?= $asset_prefix ?>assets/js/alert.js"></script>
    
    <!-- Script Kustom khusus halaman Admin -->
    <script src="<?= $asset_prefix ?>assets/js/admin/script.js"></script>
</body>
</html>
