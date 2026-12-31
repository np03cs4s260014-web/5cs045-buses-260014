<?php
require __DIR__ . '/connect.php';

$sql = "SELECT * FROM exam_cities";
$stmt = $pdo->query($sql);
$brands = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone_name = $_POST["bus_name"];
    $color = $_POST["seats"];
    $brand_id = $_POST["bus_id"];

    $sql = "INSERT INTO exam_buses (bus_name, seats, bus_id)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$bus_name, $seats, $bus_id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cities Buses</title>
</head>
<body>

<h1>Buses</h1>

<form action="" method="POST">

    Bus Name:
    <input type="text" name="bus_name" required>
    <br><br>

    Seats:
    <input type="number" name="seats" required>
    <br><br>

    City ID:
    <input type="number" name="city_id" required>

    <br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>