<?php
require_once("auth.php");
$conn=mysqli_connect("localhost","root","","hotel");

$id=$_GET['id'];

$q="delete from hallbooking where conferenceid=$id";
$ans=mysqli_query($conn,$q);

if($ans)
{
    header("location:hallbooking.php");
    exit();
}
?>