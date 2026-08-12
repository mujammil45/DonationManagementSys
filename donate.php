<?php
include("config.php");

if(isset($_POST['donate'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$state = $_POST['state'];
$pincode = $_POST['pincode'];
$amount = $_POST['amount'];
$message = $_POST['message'];

$query = "INSERT INTO donations(name,email,phone,address,city,state,pincode,amount,message)
VALUES('$name','$email','$phone','$address','$city','$state','$pincode','$amount','$message')";

mysqli_query($conn,$query);

header("Location: thankyou.php");
exit();
echo "<script>alert('Thank you for your donation!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Donate</title>
<link rel="stylesheet" href="style.css">
</head>

<body style="background-image:url('images/donate_bg.jpg')">

<div class="navbar">
<a href="index.php">Home</a>
<a href="donate.php">Donate</a>
<a href="contact.php">Contact</a>
<a href="adminlogin.php">Admin</a>
</div>

<div class="container">

<h2>Make a Donation</h2>

<form method="post">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Address</label>
<textarea name="address" required></textarea>

<label>City</label>
<input type="text" name="city" required>

<label>State</label>
<input type="text" name="state" required>

<label>Pin Code</label>
<input type="text" name="pincode" required>

<label>Donation Amount</label>
<input type="number" name="amount" required>

<label>Message (Optional)</label>
<textarea name="message"></textarea>

<br><br>

<button type="submit" name="donate">Donate Now</button>

</form>

</div>

</body>
</html>