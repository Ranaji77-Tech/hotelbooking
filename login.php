
<?php
session_start();

if(isset($_SESSION["admin"]))
{
    header("Location: roomadm.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $id = $_POST['id'];
    $password = $_POST['password'];

    if ($id == "admin" && $password == "Admin@123") {
        $_SESSION['admin'] = "admin";
        header("Location: roomadm.php");
        exit();
    } else {
        $error = "Invalid ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>REGUS ROYAL | Admin Login</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5dc;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: darkslategray;
            color: white;
            text-align: center;
            padding: 20px;
        }

        header h1 {
            color: gold;
            margin: 0;
        }

        header p {
            margin-bottom: 0;
        }

        h2 {
            text-align: center;
            color: darkslategray;
        }

        form {
            text-align: center;
            background-color: white;
            width: 350px;
            margin: 30px auto;
            padding: 25px;
            border: 1px solid #999;
        }

        input {
            padding: 7px;
            margin: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 230px;
        }

        input[type="submit"] {
            background-color: darkslategray;
            color: white;
            border: none;
            padding: 9px 25px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: goldenrod;
            color: black;
        }

        .error {
            color: red;
            text-align: center;
        }

        footer {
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
    <p>Luxury Hotel | Admin Login</p>
</header>

<h2>Admin Login</h2>

<form method="post" action="">
    <label>Admin ID</label><br>
    <input type="text" name="id" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">
</form>

<p class="error">
    <?php echo htmlspecialchars($error); ?>
</p>

<footer>
    <p>&copy; 2026 REGUS ROYAL Luxury Hotel</p>
    <p>Thank you for choosing our hotel!</p>
</footer>

</body>
</html>