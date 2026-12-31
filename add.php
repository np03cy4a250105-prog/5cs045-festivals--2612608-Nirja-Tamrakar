<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $festival_name = $_POST['festival_name'];
    $days = $_POST['days'];
    $city_id = $_POST['city_id'];

    $stmt = $pdo->prepare(
        "INSERT INTO exam_festivals (festival_name, days, city_id)
         VALUES (:festival_name, :days, :city_id)"
    );

    $stmt->bindParam(':festival_name', $festival_name);
    $stmt->bindParam(':days', $days);
    $stmt->bindParam(':city_id', $city_id);

    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>

<h1>Festivals</h1>

<form method="POST" action="add.php">

    <label>Festival name</label>
    <input type="text" name="festival_name" required>

   <label>Days</label>
    <input type="number" name="days" required>

    <label>City Id</label>
    <input type="number" name="city_id" required>

    <button type="submit">Submit</button>

</form>