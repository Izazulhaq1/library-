<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    // Server-side validation
    if (!preg_match("/^[a-zA-Z\s]+$/", $title)) {
        die("Invalid title format.");
    }
    if (!preg_match("/^[a-zA-Z\s]+$/", $author)) {
        die("Invalid author format.");
    }
    if ($price <= 0) {
        die("Price must be greater than 0.");
    }

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi", $title, $author, $price, $id);

    if ($stmt->execute()) {
        header("Location: view_books.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
