<?php
include "db_config.php";

//  Receive form data
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "Invalid request";
    exit;
}

if (isset($_POST['trip_id'])) {
    $trip_id = (int)$_POST['trip_id'];
} else {
    $trip_id = 0;
}

if (isset($_POST['trip_name'])) {
    $trip_name = $_POST['trip_name'];
} else {
    $trip_name = '';
}

if (isset($_POST['trip_price'])) {
    $trip_price = (float)$_POST['trip_price'];
} else {
    $trip_price = 0;
}

if (isset($_POST['customer_name'])) {
    $customer_name = trim($_POST['customer_name']);
} else {
    $customer_name = '';
}

if (isset($_POST['customer_email'])) {
    $customer_email = trim($_POST['customer_email']);
} else {
    $customer_email = '';
}

if (isset($_POST['customer_phone'])) {
    $customer_phone = trim($_POST['customer_phone']);
} else {
    $customer_phone = '';
}

if (isset($_POST['num_travelers'])) {
    $num_travelers = (int)$_POST['num_travelers'];
} else {
    $num_travelers = 0;
}

if (isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];
} else {
    $payment_method = '';
}

if (isset($_POST['special_requests'])) {
    $special_req = $_POST['special_requests'];
} else {
    $special_req = '';
}

//array to check validate inputs
$error = [];

if ($trip_id <= 0) {
    $error[] = "Invalid trip ID";
}

if (empty($customer_name)) {
    $error[] = "The Customer name is required";
}

if (empty($customer_email) || !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    $error[] = "Valid email address is required";
}

if (empty($customer_phone) || !is_numeric($customer_phone)) {
    $error[] = "Valid phone number is required";
}

if ($num_travelers < 1) {
    $error[] = "The Number of travelers must be at least one";
}

if (empty($payment_method)) {
    $error[] = "The Payment method is required";
}

//Check available seats
$stmt = $pdo->prepare("SELECT destination, available_seats FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    $error[] = "The Trip not found";
} elseif ($num_travelers > $trip['available_seats']) {
    $error[] = "Not enough available seats";
}

//Stop if errors exist
if (!empty($error)) {
    echo "<h2>Booking Error</h2>";
    foreach ($error as $err) {
        echo "- " . $err . "<br>";
    }
    exit;
}

// Calculate total amount
$total_amount = $trip_price * $num_travelers;

//Insert booking
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO bookings 
        (trip_id, customer_name, customer_email, customer_phone, num_travelers, total_amount, payment_method, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $trip_id,
        $customer_name,
        $customer_email,
        $customer_phone,
        $num_travelers,
        $total_amount,
        $payment_method,
        $special_req
    ]);

    $booking_id = $pdo->lastInsertId();

    //Update available seats
    $stmt = $pdo->prepare(" UPDATE trips SET available_seats = available_seats - ? WHERE trip_id = ?");
    $stmt->execute([$num_travelers, $trip_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Database error occurred";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Booking Confirmation</title>
</head>

<body>

    <?php include "Header.php" ?>
    <hr>
    <main>
        <article>
            <h1>Booking Confirmed </h1>

            <section>
                <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
                <p><strong>Customer Name:</strong> <?php echo $customer_name; ?></p>
                <p><strong>Trip:</strong> <?php echo $trip_name; ?></p>
                <p><strong>Destination:</strong> <?php echo $trip['destination']; ?></p>
                <p><strong>Number of Travelers:</strong> <?php echo $num_travelers; ?></p>
                <p><strong>Total Amount Paid:</strong> $<?php echo $total_amount; ?></p>
            </section>

        </article>

    </main>

    <hr>
    <?php include "footer.php" ?>


</body>

</html>