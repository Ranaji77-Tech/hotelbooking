<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");
$edit=null;
if(isset($_GET["edit"])) {
    $id=$_GET["edit"];
    $res=mysqli_query($conn,"select * from hallbooking where conferenceid=$id");
    $edit=mysqli_fetch_assoc($res);
}
if(isset($_POST["sub"])) {
    $selectconference=$_POST["selectconference"];
    $noofguest=$_POST["noofguest"];
    $purposeofmeet=$_POST["purposeofmeet"];
    $meals=$_POST["meals"];
    $terrif=$_POST["terrif"];
    $eventdate=$_POST["eventdate"];
    $eventdays=$_POST["eventdays"];
    if($_POST["conferenceid"]!="") {
        $id=$_POST["conferenceid"];
        $q="update hallbooking set selectconference='$selectconference', noofguest='$noofguest', purposeofmeet='$purposeofmeet', meals='$meals', terrif='$terrif', eventdate='$eventdate', eventdays='$eventdays' where conferenceid=$id";
    } else {
        $q="insert into hallbooking (selectconference,noofguest,purposeofmeet,meals,terrif,eventdate,eventdays) values ('$selectconference','$noofguest','$purposeofmeet','$meals','$terrif','$eventdate','$eventdays')";
    }
    if(mysqli_query($conn,$q)) {
        header("location:hallbooking.php");
        exit();
    }
}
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

<h2><?php echo $edit ? "Update Hall Booking" : "Add Hall Booking"; ?></h2>

<form method="post">

    <input type="hidden" name="conferenceid"
    value="<?php echo $edit['conferenceid'] ?? ''; ?>">

    <table>

        <tr>
            <td>Select Conference Hall</td>
            <td>
                <select name="selectconference">

                    <option value="svarna"
                    <?php if(($edit['selectconference'] ?? '')=="svarna") echo "selected"; ?>>
                    Svarna
                    </option>

                    <option value="raj"
                    <?php if(($edit['selectconference'] ?? '')=="raj") echo "selected"; ?>>
                    Raj
                    </option>

                </select>
            </td>
        </tr>

        <tr>
            <td>Number of Guests</td>
            <td>
                <input type="number" name="noofguest" required
                value="<?php echo $edit['noofguest'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Purpose of Meeting</td>
            <td>
                <input type="text" name="purposeofmeet" required
                value="<?php echo $edit['purposeofmeet'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Meals</td>
            <td>
                <select name="meals">

                    <option value="starter and lunch"
                    <?php if(($edit['meals'] ?? '')=="starter and lunch") echo "selected"; ?>>
                    Starter and Lunch
                    </option>

                    <option value="starter or dinner"
                    <?php if(($edit['meals'] ?? '')=="starter or dinner") echo "selected"; ?>>
                    Starter or Dinner
                    </option>

                    <option value="only lunch"
                    <?php if(($edit['meals'] ?? '')=="only lunch") echo "selected"; ?>>
                    Only Lunch
                    </option>

                    <option value="only dinner"
                    <?php if(($edit['meals'] ?? '')=="only dinner") echo "selected"; ?>>
                    Only Dinner
                    </option>

                </select>
            </td>
        </tr>

        <tr>
            <td>Tariff</td>
            <td>
                <input type="number" name="terrif" required
                value="<?php echo $edit['terrif'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Event Date</td>
            <td>
                <input type="date" name="eventdate" required
                value="<?php echo $edit['eventdate'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Event Days</td>
            <td>
                <input type="number" name="eventdays" required
                value="<?php echo $edit['eventdays'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <input type="submit" name="sub"
                value="<?php echo $edit ? 'Update Booking' : 'Insert Booking'; ?>">

                <input type="reset" value="Clear">
            </td>
        </tr>

    </table>

</form>

<footer>
    <p>&copy; 2026 REGUS ROYAL Luxury Hotel</p>
    <p>Perfect Venue for Your Special Events!</p>
</footer>

</body>
</html>
