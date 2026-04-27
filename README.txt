database name Travel_company
table name
CREATE TABLE trips (
    trip_id INT AUTO_INCREMENT PRIMARY KEY,
    trip_name VARCHAR(200) NOT NULL,
    destination VARCHAR(200) NOT NULL,
    duration_days INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    available_seats INT NOT NULL,
    description TEXT,
    itinerary TEXT,
    inclusions TEXT,
    exclusions TEXT,
    requirements TEXT,
    image_url VARCHAR(255)
);

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    num_travelers INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    card_number VARCHAR(20),
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    special_requests TEXT,
    FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);

special instructions for testing

- all these PHP pages are located within the `ass2` folder and contain the connection file and the header and footer files:

- index.php

- tour-packages.php

- trip-details.php

- search-trips.php

- booking.php

- process-booking.php

- Trip images are located in the images folder.

- tour-packages.php: Displays all trips stored in the database.

- trip-details.php: Displays complete trip details based on the user's trip name selection.

- search-trips.php: Uses filters for destination, date range, price range, and duration.

- booking.php?id=[trip_id]: Book a trip. Enter the correct customer and payment information.

- process-booking.php: Completes the booking details and verifies the entries.

- Prevents overbooking.

- Updates available seats after booking.

- Displays booking confirmation.


The End 

