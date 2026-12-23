<?php
require "connect.php";
if ($_SERVER["REQUEST_METHOD"]=="POST"){
	$name=$_POST["name"];
	$author=$_POST["author"];
	$category=$_POST["category"];

	$sql="INSERT INTO books(name, author, category) VALUES (?,?,?)";

	$stmt=$conn->prepare($sql);

	$stmt-> execute([$name, $author, $category]);

	header("location:index.php");
	exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h2>Add Book</h2>
	<form action="add.php" method="post">
		<label>Book Name:</label>
		<input type="text" name="name" placeholder="Enter the book name" required>

		<br><br>

		<label>Author Name:</label>
		<input type="text" name="author" placeholder="Enter the author's name"required>

		<br><br>

		<label>Category:</label>
		<select name="category" required>
			<option value="">Select Category</option>
			<option value="Fiction">Fiction</option>
			<option value="Science">Science</option>
			<option value="History">History</option>
		</select>

		<br><br>

		<button type="submit">Add Book</button>
	</form>
</body>
</html>