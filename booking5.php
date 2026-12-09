<?php

$total = 0;
$message = "";
$confirmed = false;

$conn = mysqli_connect("localhost","root","","hotel");

if(!$conn)
{
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST["book"]))
{
    $name = $_POST["name"];
    $people = (int)$_POST["people"];
    $roomtype = $_POST["roomtype"];
    $meals = $_POST["meals"];
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];

    $date1 = new DateTime($checkin);
    $date2 = new DateTime($checkout);

    $days = $date1->diff($date2)->days;

    if($date2 <= $date1)
    {
        $message = "Check-out date must be after check-in date.";
    }
    else
    {
        if($roomtype == "Deluxe")
        {
            $price = 4500;
        }
        else if($roomtype == "Suite")
        {
            $price = 6500;
        }
        else
        {
            $price = 0;
        }

        if($people > 2)
        {
            $price = $price + (($people - 2) * 700);
        }

        if($meals == "Lunch")
        {
            $mealprice = 600;
        }
        else if($meals == "Dinner")
        {
            $mealprice = 600;
        }
        else if($meals == "Lunch and Dinner")
        {
            $mealprice = 1000;
        }
        else
        {
            $mealprice = 0;
        }

        $total = ($price * $days) + $mealprice;

        $ins = "INSERT INTO booking
        (
            name,
            noofpeople,
            chekin,
            checkout,
            roomtype,
            meals,
            terrif
        )
        VALUES
        (
            '$name',
            $people,
            '$checkin',
            '$checkout',
            '$roomtype',
            '$meals',
            $total
        )";

        $ans = mysqli_query($conn,$ins);

        if($ans)
        {
            $confirmed = true;
        }
        else
        {
            $message = "Booking failed: " . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>REGUS ROYAL - Booking</title>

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
    margin:15px 0 10px;
}

p{
    font-size:16px;
    line-height:1.5;
}

form{
    width:100%;
    margin:15px auto;
    background:white;
    padding:0;
    border-radius:0;
    box-shadow:none;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:darkslategray;
    color:gold;
}

th,td{
    border:1px solid gray;
    padding:10px;
    text-align:center;
}

tr:hover{
    background:lightyellow;
}

label{
    font-weight:bold;
    color:darkgoldenrod;
}

input,select{
    width:220px;
    height:38px;
    margin-top:7px;
    padding:5px 9px;
    border:1px solid gray;
    border-radius:5px;
    background:white;
    font-family:Arial;
    font-size:16px;
}

input:focus,
select:focus{
    outline:none;
    border-color:darkgoldenrod;
}

.php-button{
    padding:10px 22px;
    margin:8px;
    width:auto;
    height:auto;
    background:gold;
    color:black;
    border:1px solid gold;
    border-radius:20px;
    cursor:pointer;
    font-weight:bold;
    font-size:15px;
}

.php-button:hover{
    background:white;
    color:darkslategray;
}

#terrif{
    display:inline-block;
    min-width:120px;
    padding:5px 10px;
    margin-top:5px;
    background:beige;
    color:darkgoldenrod;
    border:1px solid gray;
    border-radius:5px;
    font-size:20px;
    font-weight:bold;
}

.message{
    width:100%;
    margin:10px auto;
    padding:10px;
    background:lightyellow;
    color:darkslategray;
    border:1px solid gray;
    border-radius:5px;
    text-align:center;
    font-weight:bold;
}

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


/* CONFIRMATION POPUP */

.modal{
    display:none;
    position:fixed;
    z-index:1000;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    justify-content:center;
    align-items:center;
}

.modal-box{
    width:430px;
    max-width:90%;
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 25px black;
    animation:popup 0.3s ease;
}

.modal-box h2{
    margin:0 0 15px;
    color:darkslategray;
}

.modal-box p{
    margin:10px 0;
}

.modal-price{
    font-size:30px;
    font-weight:bold;
    color:darkgoldenrod;
    margin:15px 0;
}

