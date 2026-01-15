<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$book_id = $_POST['book_id'];
if (!in_array($book_id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $book_id;
    $_SESSION['message'] = "Book added to cart!";
}

header("Location: cart.php");
exit();
?>