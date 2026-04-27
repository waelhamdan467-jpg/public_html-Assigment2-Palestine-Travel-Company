<?php
include "db_config.php";

$destination   = $_GET['destination'];
$start_date    = $_GET['start_date'];
$end_date      = $_GET['end_date'];
$min_price     = $_GET['min_price'];
$max_price     = $_GET['max_price'];
$min_duration  = $_GET['min_duration'];

//true condition (To make it easier to add conditions)
$sql = "SELECT * FROM trips WHERE 1=1";
$params = [];

if (!empty($destination)) {
    $sql .= " AND destination LIKE :destination";
    $params[':destination'] = "%" . $destination . "%";
}

if (!empty($start_date) && !empty($end_date)) {
    $sql .= " AND start_date BETWEEN :start_date AND :end_date";
    $params[':start_date'] = $start_date;
    $params[':end_date']   = $end_date;
}

if (!empty($min_price)) {
    $sql .= " AND price >= :min_price";
    $params[':min_price'] = $min_price;
}

if (!empty($max_price)) {
    $sql .= " AND price <= :max_price";
    $params[':max_price'] = $max_price;
}

if (!empty($min_duration)) {
    $sql .= " AND duration_days >= :min_duration";
    $params[':min_duration'] = $min_duration;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Search Trips page</title>
</head>

<body>
    <?php include "Header.php"; ?>
    <hr>
    <main>
        <h1>Search Trips</h1>

        <fieldset>
            <legend>Search Trips</legend>
            <form method="get" action="search-trips.php">

                <section>
                    <p>
                        <label for="des">Destination:</label> <br>
                        <input type="text" name="destination" id="des"
                            value="<?php echo $destination; ?>">
                    </p>

                    <p>
                        <label for="startdate">Start Date:</label> <br>
                        <input type="date" name="start_date" id="startdate"
                            value="<?php echo $start_date; ?>">
                    </p>

                    <p>
                        <label for="enddate">End Date:</label> <br>
                        <input type="date" name="end_date" id="enddate"
                            value="<?php echo $end_date; ?>">
                    </p>

                    <p>
                        <label for="minpricee">Minimum Price:</label> <br>
                        <input type="number" name="min_price" id="minpricee"
                            value="<?php echo $min_price; ?>">
                    </p>

                    <p>
                        <label for="maxprice">Maximum Price:</label> <br>
                        <input type="number" name="max_price" id="maxprice"
                            value="<?php echo $max_price; ?>">
                    </p>

                    <p>
                        <label for="day">Minimum Duration (days):</label> <br>
                        <input type="number" name="min_duration" id="day"
                            value="<?php echo $min_duration; ?>">
                    </p>

                    <p>
                        <input type="submit" value="search">
                    </p>

                </section>


            </form>
        </fieldset>

        <hr>

        <!-- print the result -->
        <h2>The Result</h2>
        <fieldset>
            <legend>The Result</legend>
            <?php if (isset($_GET) && count($result) > 0): ?>

                <table>
                    <thead>
                        <tr>
                            <th>Trip Name</th>
                            <th>Destination</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Start Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($result as $trip): ?>
                            <tr>
                                <td>
                                    <a href="trip-details.php?id=<?php echo $trip['trip_id']; ?>"
                                        target="_blank">
                                        <?php echo $trip['trip_name']; ?>
                                    </a>
                                </td>
                                <td><?php echo $trip['destination']; ?></td>
                                <td><?php echo $trip['duration_days']; ?></td>
                                <td><?php echo $trip['price']; ?></td>
                                <td><?php echo $trip['start_date']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

            <?php elseif (isset($_GET) && count($result) === 0): ?>
                <p><strong>There are no trips matching the requested trips.</strong></p>

            <?php endif; ?>
        </fieldset>

    </main>

    <hr>
    <?php include "footer.php"; ?>


</body>

</html>