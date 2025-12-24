<?php
session_start();
error_reporting(0);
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
if(isset($_POST['update']))
{
    $id=$_POST['id'];
    $name=$_POST['username'];
    $telugu=$_POST['telugu'];
    $hindi=$_POST['hindi'];
    $english=$_POST['english'];
    $maths=$_POST['maths'];
    $science=$_POST['science'];
    $social=$_POST['social'];
    $check="SELECT * FROM marks WHERE username='$name'";
    $check_user=mysqli_query($data,$check);
    $row_count=mysqli_num_rows($check_user);
    if($row_count==1)
    {
        echo "<script type='text/javascript'>
        alert('Username Already Exist.Try Another one');
        </script>";
        }
        else
        {
            $sql="INSERT INTO marks(username,telugu,hindi,english,maths,science,social)VALUES('$name','$telugu','$hindi','$english','$maths','$science','$social')";
            $result=mysqli_query($data,$sql);
            if($result)
            {
                echo "<script type='text/javascript'>
                alert('Data Upload success');
                </script>";
            }
            else
            {
        echo "upload Failed";
            }
}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin Dashboard</title>
	<?php
    include'admin_css.php';
    ?>
    <style type="text/css">
label
{
    display: inline-block;
    width: 100px;
    text-align: right;
    padding-top: 5px;
    padding-bottom: 10px;
}
.div_deg 
{
    background-color: skyblue;
    width: 400px;
    padding-bottom: 70px;
    padding-top: 70px;
}
        </style>
</head>
<body>

		<?php
    include 'admin_sidebar.php';
    ?>
	<div class="content">
        <center>
		<h1>Update Student Marks</h1>
<div  class="div_deg">
    <form action="#" method="post">
    <div>
            <label>Student id</label>
            <input type="number" name="id" value="<?php echo "{$info['id']}"; ?>" >
        </div>
        <div>
            <label>Name</label>
            <input type="name" name="username" value="<?php echo "{$info['username']}"; ?>" >
        </div>
        <div>
            <label>Telugu</label>
            <input type="number" name="telugu" value="<?php echo "{$info['telugu']}"; ?>" >
        </div>
        <div>
            <label>Hindi</label>
            <input type="number" name="hindi" value="<?php echo "{$info['hindi']}"; ?>" >
        </div>
        <div>
            <label>English</label>
            <input type="number" name="english" value="<?php echo "{$info['english']}"; ?>" >
        </div>
        <div>
            <label>Maths</label>
            <input type="number" name="maths" value="<?php echo "{$info['maths']}"; ?>" >
            <div>
            <label>Science</label>
            <input type="number" name="science" value="<?php echo "{$info['science']}" ?>">
        </div>
        <div>
            <label>Social</label>
            <input type="number" name="social" value="<?php echo "{$info['social']}" ?>">
        </div>
        </div>
        <div>
            <input class="btn btn-success" type="submit" name="update" value="Update">
        </div>
    </form>
</center>
</div>

</body>
</html>
