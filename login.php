<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <style>
        <!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BB Brander Login</title>

<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #5d0b83;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Login Box */
.login-box {
    background: white;
    padding: 40px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    text-align: center;
}

.login-box h2 {
    margin-bottom: 20px;
}

.login-box input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #881d1d;
}

.login-box input[type="submit"] {
    background: blue;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.login-box input[type="submit"]:hover {
    background: blue;
}
</style>

</head>
<body>

<div class="login-box">
    <h2> SMS LOGIN</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="submit" value="Login">
    </form>
</div>

</body>
</html>
    </style>
</head>
<body>
  
</body>
</html>
<?php
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost", "root", "", "sms");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* CHECK IF FORM IS SUBMITTED */
if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    /* QUERY */
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

   $result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['username'] = $row['username'];

    echo "<script>alert('Login successfully');</script>";
    echo "<script>window.location.href='sms.php';</script>";
} else {
    echo "<script>alert('Wrong username or password');</script>";
}
}
?>