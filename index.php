<?php
require __DIR__ . '/connect.php';

$sql = "SELECT exam_players.player_name, exam_players.age, exam_cities.city_name
FROM exam_players
INNER JOIN exam_cities ON exam_players.city_id=exam_cities.city_id";

$stmt = $pdo->query($sql);
$exam_players = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
<title>Exam</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Players</h1>

<table>

  <tr>
    <th>Players Name</th>
    <th>Age</th>
    <th>City Name</th>
  </tr>

  <?php foreach ($exam_players as $exam_player) { ?>
 
 <tr>
 	
 	<td><?php echo htmlspecialchars($exam_player['player_name']); ?> </td>
 	<td><?php echo htmlspecialchars($exam_player['age']); ?></td>
 	<td><?php echo htmlspecialchars($exam_player['city_name']); ?></td>

 </tr>

  <?php } ?>

</table>

<a href="add.php">Add New Player</a>
</body>
</html>