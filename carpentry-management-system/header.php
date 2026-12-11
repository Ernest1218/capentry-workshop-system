<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARPENTRY WORKSHOP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="brand-logo">CARPENTRY WORKSHOP</div>
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="customers.php">Customers</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="staff.php">Staff</a></li>
            <li><a href="materials.php">Materials</a></li>
            <li><a href="invoices.php">Invoices</a></li>
            <li><a href="logout.php" class="btn-logout">Logout (<?php echo htmlspecialchars($_SESSION['username'] ?? 'admin'); ?>)</a></li>
        </ul>
    </nav>
</header>

<div class="container">
