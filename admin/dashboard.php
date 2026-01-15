<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Welcome, Admin!</p>
        <a href="manage-books.php" class="btn">Manage Books</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>