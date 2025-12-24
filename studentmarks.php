<?php
session_start();

// Check if user is logged in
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
$sql="select * from marks";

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
		<h1>Marks</h1>
        <br><br>
        <table border="1px">
            <tr>
            <th style="padding: 20px; font-size:15px;">Name</th>
                <th style="padding: 20px; font-size:15px;">Telugu</th>
                <th style="padding: 20px; font-size:15px;">Hindi</th>
                <th style="padding: 20px; font-size:15px;">English</th>
                <th style="padding: 20px; font-size:15px;">Maths</th>
                <th style="padding: 20px; font-size:15px;">Science</th>
                <th style="padding: 20px; font-size:15px;">Social</th>
</tr>
<?php
while($info=$result->fetch_assoc())
{
?>
<tr>
<td style="padding: 20px;">
                    <?php echo "{$info['username']}"; ?>
                    </td>
                    <td style="padding: 20px;">
                    <?php echo "{$info['telugu']}"; ?>
                    </td>
                    <td style="padding: 20px;">
                    <?php echo "{$info['hindi']}"; ?>
                    </td>
                    <td style="padding: 20px;"><?php echo "{$info['english']}"; ?></td>
                    <td style="padding: 20px;"><?php echo "{$info['maths']}"; ?></td>
                    <td style="padding: 20px;"><?php echo "{$info['science']}"; ?></td>
                    <td style="padding: 20px;"><?php echo "{$info['social']}"; ?></td>
<?php
}
?>
            </tr>
        </table>
        </center>
	</div>
</body>
</html>