<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");

$id=$_GET['id'];

$q="delete from booking where bookingid=$id";
$ans=mysqli_query($conn,$q);

if($ans)
{
    header("location:roomadm.php");
    exit();
}
?>