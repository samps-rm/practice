<?php
require "connect.php";

$id = $_GET["id"];

$sql = "SELECT * FROM books WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$book = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $author = $_POST["author"];
    $category = $_POST["category"];

    $sql = "UPDATE books SET name = ?, author = ?, category = ? WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$name, $author, $category, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Edit Book</h2>

    <form action="edit.php?id=<?php echo $id; ?>" method="post">

        <label>Book Name:</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($book['name']); ?>" required>

        <br><br>

        <label>Author Name:</label>
        <input type="text" name="author"
        value="<?php echo htmlspecialchars($book['author']); ?>" required>

        <br><br>

        <label>Category:</label>
        <select name="category" required>

            <option value="Fiction"
            <?php if ($book['category'] == "Fiction") echo "selected"; ?>>
            Fiction</option>

            <option value="Science"
            <?php if ($book['category'] == "Science") echo "selected"; ?>>
            Science</option>

            <option value="History"
            <?php if ($book['category'] == "History") echo "selected"; ?>>
            History</option>

        </select>

        <br><br>

        <button type="submit">Update Book</button>

    </form>

</body>
</html>
