<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Shopping Cart</h1>
        
        <?php
        if (isset($_SESSION['message'])) {
            echo "<p class='message'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        
        if (!empty($_SESSION['cart'])) {
            echo "<ul>";
            $total = 0;
            
            foreach ($_SESSION['cart'] as $book_id) {
                $sql = "SELECT * FROM books WHERE id = $book_id";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    $book = $result->fetch_assoc();
                    echo "<li>" . $book['title'] . " - Rs" . $book['price'] . "</li>";
                    $total += $book['price'];
                }
            }
            
            echo "</ul>";
            echo "<p><strong>Total: Rs" . $total . "</strong></p>";
            echo "<a href='checkout.php' class='btn'>Checkout</a>";
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>