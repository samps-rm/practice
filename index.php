<?php
require "connect.php";

$sql = "SELECT * FROM books";

$stmt = $pdo->query($sql);

$books = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Book List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Book List</h2>

    <a href="add.php" class="add-btn">Add New Book</a>

    <br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Book Name</th>
            <th>Author</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php foreach ($books as $book) { ?>

        <tr>
            <td><?php echo htmlspecialchars($book["id"]); ?></td>
            <td><?php echo htmlspecialchars($book["name"]); ?></td>
            <td><?php echo htmlspecialchars($book["author"]); ?></td>
            <td><?php echo htmlspecialchars($book["category"]); ?></td>

            <td>
                <a href="edit.php?id=<?php echo $book['id']; ?>">Edit</a>

                <a href="delete.php?id=<?php echo $book['id']; ?>"
                onclick="return confirm('Are you sure you want to delete this book?');">
                Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
