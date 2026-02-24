isert in this token code Conversation opened. 1 read message.

Skip to content
Using Gmail with screen readers
in:sent 

11 of 27
on the upup

kuzwa frank <kuzwafrank020@gmail.com>
Attachments
Dec 1, 2025, 12:25 PM
to harshboy



	Virus-free.www.avast.com
 11 Attachments
  •  Scanned by Gmail
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Account</title>
  <link rel="stylesheet" href="style.css"> <!-- connect to your CSS -->
  <style>
    body{
      background:#1a1a2e;
      color:white;
      font-family: Arial, sans-serif;
      display:flex;
      justify-content:center;
      align-items:center;
      height:100vh;
    }
    .form-box{
      width:320px;
      padding:25px;
      background:rgba(0,0,0,0.6);
      border-radius:10px;
    }
    .form-box h2{text-align:center;color:#ff7200;}
    input{
      width:100%;padding:10px;margin-top:12px;
      border:none;border-radius:5px;
    }
    button{
      width:100%;
      padding:10px;
      background:#ff7200;
      border:none;
      color:white;
      cursor:pointer;
      border-radius:5px;
      margin-top:15px;
    }
    button:hover{background:white;color:#ff7200;}
  </style>
</head>

<body>

<div class="form-box">
  <h2>Create Account</h2>
  <form onsubmit="return validateForm()">
    <input type="text" id="name" placeholder="Enter Full Name">
    <input type="email" id="email" placeholder="Enter Email">
    <input type="password" id="pass" placeholder="Enter Password">
    <button type="submit">Register</button>
  </form>
</div>

<script>
function validateForm(){
  let name = document.getElementById('name').value;
  let email = document.getElementById('email').value;
  let pass = document.getElementById('pass').value;
  
  if(name == "" || email == "" || pass == ""){
    alert("All fields are required!");
    return false;  // stop form submit
  }
  alert("Account created successfully!");
  return true; // form can now submit
}
</script>

</body>
</html>
