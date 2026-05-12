<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    // Basic server-side validation to match client-side
    if (!preg_match("/^[a-zA-Z\s]+$/", $title)) {
        die("Invalid title format.");
    }
    // Allowing spaces for author too as practically names have spaces
    if (!preg_match("/^[a-zA-Z\s]+$/", $author)) {
        die("Invalid author format.");
    }
    if ($price <= 0) {
        die("Price must be greater than 0.");
    }

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO books (title, author, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $title, $author, $price);

    if ($stmt->execute()) {
        header("Location: view_books.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
