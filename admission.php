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
$sql="select * from admission1";

		$result=mysqli_query($data,$sql);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin Dashboard</title>
	<?php
    include'admin_css.php';
    ?>
</head>
<body>
    <?php
    include 'admin_sidebar.php';
    ?>
	<div class="content">
        <center>
		<h1>Applied for Admission</h1>
        <br><br>
        <table border="1px">
            <tr>
                <th style="padding: 20px; font-size:15px;">Name</th>
                <th style="padding: 20px; font-size:15px;">Email</th>
                <th style="padding: 20px; font-size:15px;">Phone</th>
                <th style="padding: 20px; font-size:15px;">Class</th>
                <th style="padding: 20px; font-size:15px;">Message</th>
</tr>
<?php
while($info=$result->fetch_assoc())
{
?>
<tr>
                    <td style="padding: 20px;">
                    <?php echo "{$info['name']}"; ?>
                    </td>
                    <td style="padding: 20px;">
                    <?php echo "{$info['email']}"; ?>
                    </td>
                    <td style="padding: 20px;"><?php echo "{$info['phone']}"; ?></td>
                    <td style="padding: 20px;"><?php echo "{$info['class']}"; ?></td>
                    <td style="padding: 20px;"><?php echo "{$info['message']}"; ?></td>
<?php
}
?>
            </tr>
        </table>
        </center>
	</div>
</body>
</html>
