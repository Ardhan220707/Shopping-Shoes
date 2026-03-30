<?php
// Memulai session untuk menyimpan data login pengguna di seluruh halaman
session_start();

/**
 * Class DB
 * Merupakan jantung aplikasi untuk menangani koneksi database,
 * eksekusi query (CRUD), dan fungsi bantuan (Helper) untuk sistem login.
 */
class DB {
    // Konfigurasi koneksi database MySQL
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "ShoppingShoes";

    private $conn;

    // Constructor: Otomatis menjalankan koneksi saat class DB dipanggil pertama kali
    public function __construct()
    {
        $this->conn = $this->connDB();
    }

    // Fungsi untuk melakukan koneksi ke MySQL menggunakan mysqli
    public function connDB() 
    {
        $conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
        if (!$conn) {
            // Jika koneksi gagal, sistem akan berhenti dan menampilkan pesan error
            die("Connection failed: " . mysqli_connect_error());
        }
        return $conn;
    }

    // Fungsi Keamanan: Membersihkan input string agar aman dari SQL Injection (serangan hacker)
    public function escape($str) {
        return mysqli_real_escape_string($this->conn, $str);
    }

    // Fungsi untuk mengambil banyak data sekaligus (biasanya untuk perulangan tabel atau list)
    public function getData($sql)
    {
        $result = mysqli_query($this->conn, $sql);
        $data = [];
        if ($result && mysqli_num_rows($result) > 0) {
            // Memasukkan hasil query ke dalam array
            while ($row = mysqli_fetch_assoc($result)){
                $data[] = $row;
            }
        }
        return $data;
    }

    // Fungsi untuk mengambil hanya SATU baris data (biasanya untuk detail produk atau profil user)
    public function getValue($sql)
    {
        $result = mysqli_query($this->conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null; // Mengembalikan null jika data tidak ditemukan
    }

    // Fungsi untuk menjalankan query sederhana seperti INSERT, UPDATE, atau DELETE
    public function runQuery($sql)
    {
        return mysqli_query($this->conn, $sql);
    }

    // Fungsi untuk mendapatkan ID terakhir yang baru saja dimasukkan ke database (AUTO_INCREMENT)
    public function lastInsertId() {
        return mysqli_insert_id($this->conn);
    }

    /**
     * AUTH HELPERS (Fungsi Bantuan Autentikasi)
     */

    // Fungsi untuk memproses login pengguna
    public function checkLogin($email, $password) {
        $email = $this->escape($email); // Bersihkan email dari karakter berbahaya
        // Cari user yang emailnya cocok dan statusnya masih aktif
        $sql = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
        $user = $this->getValue($sql);
        
        // Cek apakah user ada dan password yang dimasukkan cocok dengan yang ada di database (BCRYPT)
        if ($user && password_verify($password, $user['password'])) {
            // Simpan data user ke dalam Session agar bisa diakses di halaman lain
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            return $user;
        }
        return false; // Login gagal
    }

    // Fungsi untuk mengalihkan halaman (Redirect) secara otomatis berdasarkan Role (admin/kurir/user)
    public function redirectByRole($role) {
        switch ($role) {
            case 'admin': header("Location: ../admin/index.php"); break;
            case 'courier': header("Location: ../courier/index.php"); break;
            default: header("Location: ../index.php"); break;
        }
        exit();
    }

    // Fungsi untuk mengecek apakah saat ini ada pengguna yang sedang login
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Fungsi untuk mengecek hak akses (Role) pengguna saat ini
    public function hasRole($roles) {
        if (!$this->isLoggedIn()) return false;
        // Jika parameter berupa array (banyak role), cek apakah role user ada di dalamnya
        if (is_array($roles)) {
            return in_array($_SESSION['user_role'], $roles);
        }
        // Jika parameter tunggal, bandingkan langsung
        return $_SESSION['user_role'] == $roles;
    }
}
?>