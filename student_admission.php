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
<center>
        <h1 class="admin">Admission form</h1> 
    </center>
    <div align="center" class="admission_form">
        <form action="data_check.php" method="post">
            <div class="adm_int">
             <label class="label_text" >Name</label>
        <input class="input_deg" type="text" name="name">
            </div>
            <div class="adm_int">
        <label class="label_text">Email</label>
        <input class="input_deg"  type="text" name="email">
            </div>
            <div class="adm_int">
         <label class="label_text">Phone</label>
        <input class="input_deg"  type="text" name="phone">
            </div>
            <div class="adm_int">
        <label class="label_text">Class</label>
        <input class="input_deg" type="text" name="class">
            </div>
            <div class="adm_int">
         <label class="label_text">Message</label>
        <input class="input_deg" type="text" name="message">
            </div>
            <div class="adm_int">
            <input class="btn btn-primary" type="Submit" id="submit" value="apply" name="apply">
            </div>
        </form>
    </div>