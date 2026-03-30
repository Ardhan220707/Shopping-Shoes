<?php
require_once "../system/module.php";
$db = new DB();

// ─── Deteksi apakah ada filter aktif ─────────────────────────────
$hasFilter = (
    (isset($_GET['query']) && $_GET['query'] != '') ||
    (isset($_GET['brand']) && $_GET['brand'] != '') ||
    (isset($_GET['cat'])   && $_GET['cat']   != '')
);

// ─── Data untuk dropdown filter ──────────────────────────────────
$brands     = $db->getData("SELECT * FROM brands ORDER BY name ASC");
$categories = $db->getData("SELECT * FROM categories ORDER BY name ASC");

// ─── MODE FILTER: tampilkan hasil pencarian biasa (grid) ──────────
if ($hasFilter) {
    $where = "WHERE 1=1";
    if (isset($_GET['query']) && $_GET['query'] != '') {
        $q = $db->escape($_GET['query']);
        $where .= " AND (products.name LIKE '%$q%' OR products.description LIKE '%$q%')";
    }
    if (isset($_GET['brand']) && $_GET['brand'] != '') {
        $b = $db->escape($_GET['brand']);
        $where .= " AND brand_id = '$b'";
    }
    if (isset($_GET['cat']) && $_GET['cat'] != '') {
        $c = $db->escape($_GET['cat']);
        $where .= " AND category_id = '$c'";
    }
    $filteredProducts = $db->getData("SELECT products.*, brands.name as brand_name, categories.name as category_name 
                        FROM products 
                        LEFT JOIN brands ON products.brand_id = brands.id 
                        LEFT JOIN categories ON products.category_id = categories.id 
                        $where ORDER BY products.created_at DESC");
} else {
    // ─── MODE SHOWCASE: ambil produk per brand ────────────────────
    $brandSections = [];
    foreach ($brands as $brand) {
        $bid = intval($brand['id']);
        $prods = $db->getData("SELECT products.*, brands.name as brand_name, categories.name as category_name 
                               FROM products 
                               LEFT JOIN brands ON products.brand_id = brands.id 
                               LEFT JOIN categories ON products.category_id = categories.id 
                               WHERE products.brand_id = $bid 
                               ORDER BY products.created_at DESC");
        if (!empty($prods)) {
            $brandSections[] = [
                'brand'    => $brand,
                'products' => $prods,
            ];
        }
    }
}

// Helper: singkatan nama brand untuk badge
function brandInitials($name) {
    $words = explode(' ', $name);
    if (count($words) >= 2) return strtoupper(substr($words[0],0,1).substr($words[1],0,1));
    return strtoupper(substr($name, 0, 2));
}

// Helper: CSS class dari nama kategori
function catClass($catName) {
    $map = [
        'baju'       => 'cat-baju',
        'celana'     => 'cat-celana',
        'running'    => 'cat-running',
        'basketball' => 'cat-basketball',
        'football'   => 'cat-football',
        'sneakers'   => 'cat-sneakers',
        'lifestyle'  => 'cat-lifestyle',
    ];
    $key = strtolower(trim($catName));
    return $map[$key] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ShoppingShoes - Step Into Style</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/shop/style.css">
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<!-- Hero Section -->
<section class="hero px-3 px-lg-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-up">
                <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill fw-bold">NEW COLLECTION 2026</span>
                <h1>Find Your<br><span class="text-primary">Style</span></h1>
                <p class="mb-5">Temukan koleksi premium — sepatu, baju, dan celana dari brand terbaik dunia. Pilih yang mendefinisikan kamu.</p>
                <div class="d-flex gap-3">
                    <a href="#shop" class="btn btn-dark px-5 py-3 rounded-pill fw-bold">Shop Now</a>
                    <a href="orders.php" class="btn btn-outline-dark px-5 py-3 rounded-pill fw-bold">Track Order</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block animate-up" style="animation-delay: 0.2s;">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" style="transform: rotate(3deg);" alt="Hero Shoe">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<div class="filter-bar sticky-top" style="top: 60px;" id="shop">
    <div class="container">
        <form action="" method="get" class="row g-2 g-md-3 align-items-center">
            <div class="col-8 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="query" class="form-control border-start-0 shadow-none" placeholder="Cari produk..." value="<?= $_GET['query'] ?? '' ?>">
                </div>
            </div>
            <div class="col-4 d-md-none">
                <button type="button" class="btn btn-outline-dark w-100 rounded-pill fw-bold" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-sliders"></i>
                </button>
            </div>
            <div class="collapse d-md-flex col-md-7 mt-2 mt-md-0" id="filterCollapse">
                <div class="row g-2 w-100 align-items-center">
                    <div class="col-6 col-md-4">
                        <select name="brand" class="form-select shadow-none">
                            <option value="">Brands</option>
                            <?php foreach($brands as $b): ?>
                                <option value="<?= $b['id'] ?>" <?= (isset($_GET['brand']) && $_GET['brand'] == $b['id']) ? 'selected' : '' ?>><?= $b['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="cat" class="form-select shadow-none">
                            <option value="">Kategori</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (isset($_GET['cat']) && $_GET['cat'] == $c['id']) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">Cari</button>
                    </div>
                    <?php if($hasFilter): ?>
                    <div class="col-12 col-md-1 text-center">
                        <a href="index.php" class="text-danger small fw-bold text-decoration-none">Reset</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<main class="container py-4">

<?php if ($hasFilter): ?>
    <!-- ======================================================= -->
    <!-- MODE FILTER: Grid biasa                                  -->
    <!-- ======================================================= -->
    <div class="d-flex justify-content-between align-items-center mb-4 px-1">
        <h3 class="fw-black m-0 fs-4">Hasil Pencarian</h3>
        <span class="text-muted small"><?= count($filteredProducts) ?> produk ditemukan</span>
    </div>

    <div class="row g-3 g-md-4">
        <?php foreach($filteredProducts as $p): ?>
        <div class="col-6 col-md-4 col-lg-3 animate-up">
            <div class="product-card">
                <div class="product-img-wrapper">
                    <span class="badge-brand"><?= $p['brand_name'] ?></span>
                    <img src="../uploads/<?= $p['image'] ?>" class="product-img" alt="<?= $p['name'] ?>">
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="category-label <?= catClass($p['category_name']) ?>"><?= $p['category_name'] ?></div>
                    <h6 class="product-title text-truncate mb-2" title="<?= $p['name'] ?>"><?= $p['name'] ?></h6>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="price small fw-bold">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                    </div>
                    <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-detail w-100 py-2 py-md-3">Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($filteredProducts)): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
            <h3>Produk tidak ditemukan</h3>
            <p class="text-muted">Coba ubah keyword atau filter yang digunakan.</p>
            <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 mt-3">Lihat Semua</a>
        </div>
        <?php endif; ?>
    </div>

<?php else: ?>
    <!-- ======================================================= -->
    <!-- MODE SHOWCASE: Section per-Brand, horizontal scroll      -->
    <!-- ======================================================= -->
    <section class="showcase-section">

        <?php foreach($brandSections as $idx => $section):
            $brand = $section['brand'];
            $prods = $section['products'];
            $sectionId = 'scroll-' . $brand['id'];
            $initials = brandInitials($brand['name']);
        ?>

        <div class="brand-section animate-up" style="animation-delay: <?= $idx * 0.08 ?>s;">

            <!-- Header Brand -->
            <div class="brand-section-header">
                <div class="brand-section-title">
                    <div class="brand-logo-badge"><?= $initials ?></div>
                    <div>
                        <div class="brand-name-text"><?= $brand['name'] ?></div>
                    </div>
                    <span class="brand-count-badge"><?= count($prods) ?> produk</span>
                </div>
                <a href="index.php?brand=<?= $brand['id'] ?>" class="btn-see-all">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <!-- Scroll Container -->
            <div class="scroll-wrapper">
                <!-- Tombol scroll kiri (desktop) -->
                <button class="scroll-btn left-btn" onclick="scrollRow('<?= $sectionId ?>', -1)">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="brand-scroll-row" id="<?= $sectionId ?>">
                    <?php foreach($prods as $p): ?>
                    <div class="scroll-card-wrapper">
                        <div class="product-card h-100">
                            <div class="product-img-wrapper">
                                <span class="badge-brand"><?= $p['brand_name'] ?></span>
                                <img src="../uploads/<?= $p['image'] ?>" class="product-img" alt="<?= $p['name'] ?>">
                            </div>
                            <div class="card-body p-3">
                                <div class="category-label <?= catClass($p['category_name']) ?>"><?= $p['category_name'] ?></div>
                                <h6 class="product-title text-truncate mb-2" style="font-size:0.95rem;" title="<?= $p['name'] ?>"><?= $p['name'] ?></h6>
                                <div class="price mb-2" style="font-size:1rem;">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                                <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-detail w-100 py-2" style="font-size:0.85rem;">Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Tombol scroll kanan (desktop) -->
                <button class="scroll-btn right-btn" onclick="scrollRow('<?= $sectionId ?>', 1)">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

        </div>

        <?php if ($idx < count($brandSections) - 1): ?>
        <hr class="brand-divider">
        <?php endif; ?>

        <?php endforeach; ?>

        <?php if (empty($brandSections)): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted mb-3 d-block"></i>
            <h3>Belum ada produk</h3>
            <p class="text-muted">Produk akan segera tersedia.</p>
        </div>
        <?php endif; ?>

    </section>

<?php endif; ?>
</main>

<footer class="bg-dark text-white py-5 mt-5">
    <div class="container text-center">
        <h4 class="fw-bold mb-4">ShoppingShoes</h4>
        <p class="text-muted mb-4">&copy; 2026 ShoppingShoes Inc. All rights reserved.</p>
        <div class="d-flex justify-content-center gap-4">
            <a href="#" class="text-white opacity-50"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white opacity-50"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-white opacity-50"><i class="bi bi-twitter-x"></i></a>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../assets/js/alert.js"></script>
<script>
/**
 * Scroll horizontal untuk setiap brand section
 * @param {string} rowId - ID elemen row yang akan di-scroll
 * @param {number} dir   - Arah: -1 (kiri) atau 1 (kanan)
 */
function scrollRow(rowId, dir) {
    const row = document.getElementById(rowId);
    if (!row) return;
    const cardWidth = row.querySelector('.scroll-card-wrapper')?.offsetWidth || 250;
    row.scrollBy({ left: dir * (cardWidth + 16) * 2, behavior: 'smooth' });
}

// Sembunyikan/tampilkan tombol scroll berdasarkan posisi scroll
document.querySelectorAll('.brand-scroll-row').forEach(function(row) {
    const wrapper = row.closest('.scroll-wrapper');
    if (!wrapper) return;
    const leftBtn  = wrapper.querySelector('.left-btn');
    const rightBtn = wrapper.querySelector('.right-btn');

    function updateBtns() {
        if (leftBtn)  leftBtn.style.opacity  = row.scrollLeft > 10 ? '1' : '0.3';
        if (rightBtn) rightBtn.style.opacity = (row.scrollLeft + row.clientWidth < row.scrollWidth - 10) ? '1' : '0.3';
    }

    row.addEventListener('scroll', updateBtns);
    updateBtns(); // Inisialisasi saat halaman load
});
</script>
</body>
</html>
