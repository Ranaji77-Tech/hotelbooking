<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");
?>
<html>
<head>

    <title>REGUS ROYAL | Room Booking</title>

    <style>

        body
        {
            font-family: Arial,sans-serif;
            background-color: #f5f5dc;
            margin: 0;
            padding: 0;
        }

        header
        {
            background-color: darkslategray;
            color: white;
            text-align: center;
            padding: 20px;
        }

        header h1
        {
            color: gold;
            margin: 0;
        }

        header p
        {
            margin-bottom: 0;
        }

        nav
        {
            background-color: #333;
            text-align: center;
            padding: 12px;
        }

        nav a
        {
            color: white;
            text-decoration: none;
            margin: 15px;
            padding: 8px;
        }

        nav a:hover
        {
            background-color: goldenrod;
            color: black;
        }

        h2
        {
            text-align: center;
            color: darkslategray;
        }

        form
        {
            text-align: center;
        }

        table
        {
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
        }

        td,th
        {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }

        th
        {
            background-color: darkslategray;
            color: white;
        }

        input,select
        {
            padding: 7px;
            margin: 4px;
        }

        input[type="submit"],input[type="reset"]
        {
            background-color: darkslategray;
            color: white;
            border: none;
            padding: 9px 15px;
            cursor: pointer;
        }

        input[type="submit"]:hover,input[type="reset"]:hover
        {
            background-color: goldenrod;
            color: black;
        }

        td a
        {
            color: darkslategray;
            font-weight: bold;
            text-decoration: none;
        }

        td a:hover
        {
            color: goldenrod;
        }

        footer
        {
            background-color: darkslategray;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }

    </style>

</head>

<body>

<header>
    <h1>REGUS ROYAL</h1>
    <p>Luxury Hotel | Comfort and Elegance</p>
</header>

<nav>
    <a href="roomadm.php">Room Booking</a>
    <a href="hallbooking.php">Hall Booking</a>
    <a href="contactus.php">Contact Us</a>
	<a href="logout.php">Logout</a>
</nav>

<h2>Booking Details</h2>

<table width="95%">

    <tr>
        <th>Sr No</th>
        <th>Name</th>
        <th>No of People</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Room Type</th>
        <th>Meals</th>
        <th>Tariff</th>
        <th>Actions</th>
    </tr>

    <?php

    $q="select * from booking";
    $res=mysqli_query($conn,$q);
    $srno=0;

    while($row=mysqli_fetch_assoc($res))
    {
        $srno++;

    ?>

    <tr>

        <td><?php echo $srno; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['noofpeople']; ?></td>
        <td><?php echo $row['chekin']; ?></td>
        <td><?php echo $row['checkout']; ?></td>
        <td><?php echo $row['roomtype']; ?></td>
        <td><?php echo $row['meals']; ?></td>
        <td><?php echo $row['terrif']; ?></td>

        <td>
            <a href="addroom.php?edit=<?php echo $row['bookingid']; ?>">Edit</a>
            |
            <a href="delete_room.php?id=<?php echo $row['bookingid']; ?>">Delete</a>
        </td>

    </tr>

    <?php
    }
    ?>

</table>

<div style="text-align:center; margin:20px;">
    <a href="addroom.php"><input type="submit" value="Add Room Booking"></a>
</div>

<footer>
    <p>&copy; 2026 REGUS ROYAL Luxury Hotel</p>
    <p>Thank you for choosing our hotel!</p>
</footer>

</body>
</html>
