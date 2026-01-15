<!-- includes/header.php -->
<header>
    <nav>
        <a href="index.php" class="logo">BookStore</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="books.php">Books</a>
            <a href="cart.php">Cart</a>
            <?php if (isset($_SESSION['admin'])): ?>
                <a href="admin/dashboard.php">Admin</a>
                <a href="admin/logout.php" class="btn-outline">Logout</a>
            <?php else: ?>
                <a href="admin/login.php" class="btn-outline">Admin Login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>