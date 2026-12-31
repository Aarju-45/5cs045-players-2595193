<?php
require __DIR__ . '/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $player_name = trim($_POST["player_name"]);
  $age = trim($_POST["age"]);
  $city_id = trim($_POST["city_id"]);

$sql = "INSERT INTO exam_players (player_name, age, city_id) VALUES (:player_name, :age, :city_id)";
$stmt = $pdo->prepare($sql);

$stmt->bindValue(':player_name', $player_name);
$stmt->bindValue(':age', $age);
$stmt->bindValue(':city_id', $city_id);
$stmt->execute();


Header("Location:index.php");
exit;

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Exam</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add New Players</h1>

<div class="form">
	
<form method="POST" action="">

  <label>PlayerName:</label>
  <input type="text" id="player_name" name="player_name" required>
  <br><br>

  <label>Age:</label>
  <input type="number" id="age" name="age" required>
  <br><br>

  <label>CityID:</label>
  <input type="number" id="city_id" name="city_id" required>
  <br><br>

 <button type="Submit">Submit</button>

</form>


</div>
<a href="index.php">Observe Table</a>

</body>
</html>