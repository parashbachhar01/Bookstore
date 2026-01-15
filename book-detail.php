<?php
session_start();
require_once 'config/database.php';

$id = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
   <!-- book-detail.php - Update the container section -->
<div class="container">
    <div class="book-detail">
        <?php
        $sql = "SELECT * FROM books WHERE id = $id";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $book = $result->fetch_assoc();
            echo "<h1>" . $book['title'] . "</h1>";
            echo "<div class='book-meta'>";
            echo "<span>By " . $book['author'] . "</span>";
            echo "<span>Price: Rs" . $book['price'] . "</span>";
            echo "</div>";
            echo "<div style='margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 8px;'>";
            echo "<h3 style='color: var(--primary); margin-bottom: 15px;'>Description</h3>";
            echo "<p style='font-size: 1.1rem; line-height: 1.8;'>" . $book['description'] . "</p>";
            echo "</div>";
            echo "<form action='add-to-cart.php' method='post' style='max-width: 300px;'>";
            echo "<input type='hidden' name='book_id' value='" . $book['id'] . "'>";
            echo "<button type='submit' class='btn' style='width: 100%;'>Add to Cart 🛒</button>";
            echo "</form>";
        } else {
            echo "<div class='error'>Book not found.</div>";
        }
        ?>
    </div>
</div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>