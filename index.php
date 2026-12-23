<?php 
require __DIR__ . '/config.php';


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Movie Rating</title>
	<link rel="stylesheet" href="style.css">
</head>
<h1 id="heading">Movie Rating</h1>
<body>
	<form>
		<label for="title">Title:</label>
		<input type="text" id="Title"><br>
		<label for="rating">Rating:</label>
		<select id="rating">
			<option value=1>1</option>
			<option value= 2>2</option>
			<option value=3>3</option>
			<option value=4>4</option>
			<option value=5>5</option>
		</select>
	</form>
</body>
</html>