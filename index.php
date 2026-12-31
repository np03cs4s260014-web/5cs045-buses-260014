<?php
require __DIR__.'/connect.php';

try {
    $sql = "SELECT exam_cities.city_id
            FROM exam_cities
            JOIN exam_buses
            ON exam_cities.city_id = exam_buses.city_id";

    $stmt = $pdo->query($sql);
    $CitiesBuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    exit($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cities Buses</title>
</head>
<body>

    <h1>Buses</h1>

    <table border="2">
        <tr>
            <th>Bus Name</th>
            <th>Seats</th>
            <th>City ID</th>
        </tr>

        <?php foreach ($CitiesBuses as $value) { ?>
        <tr>
            <td><?= htmlspecialchars($value["bus_name"]) ?></td>
            <td><?= htmlspecialchars($value["seats"]) ?></td>
            <td><?= htmlspecialchars($value["city_id"]) ?></td>

            <td>
                <a href="update.php?id=<?= htmlspecialchars($value['city.if']) ?>">
                    Update
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>

    <a href="add.php">Add</a>

</body>
</html>