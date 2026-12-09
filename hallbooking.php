<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");
?>
<html>
<head>

    <title>REGUS ROYAL | Hall Booking</title>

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
    <p>Luxury Hotel | Conference Hall Booking</p>
</header>

<nav>
    <a href="roomadm.php">Room Booking</a>
    <a href="hallbooking.php">Hall Booking</a>
    <a href="contactus.php">Contact Us</a>
	<a href="logout.php">Logout</a>
</nav>

<h2>All Hall Bookings</h2>

<table width="95%">

    <tr>
        <th>Sr No</th>
        <th>Conference Hall</th>
        <th>Guests</th>
        <th>Purpose</th>
        <th>Meals</th>
        <th>Tariff</th>
        <th>Event Date</th>
        <th>Event Days</th>
        <th>Actions</th>
    </tr>

    <?php

    $q="select * from hallbooking";
    $res=mysqli_query($conn,$q);
    $srno=0;

    while($row=mysqli_fetch_assoc($res))
    {
        $srno++;

    ?>

    <tr>

        <td><?php echo $srno; ?></td>
        <td><?php echo $row['selectconference']; ?></td>
        <td><?php echo $row['noofguest']; ?></td>
        <td><?php echo $row['purposeofmeet']; ?></td>
        <td><?php echo $row['meals']; ?></td>
        <td><?php echo $row['terrif']; ?></td>
        <td><?php echo $row['eventdate']; ?></td>
        <td><?php echo $row['eventdays']; ?></td>

        <td>
            <a href="addhall.php?edit=<?php echo $row['conferenceid']; ?>">Edit</a>
            |
            <a href="delete_hallbooking.php?id=<?php echo $row['conferenceid']; ?>">Delete</a>
        </td>

    </tr>

    <?php
    }
    ?>

</table>

<div style="text-align:center; margin:20px;">
    <a href="addhall.php"><input type="submit" value="Add Hall Booking"></a>
</div>

<footer>
    <p>&copy; 2026 REGUS ROYAL Luxury Hotel</p>
    <p>Perfect Venue for Your Special Events!</p>
</footer>

</body>
</html>
