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
$sql="select * from user1";

		$result=mysqli_query($data,$sql);
?>
<!DOCTYPE html>
<html>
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
<div class="content">
        <center>
		<h1>Homework</h1>
        <br><br>
<?php
while($info=$result->fetch_assoc())
{
?>
                    <h5 style="padding: 20px;">
                    <?php echo "{$info['homework']}"; ?>
<?php
}
?>
            </tr>
        </table>
        </center>
	</div>
</body>
</html>

</body>
</html>