<?php
include "db_config.php";

$trips = [
    [
        "trip_name" => "Northern Palestine Recreation",
        "destination" => "Haifa, Acre, Nazareth",
        "duration_days" => 4,
        "price" => 550,
        "start_date" => "2025-03-01",
        "end_date" => "2025-10-31",
        "available_seats" => 20,
        "description" => "A leisure trip including Haifa, Acre, and Nazareth with cultural and nature activities",
        "itinerary" => "Day 1: Nazareth, with a tour of the whole city, visiting the Church of the Annunciation|Day 2: Departure to Acre, the old city, Crusader fortress and its walls|Day 3: Visit Haifa, the Baha'i Gardens, Mount Carmel, and its beach|Day 4: Enjoy breakfast in the morning and check out free of charge.",
        "inclusions" => "3 nights accommodation in 4 star hotels|Breakfast and dinner included|Tour guide|Private bus transportation|Entrance tickets to all mentioned sites",
        "exclusions" => "Lunches|Personal shopping|Tips and personal expenses|Optional activities|travel insurance",
        "requirements" => "Valid ID or passport|Comfortable walking shoes|Fitness level suitable for walking tours",
        "image_url" => "images/northern_palestine.jpg"
    ],

    [
        "trip_name" => "Palestinian Heritage Tour",
        "destination" => "Hebron, Bethlehem, Nablus",
        "duration_days" => 4,
        "price" => 350,
        "start_date" => "2025-01-01",
        "end_date" => "2025-12-31",
        "available_seats" => 20,
        "description" => "A cultural heritage trip exploring Hebron, Bethlehem and Nablus",
        "itinerary" => "Day 1: Hebron, a visit to the Ibrahimi Mosque, the old market, and the traditional glass factory|Day 2: Head to Bethlehem, visit the Church of the Nativity, and the city of Battir|Day 3: A tour of Nablus, including a visit to the Old City, the Nablus soap factory, and the overlook area|Day 4: Closing ceremony with breakfast at the highest point in Nablus",
        "inclusions" => "3 nights' accommodation in local guesthouses|Breakfast and dinner|Local cultural guide|Intercity transportation.|Entrance to heritage sites",
        "exclusions" => "Lunches|Personal shopping|Cultural performances|Optional Activities",
        "requirements" => "Valid ID or passport|Comfortable clothing|Interest in history",
        "image_url" => "images/palestinian_heritage_tour.jpeg"
    ],

    [
        "trip_name" => "Eid Holiday Trip",
        "destination" => "Jaffa, Haifa, Acre, Tiberias",
        "duration_days" => 7,
        "price" => 800,
        "start_date" => "2025-04-02",
        "end_date" => "2025-05-10",
        "available_seats" => 30,
        "description" => "An enjoyable and informative trip to explore coastal and historical cities during Eid al-Fitr and Eid al-Adha.",
        "itinerary" => "Day 1: Departure to Jaffa, a tour of the beach and Jaffa port|Day 2: Haifa, a visit to the Baha'i Gardens and the Carmel area|Day 3: Acre, a historical tour of Old Acre and a speedboat trip|Day 4: Relaxation and shopping in local markets, with a Mediterranean dinner|Day 5: Tiberias, a peaceful boat tour on the Sea of ​​Galilee|Day 6: A cultural evening with Palestinian music and cuisine|Day 7: Breakfast and return to the starting point",
        "inclusions" => "6-night stay in a 4-star hotel|All meals (breakfast, lunch, and dinner)|Tour guide|Transportation between all cities|Cruise ticket in Acre|Travel insurance",
        "exclusions" => "Personal shopping|Optional evening entertainment|Gratuities and drinks",
        "requirements" => "Valid passport|Physical fitness, some walking is required|Comfortable clothing",
        "image_url" => "images/eid_holiday_trip.jpg"
    ],
    [
        "trip_name" => "Nature Relaxation Trip",
        "destination" => "Jericho, Dead Sea, Battir",
        "duration_days" => 3,
        "price" => 400,
        "start_date" => "2025-04-01",
        "end_date" => "2025-09-30",
        "available_seats" => 15,
        "description" => "A peaceful nature trip including Jericho, the Dead Sea and the village of Battir",
        "itinerary" => "Day 1: Jericho, ride the cable car to the Mount of Temptation and have lunch at a local farm|Day 2: The Dead Sea: relaxation, mud therapy, and swimming|Day 3: Battir village, going on an eco-tour and lunch at the railway line",
        "inclusions" => "Two nights' accommodation in a 3-star hotel|Breakfast and lunch|Tour guide|Air-conditioned transportation|Entrance to the Dead Sea and Jericho sites",
        "exclusions" => "Spa or massage sessions|Personal shopping|Travel insurance|Optional Activities",
        "requirements" => "Valid ID|Swimwear and sunscreen|Moderate fitness level",
        "image_url" => "images/nature_relaxation_trip.webp"
    ],
    [
        "trip_name" => "Educational Culture Journey",
        "destination" => "Nablus, Jenin, Tulkarm",
        "duration_days" => 2,
        "price" => 250,
        "start_date" => "2025-04-01",
        "end_date" => "2025-09-30",
        "available_seats" => 15,
        "description" => "An educational and cultural experience that focuses on student learning",
        "itinerary" => "Day 1: Nablus, a visit to An-Najah University Cultural Center and a tour of the Old City|Day 2: Jenin and Tulkarm, visiting museums, art workshops, and interacting with students",
        "inclusions" => "One night in student accommodation in Nablus|Breakfast and lunch|Tour guide|Visits to universities and museums|Bus transportation",
        "exclusions" => "Dinner|Personal shopping|Optional Activities",
        "requirements" => "Valid student ID or national ID card|Notebook for cultural activities|Interest in educational experiences",
        "image_url" => "images/educational_culture_journey.jpg"
    ],

    [
        "trip_name" => "School Trips",
        "destination" => "Jericho, Ramallah",
        "duration_days" => 1,
        "price" => 100,
        "start_date" => "2025-09-01",
        "end_date" => "2026-05-31",
        "available_seats" => 20,
        "description" => "A fun school trip exploring Jericho and Ramallah with educational supervision",
        "itinerary" => "Day 1:Morning to Jericho, visit Hisham's Palace and ride the cable car, Afterwards, Ramallah, at the Mukhmas Park",
        "inclusions" => "Transportation (round trip)|Entrance to Jericho sites|Game hour in Mukhmas|Educational supervisor",
        "exclusions" => "Personal allowance|Personal shopping|Additional toys or souvenirs",
        "requirements" => "Permission to enter from school |Hat and water bottle|Comfortable sportswear|Parental consent",
        "image_url" => "images/school_trips.jpg"
    ],
    [
        "trip_name" => "New Year's Holiday",
        "destination" => "Haifa, Jaffa, Acre, Jerusalem",
        "duration_days" => 8,
        "price" => 1400,
        "start_date" => "2025-12-15",
        "end_date" => "2026-01-15",
        "available_seats" => 2,
        "description" => "Celebrate the New Year throughout beautiful Palestine on a luxurious and festive trip",
        "itinerary" => "Day 1: Jerusalem, strolling through its markets and a night tour of the Old City|Day 2: Visit the Church of the Holy Sepulchre, the Al-Aqsa Mosque area, and the Western Wall|Day 3: Haifa, the Baha'i Gardens, the Carmel region and its port|Day 4: Jaffa, the old port and lunch on a ship in the middle of the sea|Day 5: Acre, visit the historical tunnels and the popular market|Day 6: A free day for shopping and a cultural evening|Day 7: Jerusalem, New Year's Eve celebration|Day 8: Departure after breakfast",
        "inclusions" => "7 nights' accommodation in 4-star hotels|Tour guide|New Year's Eve gala dinner|All entrance fees and local transportation|Travel and release insurance",
        "exclusions" => "Lunches|Personal shopping|Personal expenses|Optional Activities|Optional luxury services",
        "requirements" => "Valid passport|Warm clothing|Valid ID|Good physical condition for long journeys",
        "image_url" => "images/new_years_holiday.jpg"
    ],

    [
        "trip_name" => "Fast Leisure Trips",
        "destination" => "Ramallah, Hebron",
        "duration_days" => 2,
        "price" => 300,
        "start_date" => "2025-01-01",
        "end_date" => "2025-12-31",
        "available_seats" => 5,
        "description" => "Short weekend trips for relaxation and short holidays",
        "itinerary" => "Day 1: Ramallah, a tour of the city, a cultural center and at night at the Mukhmas amusement park|Day 2: Hebron, the Ibrahimi Mosque and the Old Market",
        "inclusions" => "One night's accommodation in a 3-star hotel|Breakfast and dinner|Driver and tour guide|Entrance tickets to all tourist sites",
        "exclusions" => "Lunches|Personal shopping|Optional Activities",
        "requirements" => "ID card or passport|Comfortable shoes|Lightweight travel bag",
        "image_url" => "images/fast_leisure_trips.jpg"
    ],

    [
        "trip_name" => "Heritage of Jerusalem",
        "destination" => "Jerusalem, Old City",
        "duration_days" => 5,
        "price" => 1200,
        "start_date" => "2025-02-01",
        "end_date" => "2025-12-31",
        "available_seats" => 35,
        "description" => "A cultural and historical trip in the city of Jerusalem, to visit holy and heritage sites",
        "itinerary" => "Day 1: Arrival in Jerusalem and tour of the Old City | Day 2: Mount of Olives, panoramic views, and visit to the Garden of Gethsemane | Day 3: Tour of the Al-Aqsa Mosque and the Dome of the Rock | Day 4: Visit to the Christian Quarter, the Church of the Holy Sepulchre, and the Via Dolorosa | Day 5: Free time for shopping and departure",
        "inclusions" => "4-night stay in 4-star hotels | Daily breakfast and dinner | Tour guide | Full transportation | Entrance fees to all sites | Travel insurance",
        "exclusions" => "Lunches | Personal Expenses | Optional Activities | Tips for Guides and Drivers",
        "requirements" => "Valid passport | Travel visa | Comfortable shoes | Good physical fitness level | Interest in cultural and religious heritage",
        "image_url" => "images/heritage_of_jerusalem.jpg"
    ],
    [
        "trip_name" => "Bethlehem and its surrounding areas tour",
        "destination" => "Bethlehem, Beit Sahour",
        "duration_days" => 2,
        "price" => 350,
        "start_date" => "2025-04-01",
        "end_date" => "2025-11-30",
        "available_seats" => 20,
        "description" => "An exploratory tour of Bethlehem and neighboring towns, with the most prominent religious and cultural landmarks",
        "itinerary" => "Day 1: Visit the Church of the Nativity and Manger Square, and explore the local markets | Day 2: Beit Sahour, visit the Shepherds' Field and local olive groves",
        "inclusions" => "Two nights in boutique hotels | Breakfast and dinner included | Tour guide | Intercity transfers | Entrance fees to all sites",
        "exclusions" => "Lunches | Personal Shopping | Gifts | Optional Activities",
        "requirements" => "Valid ID card or passport | Comfortable walking shoes | Interest in history and culture",
        "image_url" => "images/bethlehem_and_its_surrounding_areas_tour.jpg"
    ],
    [
        "trip_name" => "Ramallah and Birzeit",
        "destination" => "Ramallah, Birzeit",
        "duration_days" => 2,
        "price" => 250,
        "start_date" => "2025-03-01",
        "end_date" => "2025-12-15",
        "available_seats" => 10,
        "description" => "Visiting modern and historical sites in Ramallah and Birzeit University with its historical museum",
        "itinerary" => "Day 1: Tour of Ramallah, visit to the Yasser Arafat Museum and cultural centers | Day 2: Tour of Birzeit University and its museum, visit to the Old City, departure after sunset",
        "inclusions" => "One night in a 4-star hotel | Breakfast and dinner | Tour guide | All transportation | Entrance fees to museums and art galleries",
        "exclusions" => "Lunches | Personal Shopping | Optional Activities | Guide and Driver Tips",
        "requirements" => "Valid ID or passport | Comfortable walking shoes | Interest in modern culture and arts | Moderate fitness level",
        "image_url" => "images/ramallah_and_birzeit.jpg"
    ]

];

// Sql Statement 
$sql = "INSERT INTO trips (trip_name, destination, duration_days, price,start_date, end_date, available_seats,description, itinerary, inclusions, exclusions, requirements, image_url) 
VALUES (:trip_name, :destination, :duration_days, :price,:start_date, :end_date, :available_seats,:description, :itinerary, :inclusions, :exclusions, :requirements, :image_url)";

$stmt = $pdo->prepare($sql);

// Insert all trips
foreach ($trips as $trip) {

    try {
        $stmt->execute([
            ":trip_name" => $trip["trip_name"],
            ":destination" => $trip["destination"],
            ":duration_days" => $trip["duration_days"],
            ":price" => $trip["price"],
            ":start_date" => $trip['start_date'],
            ":end_date" => $trip['end_date'],
            ":available_seats" => $trip['available_seats'],
            ":description" => $trip["description"],
            ":itinerary" => $trip["itinerary"],
            ":inclusions" => $trip["inclusions"],
            ":exclusions" => $trip["exclusions"],
            ":requirements" => $trip["requirements"],
            ":image_url" => $trip["image_url"]
        ]);
    } catch (PDOException $e) {
        echo "Exception " . $trip["trip_name"] . ": " . $e->getMessage() . "<br>";
    }
}
