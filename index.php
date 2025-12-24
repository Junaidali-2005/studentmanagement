<?php
error_reporting(0);
session_start();
session_destroy();

if($_SESSION['message'])
{
   $message=$_SESSION['message'];
    echo "<script type='text/javascript'>
    alert('$message');
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Management System</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

<!-- Optional theme -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
</head>
<nav>
    <label class="logo">SREE VISHWA SHANTI HIGH SCHOOL</label>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="student_admission.php">Admission</a></li> 
        <li><a href="login.php" class="btn btn-success">Login</a></li>
    </ul>
</nav>
<div class="section1">
    <img class="main_img" src="IMG-20240506-WA0003.jpg">
</div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="welcome_img" src="school.png">
        </div>
        <div class="col-md-8">
<h1>Welcome to Sree Vishwa Shanti School</h1>
<p>Our Vision To provide good quality modern education-including a strong component of culture, inculcation of values, awareness of the environment, adventure activities and physical education- to the talented children predominantly from the rural areas without regard to their family's socio-economic conditions.

        </div>
    </div>
   
    <footer>
        <h2 class="footer_text">All @copyright reserved by web tech knowledge</h2>
    </footer>