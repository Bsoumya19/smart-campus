<?php
$page_title = $page_title ?? 'Smart Campus Lost & Found';
$flash = get_flash();

$unreadCount = 0;

if (is_logged_in()) {

    $uid = current_user_id();

    $countStmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM match_alerts
         WHERE user_id = ? AND is_read = 0"
    );

    $countStmt->bind_param('i', $uid);
    $countStmt->execute();

    $countResult = $countStmt->get_result();
    $countData = $countResult->fetch_assoc();

    $unreadCount = (int)$countData['total'];

    $countStmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($page_title) ?></title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header class="topbar">

    <a class="brand" href="index.php">
        SmartCampus <span>Lost & Found</span>
    </a>

    <nav>

        <a href="index.php">Home</a>

        <a href="items.php">Browse Items</a>

        <?php if (is_logged_in()): ?>

            <a href="dashboard.php">Dashboard</a>

            <a href="my_alerts.php">
                🔔 My Match Alerts

                <?php if ($unreadCount > 0): ?>

                    <span style="
                        background:#e53935;
                        color:white;
                        padding:3px 7px;
                        border-radius:50%;
                        font-size:12px;
                    ">
                        <?= $unreadCount ?>
                    </span>

                <?php endif; ?>

            </a>

            <?php if (is_admin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>

            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>

            <a class="nav-button" href="register.php">
                Register
            </a>

        <?php endif; ?>

    </nav>

</header>

<main class="container">

<?php if ($flash): ?>

    <div class="alert <?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
    </div>

<?php endif; ?>