<?php

require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$user = currentUser();

$userId = $_SESSION['user_id'];

/* Get user's order count */
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM orders
    WHERE user_id = ?
");

$stmt->execute([$userId]);

$totalOrders = $stmt->fetchColumn();

/* Get recent orders */
$stmt = $pdo->prepare("
    SELECT id, total_amount, status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 3
");

$stmt->execute([$userId]);

$recentOrders = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Account | Amar Dokan</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

    <style>

        /* ACCOUNT PAGE */

        .account-page {
            min-height: 100vh;
            padding: 40px 0 70px;
            background: #f5f8f6;
        }

        .account-header {
            margin-bottom: 30px;
        }

        .account-header h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .account-header p {
            color: #647067;
        }

        .account-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 25px;
            align-items: start;
        }

        /* SIDEBAR */

        .account-sidebar {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: 1px solid #e8eee8;
        }

        .profile-box {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #edf0ed;
        }

        .profile-avatar {
            width: 85px;
            height: 85px;
            margin: 0 auto 15px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: linear-gradient(
                135deg,
                #16a34a,
                #86efac
            );

            color: white;
            font-size: 32px;
            font-weight: bold;

            box-shadow: 0 8px 20px rgba(22,163,74,0.2);
        }

        .profile-box h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .profile-box p {
            color: #647067;
            font-size: 13px;
            word-break: break-word;
        }

        .account-menu {
            margin-top: 20px;
        }

        .account-menu a {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 13px 15px;

            margin-bottom: 8px;

            border-radius: 10px;

            color: #47534a;

            font-weight: 600;
            font-size: 14px;

            transition: all 0.3s ease;
        }

        .account-menu a:hover,
        .account-menu a.active {
            background: #ecfdf3;
            color: #16a34a;
            transform: translateX(4px);
        }

        .account-menu a.logout {
            color: #dc2626;
        }

        .account-menu a.logout:hover {
            background: #fef2f2;
        }

        /* MAIN CONTENT */

        .account-main {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .welcome-card {
            background: linear-gradient(
                135deg,
                #16a34a,
                #15803d
            );

            color: white;

            padding: 30px;

            border-radius: 20px;

            position: relative;
            overflow: hidden;

            box-shadow: 0 10px 25px rgba(22,163,74,0.15);
        }

        .welcome-card::after {
            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            background: rgba(255,255,255,0.1);

            border-radius: 50%;

            right: -40px;
            top: -50px;
        }

        .welcome-card h2 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            color: #dcfce7;
        }

        .welcome-card a {
            display: inline-block;

            margin-top: 20px;

            background: white;
            color: #15803d;

            padding: 11px 20px;

            border-radius: 9px;

            font-weight: bold;

            transition: all 0.3s ease;
        }

        .welcome-card a:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* STAT CARDS */

        .account-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .account-stat-card {
            background: white;

            padding: 25px;

            border-radius: 16px;

            border: 1px solid #e8eee8;

            box-shadow: 0 5px 20px rgba(0,0,0,0.03);

            transition: all 0.3s ease;
        }

        .account-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.07);
        }

        .stat-icon {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: #ecfdf3;

            font-size: 22px;

            margin-bottom: 15px;
        }

        .account-stat-card h3 {
            font-size: 13px;
            color: #647067;
            margin-bottom: 5px;
        }

        .account-stat-card p {
            font-size: 26px;
            font-weight: 800;
            color: #17211b;
        }

        /* PROFILE DETAILS */

        .account-section {
            background: white;

            padding: 25px;

            border-radius: 18px;

            border: 1px solid #e8eee8;

            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        }

        .account-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 20px;
        }

        .account-section-header h2 {
            font-size: 20px;
        }

        .profile-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-item {
            background: #f8faf8;

            padding: 15px;

            border-radius: 10px;

            border: 1px solid #edf0ed;
        }

        .detail-item span {
            display: block;

            color: #647067;

            font-size: 12px;

            margin-bottom: 5px;
        }

        .detail-item strong {
            font-size: 14px;
            word-break: break-word;
        }

        /* ORDERS */

        .recent-orders {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .recent-order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;

            padding: 15px;

            background: #f8faf8;

            border: 1px solid #edf0ed;

            border-radius: 12px;

            transition: all 0.3s ease;
        }

        .recent-order-item:hover {
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .order-info h3 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .order-info p {
            color: #647067;
            font-size: 12px;
        }

        .order-price {
            font-weight: 800;
            color: #16a34a;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 11px;
            font-weight: bold;

            background: #fef3c7;
            color: #92400e;
        }

        .view-orders-link {
            display: inline-block;

            color: #16a34a;

            font-weight: bold;

            margin-top: 18px;
        }

        .empty-orders {
            padding: 25px;

            text-align: center;

            background: #f8faf8;

            border-radius: 12px;

            color: #647067;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            .account-layout {
                grid-template-columns: 1fr;
            }

            .account-sidebar {
                padding: 20px;
            }

            .account-menu {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 5px;
            }

        }

        @media (max-width: 550px) {

            .account-page {
                padding: 25px 0 45px;
            }

            .account-header h1 {
                font-size: 26px;
            }

            .welcome-card {
                padding: 25px;
            }

            .welcome-card h2 {
                font-size: 22px;
            }

            .account-stats {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .account-stat-card {
                padding: 17px;
            }

            .account-stat-card p {
                font-size: 22px;
            }

            .profile-details {
                grid-template-columns: 1fr;
            }

            .account-section {
                padding: 18px;
            }

            .recent-order-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .account-menu {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            Amar<span>Dokan</span>
        </a>

        <nav class="nav-links">

            <a href="index.php">Home</a>

            <a href="products.php">Products</a>

            <a href="cart.php">🛒 Cart</a>

            <a href="my-account.php">My Account</a>

        </nav>

    </div>

</header>


<!-- ACCOUNT DASHBOARD -->

<main class="account-page">

    <div class="container">

        <div class="account-header">

            <h1>My Account</h1>

            <p>Manage your account and track your shopping activity.</p>

        </div>


        <div class="account-layout">


            <!-- SIDEBAR -->

            <aside class="account-sidebar">

                <div class="profile-box">

                    <div class="profile-avatar">

                        <?= strtoupper(substr($user['name'], 0, 1)) ?>

                    </div>

                    <h2><?= htmlspecialchars($user['name']) ?></h2>

                    <p><?= htmlspecialchars($user['email']) ?></p>

                </div>


                <nav class="account-menu">

                    <a href="my-account.php" class="active">
                        👤 My Profile
                    </a>

                    <a href="my-orders.php">
                        📦 My Orders
                    </a>

                    <a href="products.php">
                        🛍️ Continue Shopping
                    </a>

                    <a href="cart.php">
                        🛒 Shopping Cart
                    </a>

                    <a href="logout.php" class="logout">
                        🚪 Logout
                    </a>

                </nav>

            </aside>


            <!-- MAIN -->

            <section class="account-main">


                <!-- WELCOME -->

                <div class="welcome-card">

                    <h2>
                        Welcome back,
                        <?= htmlspecialchars($user['name']) ?>! 👋
                    </h2>

                    <p>
                        Thank you for shopping with Amar Dokan.
                    </p>

                    <a href="products.php">
                        Start Shopping →
                    </a>

                </div>


                <!-- STATS -->

                <div class="account-stats">

                    <div class="account-stat-card">

                        <div class="stat-icon">
                            📦
                        </div>

                        <h3>Total Orders</h3>

                        <p><?= (int)$totalOrders ?></p>

                    </div>


                    <div class="account-stat-card">

                        <div class="stat-icon">
                            👤
                        </div>

                        <h3>Account Type</h3>

                        <p style="font-size: 18px;">
                            <?= htmlspecialchars(ucfirst($user['role'])) ?>
                        </p>

                    </div>

                </div>


                <!-- PROFILE INFORMATION -->

                <div class="account-section">

                    <div class="account-section-header">

                        <h2>Personal Information</h2>

                    </div>

                    <div class="profile-details">

                        <div class="detail-item">

                            <span>Full Name</span>

                            <strong>
                                <?= htmlspecialchars($user['name']) ?>
                            </strong>

                        </div>


                        <div class="detail-item">

                            <span>Email Address</span>

                            <strong>
                                <?= htmlspecialchars($user['email']) ?>
                            </strong>

                        </div>


                        <div class="detail-item">

                            <span>Account Type</span>

                            <strong>
                                <?= htmlspecialchars(ucfirst($user['role'])) ?>
                            </strong>

                        </div>


                        <div class="detail-item">

                            <span>Account Status</span>

                            <strong style="color: #16a34a;">
                                ● Active
                            </strong>

                        </div>

                    </div>

                </div>


                <!-- RECENT ORDERS -->

                <div class="account-section">

                    <div class="account-section-header">

                        <h2>Recent Orders</h2>

                    </div>


                    <?php if (empty($recentOrders)): ?>

                        <div class="empty-orders">

                            <h3>No orders yet 📦</h3>

                            <p>Your orders will appear here after shopping.</p>

                            <a href="products.php"
                               class="view-orders-link">
                                Explore Products →
                            </a>

                        </div>

                    <?php else: ?>

                        <div class="recent-orders">

                            <?php foreach ($recentOrders as $order): ?>

                                <div class="recent-order-item">

                                    <div class="order-info">

                                        <h3>
                                            Order #<?= (int)$order['id'] ?>
                                        </h3>

                                        <p>
                                            <?= htmlspecialchars($order['created_at']) ?>
                                        </p>

                                        <span class="status-badge">
                                            <?= htmlspecialchars(ucfirst($order['status'])) ?>
                                        </span>

                                    </div>


                                    <div class="order-price">
                                        <a href="my-order-details.php?id=<?= (int)$order['id'] ?>"
                                            style="color:#16a34a;font-weight:bold;font-size:13px;">
                                                Details →
                                            </a>

                                        ৳<?= number_format(
                                            (float)$order['total_amount'],
                                            2
                                        ) ?>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>


                        <a href="my-orders.php"
                           class="view-orders-link">
                            View All Orders →
                        </a>

                    <?php endif; ?>

                </div>


            </section>

        </div>

    </div>

</main>

</body>

</html>