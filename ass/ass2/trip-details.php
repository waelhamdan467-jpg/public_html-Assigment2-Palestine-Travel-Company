<?php
include "db_config.php";

if (!isset($_GET['id'])) {
    echo "<h2>Invalid Trip ID</h2>";
    exit;
}

$trip_id = intval($_GET['id']);

// Relative Data Use prepared statement
$sqlde = "SELECT * FROM trips WHERE trip_id = ?";
$stmt = $pdo->prepare($sqlde);
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "<h2>Trip not found</h2>";
    exit;
}

$titinerary   = explode("|", $trip['itinerary']);
$tinclusions  = explode("|", $trip['inclusions']);
$texclusions  = explode("|", $trip['exclusions']);
$trequirement = explode("|", $trip['requirements']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $trip['trip_name']; ?> - Trip Details</title>
</head>

<body>

    <?php include "Header.php"; ?>
    <hr>

    <main>
        <h1><?php echo $trip['trip_name']; ?></h1>

        <!-- Trip Information -->
        <section>
            <h2>Trip Information</h2>
            <p><strong>Destination:</strong> <?php echo $trip['destination']; ?></p>
            <p><strong>Duration:</strong> <?php echo $trip['duration_days']; ?> days</p>
            <p><strong>Price:</strong> $<?php echo $trip['price']; ?></p>
            <p><strong>Start Date:</strong> <?php echo $trip['start_date']; ?></p>
            <p><strong>End Date:</strong> <?php echo $trip['end_date']; ?></p>
            <p><strong>Available Seats:</strong> <?php echo $trip['available_seats']; ?></p>
        </section>

        <section>

            <article>
                <figure>
                    <img src="<?php echo $trip['image_url']; ?>" alt="Image <?php echo $trip['trip_name']; ?>" title="<?php echo $trip['trip_name']; ?>" width="500">
                    <figcaption><?php echo $trip['trip_name']; ?> Tour Image</figcaption>
                </figure>

                <!-- Description Trips -->
                <section>
                    <h2>Description</h2>
                    <p><?php echo $trip['description']; ?></p>
                </section>

            </article>

            <hr>

            <!-- Day-by-Day Itinerary -->
            <article>
                <details>
                    <summary><strong>Day-by-Day Itinerary</strong></summary>
                    <ul>
                        <?php foreach ($titinerary as $item): ?>
                            <li><?php echo trim($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </article>

            <!-- Included Services -->
            <article>
                <details>
                    <summary><strong>Included Services</strong></summary>
                    <ul>
                        <?php foreach ($tinclusions as $item): ?>
                            <li><?php echo trim($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </article>

            <!-- Not Included -->
            <article>
                <details>
                    <summary><strong>Not Included</strong></summary>
                    <ul>
                        <?php foreach ($texclusions as $item): ?>
                            <li><?php echo trim($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </article>


            <!-- Requirements -->
            <article>
                <details>
                    <summary><strong>Requirements</strong></summary>
                    <ul>
                        <?php foreach ($trequirement as $item): ?>
                            <li><?php echo trim($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </article>

            <hr>

            <!-- Booking Button -->
            <a href="booking.php?id=<?php echo $trip_id; ?>" target="_blank"> Book This Trip </a>

        </section>

    </main>

    <hr>
    <?php include "footer.php"; ?>



</body>

</html>