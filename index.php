<?php
require 'connect.php';

$sql = isset($_GET['sql']) ? trim($_GET['sql']) : '';

$stmt = $pdo->prepare(
    "SELECT  exam_festivals.festival_name, exam_festivals.days, exam_cities.city_name
     FROM exam_festivals
     INNER JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id
     WHERE exam_festivals.festival_name LIKE ?"
);

$stmt->execute(['%' . $sql . '%']);
$festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Festivals</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Festivals</h1>
        <a href="add.php">Add New festival</a>
    </div>

    <div class="table-box">
        <table class="festival-table">

            <tr>
                <th>Festival Name </th>
                <th>Days</th>
                <th>City Name</th>
            </tr>

            <?php foreach ($festivals as $festival): ?>
            <tr>
                <td><?php echo htmlspecialchars($festival['festival_name']); ?></td>
                <td><?php echo htmlspecialchars($festival['days']); ?></td>
                <td><?php echo htmlspecialchars($festival['city_name']); ?></td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>