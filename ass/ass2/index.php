<?php include "db_config.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home</title>
    </head>
    <body>

        <?php include "Header.php"; ?>
        <hr>
        <main>

            <section id="Welcome">
                <article>
                    <h1>Welcome to Palestine Travel Company</h1>
                    <p>
                        Palestine Travel Company is a Palestinian tourism
                        company specializing in
                        organizing tours within Palestine and abroad. <br> The
                        company offers a unique
                        travel experience that blends enjoyment, culture, and
                        history, with a
                        focus on showcasing the beauty and heritage of Palestine
                        to everyone.
                    </p>
                    <p>
                        The company offers a wide range of services, including
                        tour organization,
                        hotel and flight bookings, Hajj and Umrah pilgrimage
                        packages, as well as
                        educational and cultural trips.
                    </p>
                    <p>
                        Palestine Travel Company is distinguished by its
                        quality, customer
                        service, competitive prices, and a professional team
                        with extensive
                        experience in the tourism and travel industry. <br> The
                        company aims to make
                        every trip an unforgettable experience.
                    </p>
                </article>
            </section>

            <hr>

            <!-- i used length and width because we are not allowed to use CSS file formats -->
            <section id="destinations">
                <h1>Featured Destinations Section</h1>
                <p>
                    Palestine Travel Company offers a variety of destinations,
                    including the following:
                </p>
                <figure>
                    <img src="images/Jerusalem.jpg" alt="Jerusalem image"
                        title="Jerusalem image" width="370" height="250">
                    <figcaption>
                        The city of Jerusalem, the capital of Palestine
                    </figcaption>
                </figure>

                <figure>
                    <img src="images/Bethlehem.jpg" alt="Bethlehem image"
                        title="Bethlehem image" width="370" height="250">
                    <figcaption>
                        City of Bethlehem
                    </figcaption>
                </figure>

                <figure>
                    <img src="images/Hrbron.jpg" alt="Hebron image"
                        title="Hebron image" width="370" height="250">
                    <figcaption>
                        City of Hebron
                    </figcaption>
                </figure>

                <figure>
                    <img src="images/Gaza.jpg" alt="Gaza image"
                        title="Gaza image" width="370" height="250">
                    <figcaption>
                        City of Gaza
                    </figcaption>
                </figure>

            </section>

            <hr>

            <section id="news">
                <h2>Company news and announcements </h2>
                <article>
                    <h3>● Tourist trips</h3>
                    <p>Our new tours to Bethlehem include visits to the Church
                        of the Nativity, Manger Square, and cultural landmarks.
                        Book now and enjoy a special 10% discount during the
                        first week of launch.</p>
                    <p>Our tours to the historic city of Jerusalem include the
                        Dome of the Rock, Al-Aqsa Mosque, the Western Wall, the
                        Old City, and other historical landmarks. Book now and
                        enjoy a special 15% discount starting in December.</p>
                    <p>Our tours to the Palestinian interior, which include
                        visits to the cities of Acre, Haifa, Nazareth, and Jaffa
                        with three-day camping. Book now and enjoy a special 15%
                        discount at the beginning of December.</p>

                </article>

                <article>
                    <h3>● University Student Discount</h3>
                    <p>Palestine Travel Company is offering a 25% discount on
                        all tours for university students throughout November.
                        Please bring your university student ID when booking to
                        take advantage of this offer.</p>

                </article>

            </section>

            <hr>

            <aside>
                <h2>Company facts and information</h2>
                <ul>
                    <li>Established in 1995 .</li>
                    <li>Three branches in Palestine .</li>
                    <li>Offering all services to customers .</li>
                    <li>Available packages for all types of trips .</li>
                </ul>
            </aside>

        </main>

        <hr>

        <?php include "footer.php"; ?>

    </body>
</html>