<?php
include "db_config.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Error: Invalid Trip ID";
    exit;
}

$trip_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "Trip not found";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // check name
    if (empty($_POST['customer_name'])) {
        echo "The name is required <br>";
    }

    // check email address
    if (empty($_POST['customer_email'])) {
        echo "The email is required <br>";
    } elseif (strpos($_POST['customer_email'], '@') === false) {
        echo "Invalid email format <br>";
    }

    // check  phone number 
    if (empty($_POST['customer_phone'])) {
        echo "The Phone number is required <br>";
    } elseif (!is_numeric($_POST['customer_phone'])) {
        echo "The Phone number must contain digits only <br>";
    }

    // check the number of travelers
    $num_travelers = (int) $_POST['num_travelers'];

    if ($num_travelers < 1) {
        echo "Number of Travelers must be a valid number and at least one";
    } elseif ($num_travelers > $trip['available_seats']) {
        echo "Not enough available seats <br> ";
    } else {
        $total_amount = $trip['price'] * $num_travelers;
    }

    // check Payment method
    if (!isset($_POST['payment_method'])) {
        echo "The Payment method is required <br>";
    } else {

        //check card number
        if (empty($_POST['card_number'])) {
            echo "The Card number is required <br>";
        } elseif (!is_numeric($_POST['card_number']) || strlen($_POST['card_number']) != 16) {
            echo "The Card number must be 16 digits only <br>";
        }

        //check card name 
        if (empty($_POST['cardholder_name'])) {
            echo "Cardholder name is required <br>";
        } elseif (!preg_match('/^[A-Za-z ]+$/', $_POST['cardholder_name'])) {
            echo "Cardholder name must contain letters only <br>";
        }

        // check Expiry Date
        if (empty($_POST['expiry_date'])) {
            echo "The Expiry date is required <br>";
        } elseif (!preg_match('/^(0[1-9]|1[0-2])\/\d{4}$/', $_POST['expiry_date'])) {
            echo "The Expiry date must be in MM/YYYY format <br>";
        }
    }

    if (isset($total_amount)) {
        echo "<br>The Total Amount is: $" . $total_amount;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Book Trip - <?php echo $trip['trip_name']; ?></title>
</head>

<body>
    <?php include "Header.php"; ?>
    <hr>

    <main>
        <article>
            <section>
                <h1>Booking for: <?php echo $trip['trip_name']; ?></h1>
                <p><strong>Destination:</strong> <?php echo $trip['destination']; ?></p>
                <p><strong>Dates:</strong><?php echo $trip['start_date']; ?> to <?php echo $trip['end_date']; ?></p>
                <p><strong>Duration:</strong><?php echo $trip['duration_days']; ?> days</p>
                <p><strong>Price per person:</strong>$<?php echo $trip['price']; ?></p>
                <p><strong>Available seats:</strong><?php echo $trip['available_seats']; ?></p>
            </section>

            <hr>

            <section>
                <form action="booking.php?id=<?php echo $trip['trip_id']; ?>" method="post">

                    <fieldset>
                        <legend>Customer Information</legend>

                        <!-- hidden field -->
                        <input type="hidden" name="trip_id" value="<?php echo $trip['trip_id']; ?>">
                        <input type="hidden" name="trip_name" value="<?php echo $trip['trip_name']; ?>">
                        <input type="hidden" name="trip_price" value="<?php echo $trip['price']; ?>">

                        <!-- Customer Information -->
                        <label for="customer_name">Full Name</label>
                        <input type="text" name="customer_name" id="customer_name" required>

                        <label for="customer_email">Email Address</label>
                        <input type="email" name="customer_email" id="customer_email" required>

                        <label for="customer_phone">Phone Number</label>
                        <input type="tel" name="customer_phone" id="customer_phone" required>
                    </fieldset>

                    <!-- Booking Details -->
                    <fieldset>
                        <legend>Booking Details</legend>

                        <label for="num_travelers">Number of Travelers</label>
                        <input type="number" name="num_travelers" id="num_travelers" min="1" required>

                        <label for="special_requests">Special Requests</label>
                        <textarea name="special_requests" id="special_requests" rows="4"></textarea>
                    </fieldset>

                    <!-- Payment Information -->
                    <fieldset>
                        <legend>Payment Information</legend>
                        <label>Payment Method</label>
                        <input type="radio" name="payment_method" value="Visa" id="visa" required>
                        <label for="visa" style="display:inline;">Visa Card</label>

                        <input type="radio" name="payment_method" value="MasterCard" id="master" required>
                        <label for="master" style="display:inline;">Master Card</label>

                        <label for="card_number">Card Number</label>
                        <input type="text" name="card_number" id="card_number" pattern="\d{16}" placeholder="16 digits">

                        <label for="cardholder_name">Cardholder Name</label>
                        <input type="text" name="cardholder_name" id="cardholder_name" pattern="[A-Za-z ]+">

                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" name="expiry_date" id="expiry_date" placeholder="MM/YYYY" pattern="(0[1-9]|1[0-2])\/\d{4}">

                        <br><br>
                        <input type="submit" value="Book Now">
                    </fieldset>

                </form>
            </section>

        </article>

    </main>
    <hr>

    <?php include "footer.php"; ?>
</body>

</html>