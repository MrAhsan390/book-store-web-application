
<?php
$baseUrl = '/project/BOOK-STORE-GPT';
?>

<style>
    .admin-navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 5%;
        background: #18212f;
        color: white;
    }

    .admin-navbar a {
        color: white;
        text-decoration: none;
        padding: 9px 12px;
        border-radius: 5px;
    }

    .admin-navbar a:hover {
        background: #344256;
    }

    .admin-brand {
        font-size: 21px;
        font-weight: bold;
    }

    .admin-nav-links {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .admin-welcome {
        font-size: 13px;
        color: #d1d5db;
    }
</style>

<nav class="admin-navbar">
    <a class="admin-brand"
       href="<?= $baseUrl ?>/admin/dashboard.php">
        BookStore Admin
    </a>

    <div class="admin-nav-links">
        <a href="<?= $baseUrl ?>/admin/dashboard.php">Dashboard</a>
        <a href="<?= $baseUrl ?>/admin/bkEntry.php">Add Book</a>
        <a href="<?= $baseUrl ?>/admin/orders.php">Orders</a>
        <a href="<?= $baseUrl ?>/admin/customers.php">Customers</a>
        <a href="<?= $baseUrl ?>/index.php">View Store</a>
        <a href="<?= $baseUrl ?>/logout.php">Logout</a>
    </div>

    <span class="admin-welcome">
        Admin: <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
    </span>
</nav>