.modal-buttons{
    margin-top:20px;
}

.yes-button{
    background:gold;
    color:black;
}

.no-button{
    background:lightgray;
    color:black;
    border-color:gray;
}

@keyframes popup{

    from{
        transform:scale(0.7);
        opacity:0;
    }

    to{
        transform:scale(1);
        opacity:1;
    }

}


/* BOOKING CONFIRMED */

.success{
    display:flex;
    position:fixed;
    z-index:2000;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.75);
    justify-content:center;
    align-items:center;
}

.success-box{
    background:white;
    width:430px;
    max-width:90%;
    padding:35px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 30px black;
    animation:successbox 0.5s ease;
}

.tick{
    width:100px;
    height:100px;
    margin:0 auto 20px;
    border-radius:50%;
    background:green;
    color:white;
    font-size:65px;
    line-height:100px;
    font-weight:bold;
    animation:tickanimation 0.7s ease;
}

.success-box h2{
    color:green;
    font-size:28px;
    margin:10px 0;
}

.success-box p{
    color:darkslategray;
    font-size:17px;
}

.close-button{
    margin-top:20px;
}

@keyframes tickanimation{

    0%{
        transform:scale(0);
        opacity:0;
    }

    60%{
        transform:scale(1.2);
        opacity:1;
    }

    100%{
        transform:scale(1);
    }

}

@keyframes successbox{

    from{
        transform:translateY(-50px);
        opacity:0;
    }

    to{
        transform:translateY(0);
        opacity:1;
    }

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

    form{
        width:100%;
        overflow-x:auto;
    }

    table{
        min-width:620px;
    }

    input,select{
        width:180px;
    }

    .modal-box,
    .success-box{
        width:90%;
    }

}

</style>

</head>


<body>


<h1 id="a">REGUS ROYAL</h1>


<nav>

<a href="hotel2.html">
<button class="nav-btn">Home</button>
</a>

<a href="booking5.php">
<button class="nav-btn">Booking</button>
</a>

<a href="conference.php">
<button class="nav-btn">Hall Booking</button>
</a>

<a href="contact.php">
<button class="nav-btn">Contact Us</button>
</a>

</nav>


<div id="content">

<h2>Room Booking</h2>


<?php

if($message != "")
{
    echo "<div class='message'>$message</div>";
}

?>


<form method="POST" action="booking5.php" id="bookingForm">

<table>


<tr>

<td>

<label>Name</label>

<br>

<input
    type="text"
    name="name"
    id="name"
    required
>

</td>


<td>

<label>No. of People</label>

<br>

<select
    name="people"
    id="people"
    required
>

<option value="">
Select
</option>

<option value="1">
1
</option>

<option value="2">
2
</option>

<option value="3">
3
</option>

<option value="4">
4
</option>

<option value="5">
5
</option>

</select>

</td>

</tr>


<tr>

<td>

<label>Check-in Date</label>

<br>

<input
    type="date"
    name="checkin"
    id="checkin"
    required
>

</td>


<td>

<label>Check-out Date</label>

<br>

<input
    type="date"
    name="checkout"
    id="checkout"
    required
>

</td>

</tr>


<tr>

<td>

<label>Room Type</label>

<br>

<select
    name="roomtype"
    id="roomtype"
    required
>

<option value="">
Select Room Type
</option>

<option value="Deluxe">
Deluxe
</option>

<option value="Suite">
Suite
</option>

</select>

</td>


<td>

<label>Meals</label>

<br>

<select
    name="meals"
    id="meals"
    required
>

<option value="">
Select Meals
</option>

<option value="Lunch">
Lunch
</option>

<option value="Dinner">
Dinner
</option>

<option value="Lunch and Dinner">
Lunch &amp; Dinner
</option>

</select>

</td>

</tr>


<tr>

<td colspan="2">

<b>Total Tariff:</b>

<p id="terrif">
₹ 0
</p>

</td>

</tr>


<tr>

<td colspan="2">

