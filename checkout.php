<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Checkout</h1>
        
        <?php if (!empty($_SESSION['cart'])): ?>
            <p>Thank you for your order!</p>
            <p>Your order has been placed successfully.</p>
            <?php $_SESSION['cart'] = []; ?>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
        
        <a href="books.php" class="btn">Continue Shopping</a>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>