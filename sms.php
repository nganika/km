<?php
$conn = mysqli_connect("localhost","root","","sms");

if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $class = $_POST['class_trade'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO the1 VALUES (name,gender,class_trade,reason)
            VALUES('$name','$gender','$class','$reason')";

}
?>
<!DOCTYPE html>
<html>
<head>
<title>School Management System</title>
<style>
body{
  margin:0;
  font-family:Arial;
  background:#f4f6f8;
}
header{
  background:#2c5612;
  color:white;
  padding:15px;
  text-align:center;
  font-size:22px;
}
nav{
  width:200px;
  background:#023e8a;
  color:white;
  height:100vh;
  float:left;
}
nav ul{list-style:none;padding:0;}
nav ul li{
  padding:15px;
  border-bottom:1px solid #0466c8;
}
nav ul li:hover{
  background:#0096c7;
  cursor:pointer;
}
main{
  margin-left:200px;
  padding:20px;
}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
  background:white;
}
table,th,td{
  border:1px solid #ddd;
}
th,td{
  padding:10px;
}
th{
  background:#0077b6;
  color:white;
}
.form-section{
  margin-top:20px;
  background:white;
  padding:15px;
  border-radius:5px;
  box-shadow:0 2px 4px rgba(0,0,0,0.1);
}
input,button{
  padding:8px;
  margin:5px;
  width:95%;
}
button{
  background:#0077b6;
  color:white;
  border:none;
}
button:hover{
  background:#023e8a;
}
.action-btn{
  color:red;
  text-decoration:none;
}
</style>
</head>

<body>
  <div class="LOG">
    <a href="logout.php">logout</a>
  </div>

<header><img src="rtb.png" style="width:100px;height:100px;  border-top-left-radius: 40px;
      border-top-right-radius: 40px;">School Management System</header>


<nav>
<ul>
<li onclick="showSection('dashboard')">DATES</li>
<li onclick="showSection('students')">STUDENTS</li>
<li onclick="showSection('D')">DIRECTOR</li>
<li onclick="showSection('T')">TEACHERS</li>
<li onclick="showSection('S')">BUSSER</li>
<li onclick="showSection('E')">PATRON</li>
<li onclick="showSection('Y')">MATRON</li>
</ul>

</nav>

<main>


<section id="dashboard">
  <h2>DATE</h2>
  <p>WELCOME TO SMS ACADEMY 🏫</p>

  <form action="save_date.php" method="POST">
      <label>Insert date you start session:</label>
      <input type="date" name="date" required>
      <input type="submit" name="submit" value="Add Date">
  </form>
</section>
  <section id="D" style="display:none;">
<h2>Director</h2>

<table>
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Action</th></tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM director");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><a href="?delete_director=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>
</table>

<form method="POST">
<input type="text" name="d_name" placeholder="Director Name" required>
<input type="text" name="d_phone" placeholder="Phone" required>
<input type="email" name="d_email" placeholder="Email" required>
<input type="submit" name="add_director" value="Add Director">
</form>

</section>

<!-- TEACHE -->
 <section id="T" style="display:none;">
<h2>Teachers</h2>

<table>
<tr><th>ID</th><th>Name</th><th>Subject</th><th>Phone</th><th>Action</th></tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM teacher");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><a href="?delete_teacher=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>
</table>

<form method="POST">
<input type="text" name="t_name" placeholder="Teacher Name" required>
<input type="text" name="t_subject" placeholder="Subject" required>
<input type="text" name="t_phone" placeholder="Phone" required>
<input type="submit" name="add_teacher" value="Add Teacher">
</form>

</section>
<!-- BUSSER -->
 <section id="S" style="display:none;">
<h2>Busser</h2>

<table>
<tr><th>ID</th><th>Name</th><th>Vehicle</th><th>Phone</th><th>Action</th></tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM busser");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['vehicle']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><a href="?delete_busser=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>
</table>

<form method="POST">
<input type="text" name="b_name" placeholder="Busser Name" required>
<input type="text" name="b_vehicle" placeholder="Vehicle" required>
<input type="text" name="b_phone" placeholder="Phone" required>
<input type="submit" name="add_busser" value="Add Busser">
</form>

