<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Add book
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $sql = "INSERT INTO books (title, author, price, description) 
            VALUES ('$title', '$author', '$price', '$description')";
    $conn->query($sql);
}

// Delete book
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM books WHERE id = $id";
    $conn->query($sql);
    header("Location: manage-books.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manage Books</h1>
        
        <h2>Add New Book</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit" name="add" class="btn">Add Book</button>
        </form>
        
        <h2>Book List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT * FROM books";
            $result = $conn->query($sql);
            
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['title'] . "</td>";
                echo "<td>" . $row['author'] . "</td>";
                echo "<td>Rs" . $row['price'] . "</td>";
                echo "<td><a href='?delete=" . $row['id'] . "' class='btn'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
        
        <br>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>