<button
    type="button"
    class="php-button"
    onclick="showConfirmation()"
>
Book Now
</button>

</td>

</tr>


</table>

<input
    type="hidden"
    name="book"
    value="1"
>

</form>


</div>


<footer>

<p>
&copy; 2026 REGUS ROYAL HOTEL |
We Look Forward to Welcoming You!
</p>

</footer>


<!-- CONFIRMATION POPUP -->

<div
    class="modal"
    id="confirmationModal"
>

<div class="modal-box">

<h2>
Confirm Room Booking
</h2>

<p>
Are you sure you want to book this room
at the following tariff?
</p>

<div
    class="modal-price"
    id="popupPrice"
>
₹ 0
</div>

<p>
Do you want to confirm this booking?
</p>

<div class="modal-buttons">

<button
    type="button"
    class="php-button yes-button"
    onclick="confirmBooking()"
>
Yes, Book Room
</button>

<button
    type="button"
    class="php-button no-button"
    onclick="closeConfirmation()"
>
No, Cancel
</button>

</div>

</div>

</div>


<?php

if($confirmed)
{

?>

<div
    class="success"
    id="successPopup"
>

<div class="success-box">

<div class="tick">
✓
</div>

<h2>
Booking Confirmed!
</h2>

<p>
Your room has been successfully booked.
</p>

<p>
<strong>
Total Tariff: ₹ <?php echo $total; ?>
</strong>
</p>

<button
    type="button"
    class="php-button close-button"
    onclick="closeSuccess()"
>
Close
</button>

</div>

</div>

<?php

}

?>


<script>

function showConfirmation()
{

    var name =
        document.getElementById("name").value.trim();

    var people =
        parseInt(document.getElementById("people").value);

    var checkin =
        document.getElementById("checkin").value;

    var checkout =
        document.getElementById("checkout").value;

    var roomtype =
        document.getElementById("roomtype").value;

    var meals =
        document.getElementById("meals").value;


    if(name == "")
    {
        alert("Please enter your name.");
        return;
    }


    if(isNaN(people) || people <= 0)
    {
        alert("Please select number of people.");
        return;
    }


    if(checkin == "")
    {
        alert("Please select check-in date.");
        return;
    }


    if(checkout == "")
    {
        alert("Please select check-out date.");
        return;
    }


    var date1 =
        new Date(checkin);

    var date2 =
        new Date(checkout);


    if(date2 <= date1)
    {
        alert("Check-out date must be after check-in date.");
        return;
    }


    if(roomtype == "")
    {
        alert("Please select room type.");
        return;
    }


    if(meals == "")
    {
        alert("Please select meals.");
        return;
    }


    var difference =
        date2.getTime() - date1.getTime();


    var days =
        Math.ceil(difference / (1000 * 60 * 60 * 24));


    var price = 0;


    if(roomtype == "Deluxe")
    {
        price = 4500;
    }
    else if(roomtype == "Suite")
    {
        price = 6500;
    }


    if(people > 2)
    {
        price =
            price + ((people - 2) * 700);
    }


    var mealprice = 0;


    if(meals == "Lunch")
    {
        mealprice = 600;
    }
    else if(meals == "Dinner")
    {
        mealprice = 600;
    }
    else if(meals == "Lunch and Dinner")
    {
        mealprice = 1000;
    }


    var total =
        (price * days) + mealprice;


    document.getElementById("terrif").innerHTML =
        "₹ " + total;


    document.getElementById("popupPrice").innerHTML =
        "₹ " + total;


    document.getElementById("confirmationModal").style.display =
        "flex";

}


function closeConfirmation()
{

    document.getElementById("confirmationModal").style.display =
        "none";

}


function confirmBooking()
{

    document.getElementById("confirmationModal").style.display =
        "none";

    document.getElementById("bookingForm").submit();

}


function closeSuccess()
{

    document.getElementById("successPopup").style.display =
        "none";

    window.location.href =
        "booking5.php";

}

</script>


</body>

</html>
