<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $author = $_POST["author"];
    $isbn = $_POST["isbn"];
    $publication = $_POST["publication"];

    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, publication) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $author, $isbn, $publication);

    if ($stmt->execute()) {
        echo "<p class='success'>Book added successfully!</p>";
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            padding: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        form {
            background-color: #fff;
            border: 1px solid #d9d6d6ff;
            padding: 25px;
            max-width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #606060ff;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #d1ceceff;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input[type="submit"] {
            background-color: #0371e7ff;
            color: white;
            border: none;
            padding: 12px 18px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #025ab7ff;
        }
        p.success {
            color: #23d023ff;
            font-weight: bold;
            margin-top: 15px;
        }
        p.error {
            color: #be2c2cff;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <h2>Add Book to Library</h2>
    <form method="POST" action="">
        <label>Title:</label>
        <input type="text" name="title" required>
        <label>Author:</label>
        <input type="text" name="author" required>
        <label>ISBN:</label>
        <input type="text" name="isbn" required>
        <label>Publication:</label>
        <input type="text" name="publication" required>
        <input type="submit" value="Add Book">
    </form>
</body>
</html>