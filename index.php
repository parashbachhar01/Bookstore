<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bookstore Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
   <!-- index.php - Update the container section -->
<div class="container">
    <div class="hero">
        <h1>Discover Your Next Favorite Book</h1>
        <p>Explore our curated collection of books across all genres. From bestsellers to hidden gems, find your perfect read.</p>
        <a href="books.php" class="btn">Browse Collection →</a>
    </div>
    
    <div class="featured-books">
        <h2 style="text-align: center; margin-bottom: 40px; color: var(--dark);">Featured Books</h2>
        <!-- You can add featured books here -->
    </div>
</div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>