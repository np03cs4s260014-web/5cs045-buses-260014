<?php
require __DIR__ . '/connect.php';

$id = $_GET["id"] ?? $_POST["id"] ?? "";

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $bus_name = $_POST["bus_name"];
        $seats = $_POST["seats"];

        $sql = "UPDATE exam_buses
                SET bus_name = ?, seats = ?
                WHERE city_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$bus_name, $seats, $city_id]);

        header("Location: index.php");
        exit;
    }

    $sql = "SELECT bus_name, seats
            FROM exam_buses
            WHERE city_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $bus = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$bus) {
        exit("Bus is not found");
    }

} catch (PDOException $e) {
    exit($e->getMessage());
}
?>