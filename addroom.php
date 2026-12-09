<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");

$edit=null;
if(isset($_GET["edit"]))
{
    $id=$_GET["edit"];
    $res=mysqli_query($conn,"select * from booking where bookingid=$id");
    $edit=mysqli_fetch_assoc($res);
}

if(isset($_POST["sub"]))
{
    $name=$_POST["name"];
    $people=$_POST["noofpeople"];
    $checkin=$_POST["chekin"];
    $checkout=$_POST["checkout"];
    $roomtype=$_POST["roomtype"];
    $meals=$_POST["meals"];
    $terrif=$_POST["terrif"];

    if($_POST["bookingid"]!="")
    {
        $id=$_POST["bookingid"];
        $q="update booking set name='$name', noofpeople='$people', chekin='$checkin', checkout='$checkout', roomtype='$roomtype', meals='$meals', terrif='$terrif' where bookingid=$id";
    }
    else
    {
        $q="insert into booking (name,noofpeople,chekin,checkout,roomtype,meals,terrif) values ('$name','$people','$checkin','$checkout','$roomtype','$meals','$terrif')";
    }

    if(mysqli_query($conn,$q))
    {
        header("location:roomadm.php");
        exit();
    }
}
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

<h2><?php echo $edit ? "Update Booking Details" : "Add Room Booking"; ?></h2>

<form method="post">

    <input type="hidden" name="bookingid"
    value="<?php echo $edit['bookingid'] ?? ''; ?>">

    <table>

        <tr>
            <td>Name</td>
            <td>
                <input type="text" name="name" required
                value="<?php echo $edit['name'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Number of People</td>
            <td>
                <input type="number" name="noofpeople" required
                value="<?php echo $edit['noofpeople'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Check-in Date</td>
            <td>
                <input type="date" name="chekin" required
                value="<?php echo $edit['chekin'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Check-out Date</td>
            <td>
                <input type="date" name="checkout" required
                value="<?php echo $edit['checkout'] ?? ''; ?>">
            </td>
        </tr>

        <tr>
            <td>Room Type</td>
            <td>
                <select name="roomtype">

                    <option value="delux"
                    <?php if(($edit['roomtype'] ?? '')=="delux") echo "selected"; ?>>
                    Delux
                    </option>

                    <option value="suit"
                    <?php if(($edit['roomtype'] ?? '')=="suit") echo "selected"; ?>>
                    Suit
                    </option>

                </select>
            </td>
        </tr>

        <tr>
            <td>Meals</td>
            <td>
                <select name="meals">

                    <option value="lunch"
                    <?php if(($edit['meals'] ?? '')=="lunch") echo "selected"; ?>>
                    Lunch
                    </option>

                    <option value="dinner"
                    <?php if(($edit['meals'] ?? '')=="dinner") echo "selected"; ?>>
                    Dinner
                    </option>

                    <option value="lunch and dinner"
                    <?php if(($edit['meals'] ?? '')=="lunch and dinner") echo "selected"; ?>>
                    Lunch and Dinner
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
    <p>Thank you for choosing our hotel!</p>
</footer>

</body>
</html>
