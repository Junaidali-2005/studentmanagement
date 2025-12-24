<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("location:login.php");
}
elseif($_SESSION['usertype']=='student')
{
    header("locaion:login.php");
}
?>
<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $class = $_POST['class'];
    $homework = $_POST['homework'];

    // Validate and sanitize input (not shown here for brevity)

    // Example: Update homework in a hypothetical database
    // Replace with your actual database connection code
    $servername = "localhost";
    $username = "root";
    $password = "9381191868";
    $dbname = "schoolproject";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to update homework for the given class
    $sql = "UPDATE user1 SET homework='$homework' WHERE class='$class'";

    if ($conn->query($sql) === TRUE) {
        echo "Homework updated successfully";
    } else {
        echo "Error updating homework: " . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>
<style type="text/css"> 
label 
{
    display: inline-block;
    text-align: right;
    width: 100px;
    padding-top: 10px;
    padding-bottom:10px ;
}
.div_deg 
{
    background-color: skyblue;
    width: 500px;
    padding-top: 70px;
    padding-bottom: 70px;
}
</style>
<!DOCTYPE html>
<html>
	 <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

<!-- Optional theme -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
<head>
	<meta charset="utf-8">
	<title>Update homework</title>
	<?php
    include'admin_css.php';
    ?>
</head>
<body>

		<?php
    include 'admin_sidebar.php';
    ?>
	<center>
	<div class="content">
		<h1>Update Homework</h1>
	</div>
    <form action="updatehomework.php" method="POST">
	<div class="div_deg">
        <label for="class">Class:</label>
        <input type="text" id="class" name="class" required><br><br>
        
        <label for="homework">Homework:</label><br>
        <textarea id="homework" name="homework" rows="4" cols="50" required></textarea><br><br>
        
		<input class="btn btn-primary" type="Submit" id="submit" value="submit" name="submit">
    </form>
</div>
</center>
</body>
</html>
