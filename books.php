<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Books</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>All Books</h1>
        <!-- books.php - Update the books-grid section -->
<div class="books-grid">
    <?php
    $sql = "SELECT * FROM books";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='book-card'>";
            echo "<h3>" . $row['title'] . "</h3>";
            echo "<p style='color: var(--gray); margin: 10px 0;'>by " . $row['author'] . "</p>";
            echo "<div class='book-price'>Rs" . $row['price'] . "</div>";
            echo "<a href='book-detail.php?id=" . $row['id'] . "' class='btn' style='display: block; text-align: center;'>View Details</a>";
            echo "</div>";
        }
    } else {
        echo "<div class='message' style='grid-column: 1/-1; text-align: center;'>No books available. Check back soon!</div>";
    }
    ?>
</div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>