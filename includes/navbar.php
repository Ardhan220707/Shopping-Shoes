<?php
$db = new DB();
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="index.php">
            ShoppingShoes
        </a>
        
        <!-- Desktop Navigation Menu (hidden on mobile via CSS) -->
        <div class="collapse navbar-collapse d-none d-lg-block" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">Shop</a>
                </li>
                
                <?php if($db->isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page == 'orders.php' ? 'active' : '' ?>" href="orders.php">Orders</a>
                    </li>
                    
                    <?php if($db->hasRole('admin')): ?>
                        <li class="nav-item">
                            <a class="nav-link text-primary" href="../admin/index.php">Admin Panel</a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="javascript:void(0)" onclick="confirmLogout('../auth/logout.php')">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center ms-lg-4">
                <a href="cart.php" class="nav-link position-relative text-dark p-2 me-3">
                    <i class="bi bi-cart3 fs-4"></i>
                    <?php if($cart_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        <?= $cart_count ?>
                    </span>
                    <?php endif; ?>
                </a>
                <?php if(!$db->isLoggedIn()): ?>
                    <a class="btn btn-login-minimal" href="../auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Bottom Navigation -->
<div class="mobile-bottom-nav d-lg-none">
    <div class="mobile-nav-container">
        <a href="index.php" class="mobile-nav-item <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-shop"></i>
            <span>Shop</span>
        </a>
        <a href="cart.php" class="mobile-nav-item <?= $current_page == 'cart.php' ? 'active' : '' ?> position-relative">
            <i class="bi bi-bag-heart"></i>
            <span>Cart</span>
            <?php if($cart_count > 0): ?>
            <span class="position-absolute top-0 start-50 translate-middle-x badge rounded-pill bg-danger" style="font-size: 0.55rem; margin-top: 5px; margin-left: 12px;">
                <?= $cart_count ?>
            </span>
            <?php endif; ?>
        </a>
        <?php if($db->isLoggedIn()): ?>
            <a href="orders.php" class="mobile-nav-item <?= $current_page == 'orders.php' ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>
            <a href="javascript:void(0)" onclick="confirmLogout('../auth/logout.php')" class="mobile-nav-item">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        <?php else: ?>
            <a href="../auth/login.php" class="mobile-nav-item">
                <i class="bi bi-person"></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </div>
</div>
