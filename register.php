<form method="POST" action="register.php">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register</button>
</form>
<?php
require 'vendor/autoload.php'; // Twilio SDK or other SMS SDK
use Twilio\Rest\Client;

$conn = mysqli_connect("localhost","root","","sms");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Generate 6-digit OTP
    $otp = rand(100000, 999999);
    $otp_expire = date("Y-m-d H:i:s", strtotime('+5 minutes'));

    mysqli_query($conn,"INSERT INTO users(name, phone, password, otp, otp_expire)
    VALUES('$name','$phone','$password','$otp','$otp_expire')");

    // Send OTP via SMS (example: Twilio)
    $sid    = "TWILIO_SID";
    $token  = "TWILIO_AUTH_TOKEN";
    $twilio = new Client($sid, $token);

    $message = $twilio->messages
                      ->create($phone, // Destination phone number
                               ["from" => "YOUR_TWILIO_NUMBER", "body" => "Your verification code is $otp"]);

    echo "Registration successful! Check your SMS for OTP.";
}
?>