</section>
<!-- PATRON -->
 <section id="E" style="display:none;">
<h2>Patron</h2>

<form method="POST">
<input type="text" name="p_name" placeholder="Patron Name" required>
<input type="text" name="p_phone" placeholder="Phone" required>
<input type="submit" name="add_patron" value="Add Patron">
</form>
</section>
<!-- MATRON --><section id="Y" style="display:none;">
<h2>Matron</h2>

<form method="POST">
<input type="text" name="m_name" placeholder="Matron Name" required>
<input type="text" name="m_phone" placeholder="Phone" required>
<input type="submit" name="add_matron" value="Add Matron">
</form>
</section>
<!-- students -->
<section id="students" style="display:none;">
<h2>Students</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Gender</th>
<th>Class</th>
<th>Reason</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM the1");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['class_trade']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td>
<a class="action-btn" href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<div class="form-section">
    <form method="POST">
<h3>Add New Student</h3>
<form method="POST">
<input type="text" name="name" placeholder="Student Name" required>
<input type="text" name="gender" placeholder="Gender" required>
<input type="text" name="class_trade" placeholder="Class/Trade" required>
<input type="text" name="reason" placeholder="Reason" required>
<button><input type="submit" name="add" value="Add Student"></button>
</form>
</div>

</section>

</main>

<script>
function showSection(id){
  document.getElementById('dashboard').style.display='none';
  document.getElementById('students').style.display='none';
    document.getElementById('D').style.display='none';
      document.getElementById('S').style.display='none';
        document.getElementById('T').style.display='none';
          document.getElementById('Y').style.display='none';
   
    
    
  document.getElementById(id).style.display='block';
}
</script>
<?php
$conn = mysqli_connect("localhost","root","","sms");

if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}

# ================= INSERT =================
if(isset($_POST['Add Student'])){
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $class = $_POST['class_trade'];
    $reason = $_POST['reason'];

    mysqli_query($conn,
        "INSERT INTO the1 VALUES (NULL, '$name', '$gender', '$class', '$reason')"
    );
}

# ================= DELETE =================
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM the1 WHERE id='$id'");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

# ================= UPDATE =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $class = $_POST['class_trade'];
    $reason = $_POST['reason'];

    mysqli_query($conn,"UPDATE the1 SET
        name='$name',
        gender='$gender',
        class_trade='$class',
        reason='$reason'
        WHERE id='$id'");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>
<?php
// DIRECTOR
if(isset($_POST['add_director'])){
    mysqli_query($conn,"INSERT INTO director (name,phone,email)
    VALUES ('".$_POST['d_name']."','".$_POST['d_phone']."','".$_POST['d_email']."')");
}

if(isset($_GET['delete_director'])){
    mysqli_query($conn,"DELETE FROM director WHERE id='".$_GET['delete_director']."'");
}

// TEACHER
if(isset($_POST['add_teacher'])){
    mysqli_query($conn,"INSERT INTO teacher (name,subject,phone)
    VALUES ('".$_POST['t_name']."','".$_POST['t_subject']."','".$_POST['t_phone']."')");
}

if(isset($_GET['delete_teacher'])){
    mysqli_query($conn,"DELETE FROM teacher WHERE id='".$_GET['delete_teacher']."'");
}

// BUSSER
if(isset($_POST['add_busser'])){
    mysqli_query($conn,"INSERT INTO busser (name,vehicle,phone)
    VALUES ('".$_POST['b_name']."','".$_POST['b_vehicle']."','".$_POST['b_phone']."')");
}

if(isset($_GET['delete_busser'])){
    mysqli_query($conn,"DELETE FROM busser WHERE id='".$_GET['delete_busser']."'");
}

// PATRON
if(isset($_POST['add_patron'])){
    mysqli_query($conn,"INSERT INTO patron (name,phone)
    VALUES ('".$_POST['p_name']."','".$_POST['p_phone']."')");
}

// MATRON
if(isset($_POST['add_matron'])){
    mysqli_query($conn,"INSERT INTO matron (name,phone)
    VALUES ('".$_POST['m_name']."','".$_POST['m_phone']."')");
}
?>


</body>
</html>