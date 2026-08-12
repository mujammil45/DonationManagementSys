<?php
include("config.php");

$query = "SELECT * FROM donations";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
font-family:Arial;
background:#f4f4f4;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#333;
color:white;
}

h2{
text-align:center;
}
</style>

</head>

<body>

<h2>Donation Records</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>City</th>
<th>State</th>
<th>Pincode</th>
<th>Amount</th>
<th>Message</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['state']; ?></td>
<td><?php echo $row['pincode']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>