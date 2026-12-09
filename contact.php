<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>REGUS ROYAL | Contact Us</title>

<style>

*{
	margin:0;
	padding:0;
	box-sizing:border-box;
}

body{
	background:wheat;
	font-family:Arial;
	color:black;
}

/* HEADER */

#a{
	height:90px;
	line-height:90px;
	text-align:center;
	background:darkslategray;
	color:gold;
	font-family:Georgia;
	font-size:40px;
	letter-spacing:2px;
}

/* NAVIGATION */

nav{
	background:black;
	text-align:center;
	padding:5px;
}

nav a{
	text-decoration:none;
}

button{
	padding:8px 18px;
	margin:3px;
	background:gold;
	color:black;
	border:1px solid gold;
	border-radius:20px;
	cursor:pointer;
	font-weight:bold;
}

button:hover{
	background:white;
	color:darkslategray;
}

/* CONTENT */

#content{
	width:85%;
	margin:20px auto;
	background:white;
	padding:20px;
	border-radius:10px;
	box-shadow:0 3px 10px gray;
}

h2{
	text-align:center;
	color:darkgoldenrod;
	margin:15px 0 20px;
}

p{
	font-size:16px;
	line-height:1.5;
}

/* CONTACT INFORMATION */

.contact{
	display:flex;
	flex-wrap:wrap;
	gap:20px;
	justify-content:center;
	margin-bottom:25px;
}

.contactBox{
	width:30%;
	min-width:200px;
	padding:20px;
	text-align:center;
	background:beige;
	border:1px solid gray;
	border-radius:10px;
}

.contactBox:hover{
	background:lightyellow;
}

.icon{
	font-size:30px;
}

.contactBox h3{
	color:darkgoldenrod;
	margin:10px;
}

/* FORM */

form{
	width:70%;
	margin:auto;
}

table{
	width:100%;
	border-collapse:collapse;
}

td{
	padding:10px;
}

input,textarea{
	width:100%;
	padding:10px;
	border:1px solid gray;
	border-radius:5px;
	font-size:15px;
}

textarea{
	height:120px;
	resize:none;
}

.submit{
	text-align:center;
}

.submit button{
	padding:10px 25px;
	background:gold;
}

.message{
	text-align:center;
	background:lightgreen;
	color:darkgreen;
	padding:10px;
	margin-bottom:15px;
	border-radius:5px;
}

/* FOOTER */

footer{
	background:darkslategray;
	color:gold;
	text-align:center;
	padding:15px;
	margin-top:20px;
}

footer p{
	color:gold;
	text-align:center;
}

/* MOBILE */

@media(max-width:700px){

	#a{
		height:75px;
		line-height:75px;
		font-size:28px;
	}

	button{
		font-size:12px;
		padding:7px 12px;
	}

	#content{
		width:94%;
		padding:15px;
	}

	.contactBox{
		width:100%;
	}

	form{
		width:100%;
	}

}

</style>

</head>

<body>

<h1 id="a">REGUS ROYAL</h1>

<nav>

<a href="hotel2.html">
<button>Home</button>
</a>

<a href="booking5.php">
<button>Booking</button>
</a>

<a href="conference.php">
<button>Hall Booking</button>
</a>

<a href="contact.php">
<button>Contact Us</button>
</a>

</nav>

<div id="content">

<h2>Contact Us</h2>

<div class="contact">

<div class="contactBox">

<span class="icon">📍</span>

<h3>Address</h3>

<p>Regus Royal Hotel<br>
Makarba Ahmedabad, Gujarat<br>
India</p>

</div>

<div class="contactBox">

<span class="icon">📞</span>

<h3>Phone</h3>

<p>+91 98765 43210<br>
+91 91234 56789</p>

</div>

<div class="contactBox">

<span class="icon">📧</span>

<h3>Email</h3>

<p>info@regusroyal.com<br>
support@regusroyal.com</p>

</div>

</div>

<?php

if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$email=$_POST['email'];
	$phone=$_POST['phone'];
	$message=$_POST['message'];

	echo "<div class='message'>";
	echo "Thank you $name! Your message has been received.";
	echo "</div>";
}

?>

<form method="post">

<table>

<tr>

<td>Name</td>

<td>
<input type="text" name="name" required>
</td>

</tr>

<tr>

<td>Email</td>

<td>
<input type="email" name="email" required>
</td>

</tr>

<tr>

<td>Phone</td>

<td>
<input type="text" name="phone" required>
</td>

</tr>

<tr>

<td>Message</td>

<td>
<textarea name="message" required></textarea>
</td>

</tr>

<tr>

<td colspan="2" class="submit">

<button type="submit" name="submit">Send Message</button>

</td>

</tr>

</table>

</form>

</div>

<footer>

<p>✦ REGUS ROYAL HOTEL ✦</p>

<p>
&copy; <?php echo date("Y"); ?> REGUS ROYAL HOTEL |
We Look Forward to Welcoming You!
</p>

</footer>

</body>
</html>
<?php
$conn=mysqli_connect("localhost","root","","hotel");
if($conn)
{
 if(isset($_POST['submit']))
 {
  $name=$_POST['name'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $message=$_POST['message'];
  
  $ins="insert into contactus(name,email,phone,message) values('$name','$email',$phone,'$message')";
  $ans=mysqli_query($conn,$ins);
  if($ans)
  {
   echo "we will contact u soon";
  }
  else
  {
   echo "not inserted file";
  }
 }
}

?>
