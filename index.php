<?php
// Database connection
include("config.php");

// Get total donations count
$countQuery = "SELECT COUNT(*) AS total_donations FROM donations";
$countResult = mysqli_query($conn, $countQuery);

if(!$countResult){
    die("Query Error: " . mysqli_error($conn));
}

$countRow = mysqli_fetch_assoc($countResult);
$totalDonations = $countRow['total_donations'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="donate.php">Donate</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="admin_login.php">Admin</a>
</div>

<div class="container">


    <!-- Hero Image -->
 

    <h2>Welcome to Donation Management System</h2>

    <p>
        Our Donation Management System provides a simple and transparent way
        for individuals to support social and humanitarian causes.
    </p>

    <h3>Why Donate?</h3>

    <p>
        Donations help provide food, education, healthcare, and basic necessities
        to those in need. Every contribution makes a meaningful impact.
    </p>
<h3>Our Mission</h3>
<p>
Our mission is to provide a simple, transparent, and reliable platform for collecting
and managing donations for social welfare activities. We aim to encourage individuals
to contribute towards meaningful causes and community development.
</p>

<h3>How This System Works</h3>
<p>
This Donation Management System allows users to submit donations through an online form.
All donation records are securely stored in a database and can be viewed by the administrator
for monitoring and reporting purposes.
</p>

<h3>Benefits of Using This Platform</h3>
<ul style="line-height:1.8;">
    <li>Easy and user-friendly donation process</li>
    <li>Secure storage of donation records</li>
    <li>Transparent tracking of total donations</li>
    <li>Efficient management through admin dashboard</li>
</ul>

<h3>Technology Used</h3>
<p>
This project is developed using modern web technologies such as:
</p>
<ul style="line-height:1.8;">
    <li>HTML & CSS for structure and design</li>
    <li>PHP for server-side processing</li>
    <li>MySQL for database management</li>
</ul>

<h3>Future Enhancements</h3>
<p>
In the future, this system can be enhanced by integrating online payment gateways,
user authentication, and detailed donation reports to further improve functionality.
</p>
   <img src="images/donation.jpg" style="width:100%; border-radius:10px; margin-bottom:20px;">
 <h3>Donation History</h3>
    <p>
        Total Donations Received:
        <strong><?php echo $totalDonations; ?></strong>
    </p>

    <h3>How to Donate?</h3>
    <p>
        Visit the Donate page, enter your details, choose an amount,
        and submit the form. The process is quick and secure.
    </p>

</div>

</body>
</html>