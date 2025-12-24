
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
$host="localhost";

$user="root";

$password="9381191868";

$db="schoolproject";


$data=mysqli_connect($host,$user,$password,$db);

$name=$_SESSION['username'];
$sql="Select * from user1 where username='$name'";
$result=mysqli_query($data,$sql);
$info=mysqli_fetch_assoc($result);

if(isset($_POST['update_profile']))
{
    $s_email=$_POST['email'];
    $s_phone=$_POST['phone'];
    $s_password=$_POST['password'];
    $s_class=$_POST['class'];
    $sql2="update user1 set email='$s_email',phone='$s_phone',password='$s_password' where username='$name'";
    $result2=mysqli_query($data,$sql2);
    if($result2)
    {
        echo"update";
    }
}
?>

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
	<title>Student Dashboard</title>
<?php
include 'student_css.php';
?>
</head>
<body>
<?php
include 'student_sidebar.php';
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
}
</style>
<div class="content">
    <center>
        <h1>Update Profile</h1>
        <br>
    <form action="#" method="post">
        <div class="div_deg">
        <div>
            <label>email</label>
            <input type="email" name="email" value="<?php echo "{$info['email']}" ?>">
        </div>
        <div>
            <label>Phone</label>
            <input type="number" name="phone" value="<?php echo "{$info['phone']}" ?>">
        </div>
        <div>
            <label>password</label>
            <input type="text" name="password" value="<?php echo "{$info['password']}" ?>">
        </div>
        <div>
            <input type="submit" class="btn btn-primary" name="update_profile">
        </div>
    </form>
</div>
</center>
</div>
</body>
</html>
