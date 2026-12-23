<?php 
require __DIR__ . "/connect.php";
if($_SERVER['REQUEST_METHOD'] == "POST"){
	$book = $_POST['title'];
	$page = $_POST['pages'];
	$sql = "INSERT INTO exam_books (title,pages) VALUES ( (?),(?))";
	$stmt = $pdo -> prepare($sql);
	$stmt -> execute([$book,$page]);
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Main Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>PHP</h1>
<form method="post" action="index.php">
	<h4>Book Title</h4>
	<input type = "text" name="title">
	<br>
	<h4> Pages </h4>
	<input	type = "number" name = "pages">
	<br>
	<br>
	<button>Submit</button>
</form>
	<?php
	$sql = "SELECT * FROM exam_books";
	$result = $pdo->query($sql);
   echo"<br>";
    foreach ($result as $row) {
      echo "<div class = 'card'>";
      echo"<div class = 'sub'>";
      echo "<span>Title:</span>";
      echo "<span>" . htmlspecialchars($row['title']). "</span>";
      echo "<br>";
      echo "<span>Pages:</spna>";
      echo "<span>" . htmlspecialchars($row['pages']) . "</span>";
      echo "</div>";
      echo "</div>";
      echo"<br>";
    }
	?>
</body>
</html>