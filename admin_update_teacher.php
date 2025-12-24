<?php
error_reporting(0);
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
if($_GET['teacher_id'])
{
$t_id=$_GET['teacher_id'];

$sql="SELECT * from teacher1 where id='$t_id'";

$result=mysqli_query($data,$sql);

$info=$result->fetch_assoc();
}
if(isset($_POST['update_teacher']))
{
    $id=$_POST['id'];
    $t_name=$_POST['Name'];
    $t_des=$_POST['Description'];
    $file=$_FILES['image']['name'];
    $dst="./image/".$file;
    $dst_db="./image/".$file;
    move_uploaded_file($_FILES['image']['tmp_name'],$dst);
    if($file)
    {
    $sql2="update teacher1 set Name='$t_name',Description='$t_des',image='$dst_db' where id='$id'";
    }
    else
    {
        $sql2="update teacher1 set Name='$t_name',Description='$t_des' where id='$id'";
    }
    $result2=mysqli_query($data,$sql2);
    if($result2)
    {
        header('location:admin_view_teacher.php');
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
    width: 150px;
    text-align: right;
    padding-top: 10px;
    padding-bottom: 10px;
}
.form_deg 
{
    background-color: skyblue;
    width: 500px;
    padding-top: 60px;
    padding-bottom: 60px;
}
    </style>
</head>
<body>

		<?php
    include 'admin_sidebar.php';
    ?>

	<div class="content">
        <center>
		<h1>Update Teacher Data</h1>
        <form class="form_deg" action="admin_update_teacher.php" method="post" enctype="multipart/form-data">
            <input type="text" name="id" value="<?php echo"{$info['id']}"?>" hidden>
            <div>
                <label>Teacher Name</label>
                <input type="text" name="Name" value="<?php echo "{$info['Name']}" ?>"
</div>
            <div>
                <label>About Teacher</label>
                <textarea name="Description" rows="4">

                <?php echo "{$info['Description']}"?>
                </textarea>
            </div>
            <div>
                <label>Teacher Old Image</label>
                <img width="100px" height="100px" src="<?php echo "{$info['image']}"?>">
            </div>
            <div>
                <label>Choose New Image</label>
                <input type="file" name="image">
                <div>
                <input type="submit" name="update_teacher" class="btn btn-success">
                </div>
            </div>
        </form>
        </center>
	</div>

</body>
</html>
