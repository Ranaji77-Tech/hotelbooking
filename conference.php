<?php

$conn = mysqli_connect("localhost","root","","hotel");

$total = 0;
$message = "";
$confirmed = false;

if(!$conn)
{
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST["book"]))
{
    $conference = $_POST["conference"];
    $guests = (int)$_POST["guests"];
    $purpose = trim($_POST["purpose"]);
    $meal = $_POST["meal"];
    $eventdate = isset($_POST["eventdate"]) ? $_POST["eventdate"] : "";
    $eventdays = isset($_POST["eventdays"]) ? (int)$_POST["eventdays"] : 0;

    $maxguests = 0;
    $rent = 0;

    if($conference == "Svarna")
    {
        $maxguests = 300;
        $rent = 15000;
    }
    else if($conference == "Raj")
    {
        $maxguests = 900;
        $rent = 20000;
    }

    if($guests <= 0)
    {
        $message = "Enter a valid number of guests.";
    }
    else if($guests > $maxguests)
    {
        $message = $conference .
                   " conference hall allows a maximum of " .
                   $maxguests . " guests.";
    }
    else if($eventdate == "")
    {
        $message = "Please select event date.";
    }
    else if($eventdays <= 0)
    {
        $message = "Enter a valid number of event days.";
    }
    else if($purpose == "")
    {
        $message = "Please enter the purpose of the meeting or gathering.";
    }
    else if($meal == "")
    {
        $message = "Please select a meal.";
    }
    else
    {
        if($meal == "Starter and Lunch" ||
           $meal == "Starter and Dinner")
        {
            $mealprice = 1000;
        }
        else if($meal == "Only Lunch" ||
                $meal == "Only Dinner")
        {
            $mealprice = 700;
        }
        else
        {
            $mealprice = 0;
        }

        $mealTotal = $mealprice * $guests * $eventdays;
        $rentTotal = $rent * $eventdays;

        $total = $mealTotal + $rentTotal;

        $ins = "INSERT INTO hallbooking
        (
            selectconference,
            noofguest,
            purposeofmeet,
            meals,
            terrif,
            eventdate,
            eventdays
        )
        VALUES
        (
            '$conference',
            $guests,
            '$purpose',
            '$meal',
            $total,
            '$eventdate',
            $eventdays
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

<meta charset="UTF-8">

<title>REGUS ROYAL | Conference Hall</title>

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
    width:420px;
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
    font-size:28px;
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


/* SUCCESS POPUP */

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


<h2>Conference Hall Booking</h2>


<?php

if($message != "")
{
    echo "<div class='message'>";
    echo $message;
    echo "</div>";
}

?>


<form method="POST" action="conference.php" id="bookingForm">

<table>


<tr>

<td>

<label>Which Conference</label>

<br>

<select name="conference" id="conference" required>

<option value="">
Select Conference
</option>

<option value="Svarna">
Svarna (300 Guests Max)
</option>

<option value="Raj">
Raj (900 Guests Max)
</option>

</select>

</td>


<td>

<label>No. of Guests</label>

<br>

<input
type="number"
name="guests"
id="guests"
min="1"
required
>

</td>

</tr>


<tr>

<td>

<label>Date of Event</label>

<br>

<input
type="date"
name="eventdate"
id="eventdate"
required
>

</td>


<td>

<label>Number of Days</label>

<br>

<input
type="number"
name="eventdays"
id="eventdays"
min="1"
required
>

</td>

</tr>


<tr>

<td colspan="2">

<label>
Purpose of Meeting or Gathering
</label>

<br>

<input
type="text"
name="purpose"
id="purpose"
required
style="width:70%;"
>

</td>

</tr>


<tr>

<td colspan="2">

<label>Meal</label>

<br>

<select name="meal" id="meal" required>

<option value="">
Select Meal
</option>

<option value="Starter and Lunch">
Starter and Lunch - ₹1000/person/day
</option>

<option value="Starter and Dinner">
Starter and Dinner - ₹1000/person/day
</option>

<option value="Only Lunch">
Only Lunch - ₹700/person/day
</option>

<option value="Only Dinner">
Only Dinner - ₹700/person/day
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
Book Conference
</button>

</td>

</tr>


</table>

<input type="hidden" name="book" value="1">

</form>


</div>


<footer>

<p>✦ REGUS ROYAL HOTEL ✦</p>

<p>
&copy; <?php echo date("Y"); ?>
REGUS ROYAL HOTEL |
We Look Forward to Welcoming You!
</p>

</footer>


<div class="modal" id="confirmationModal">

<div class="modal-box">

<h2>Confirm Booking</h2>

<p>
Are you sure you want to book the conference hall
at the following tariff?
</p>

<div class="modal-price" id="popupPrice">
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
Yes, Book Hall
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


<div class="success" id="successPopup">

<div class="success-box">

<div class="tick">
✓
</div>

<h2>Booking Confirmed!</h2>

<p>
Your conference hall has been successfully booked.
</p>

<p>
<strong>Total Tariff: ₹ <?php echo $total; ?></strong>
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

    var conference =
        document.getElementById("conference").value;

    var guests =
        parseInt(document.getElementById("guests").value);

    var eventdate =
        document.getElementById("eventdate").value;

    var eventdays =
        parseInt(document.getElementById("eventdays").value);

    var purpose =
        document.getElementById("purpose").value.trim();

    var meal =
        document.getElementById("meal").value;


    if(conference == "")
    {
        alert("Please select conference hall.");
        return;
    }


    if(isNaN(guests) || guests <= 0)
    {
        alert("Please enter a valid number of guests.");
        return;
    }


    if(conference == "Svarna" && guests > 300)
    {
        alert("Svarna conference hall allows maximum 300 guests.");
        return;
    }


    if(conference == "Raj" && guests > 900)
    {
        alert("Raj conference hall allows maximum 900 guests.");
        return;
    }


    if(eventdate == "")
    {
        alert("Please select event date.");
        return;
    }


    if(isNaN(eventdays) || eventdays <= 0)
    {
        alert("Please enter a valid number of event days.");
        return;
    }


    if(purpose == "")
    {
        alert("Please enter the purpose of the meeting or gathering.");
        return;
    }


    if(meal == "")
    {
        alert("Please select a meal.");
        return;
    }


    var mealprice = 0;


    if(meal == "Starter and Lunch" ||
       meal == "Starter and Dinner")
    {
        mealprice = 1000;
    }
    else if(meal == "Only Lunch" ||
            meal == "Only Dinner")
    {
        mealprice = 700;
    }


    var rent = 0;


    if(conference == "Svarna")
    {
        rent = 15000;
    }
    else if(conference == "Raj")
    {
        rent = 20000;
    }


    var mealTotal =
        mealprice * guests * eventdays;


    var rentTotal =
        rent * eventdays;


    var total =
        mealTotal + rentTotal;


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

    window.location.href = "conference.php";

}

</script>


</body>

</html>
