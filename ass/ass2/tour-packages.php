<?php
include "db_config.php";

$sqls = "SELECT * FROM trips";
$stmt = $pdo->prepare($sqls);
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html>

<head>
    <title>Tour Packages </title>
</head>

<body>

    <?php include "Header.php"; ?>
    <hr>
    <main>
        <h1>Tour Packages</h1>
        <article>

            <table>
                <thead>
                    <tr>
                        <th>Trip Name</th>
                        <th>Destination</th>
                        <th>Duration</th>
                        <th>Price ($)</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Available Seats</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trips as $trip): ?>
                        <tr>
                            <td>
                                <a href="trip-details.php?id=<?php echo $trip['trip_id']; ?>">
                                    <?php echo $trip['trip_name'] ?>
                                </a>
                            </td>
                            <td><?php echo $trip['destination']; ?></td>
                            <td><?php echo $trip['duration_days'] ?></td>
                            <td><?php echo $trip['price'] ?></td>
                            <td><?php echo $trip['start_date'] ?></td>
                            <td><?php echo $trip['end_date'] ?></td>
                            <td><?php echo $trip['available_seats'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7">
                            <strong> <br> Note:</strong> All prices include
                            accommodation, transportation, and tours with
                            tour guides.
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <strong>Special Offer:</strong>Up to 10% discount on early bird bookings
                        </td>
                    </tr>

                </tfoot>
            </table>
        </article>

    </main>

    <?php include "footer.php"; ?>


</body>

</html>