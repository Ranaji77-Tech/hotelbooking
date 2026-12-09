<?php
require_once("auth.php");
?>

<?php



$conn=mysqli_connect("localhost","root","","hotel");

if(isset($_POST["sub"]))
{
    $name=$_POST["name"];
    $email=$_POST["email"];
    $phone=$_POST["phone"];
    $message=$_POST["message"];

    if($_POST["contactid"]!="")
    {
        $id=$_POST["contactid"];

        $q="update contactus set
        name='$name',
        email='$email',
        phone='$phone',
        message='$message'
        where contactid=$id";
    }
    else
    {
        $q="insert into contactus
        (name,email,phone,message)
        values
        ('$name','$email','$phone','$message')";
    }

    mysqli_query($conn,$q);

    header("location:contactus.php");
    exit();
}

if(isset($_GET["delete"]))
{
    $id=$_GET["delete"];

    mysqli_query($conn,"delete from contactus where contactid=$id");

    header("location:contactus.php");
    exit();
}

$edit=null;

if(isset($_GET["edit"]))
{
    $id=$_GET["edit"];

    $res=mysqli_query($conn,"select * from contactus where contactid=$id");
    $edit=mysqli_fetch_assoc($res);
}
?>

<html>
<head>

    <title>REGUS ROYAL | Contact Us</title>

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

        input,textarea
        {
            padding: 7px;
            margin: 4px;
            font-family: Arial,sans-serif;
        }

        textarea
        {
            width: 200px;
            height: 60px;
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


<hr>

<h2>Contact Details</h2>

<table width="95%">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Message</th>
        <th>Action</th>
    </tr>

    <?php

    $res=mysqli_query($conn,"select * from contactus");

    while($row=mysqli_fetch_assoc($res))
    {
    ?>

    <tr>
        <td><?php echo $row['contactid']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['message']; ?></td>

        <td>
            <a href="contactus.php?edit=<?php echo $row['contactid']; ?>">Edit</a>
            |
            <a href="contactus.php?delete=<?php echo $row['contactid']; ?>"
            onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
        </td>
    </tr>

    <?php
    }
    ?>

</table>

<footer>
    <p>&copy; 2026 REGUS ROYAL Luxury Hotel</p>
    <p>Thank you for contacting us!</p>
</footer>

</body>
</html>
