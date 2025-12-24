<?php 
session_start();

$host="localhost";

$user="root";

$password="9381191868";

$db="schoolproject";


$data=mysqli_connect($host,$user,$password,$db);


if($data===false)
{
	die("connection error");
}

		
	if(isset($_POST['apply']))
{
    $data_name=$_POST['name'];
    $data_email=$_POST['email'];
    $data_phone=$_POST['phone'];
    $data_class=$_POST['class'];
    $data_message=$_POST['message'];

}
		$sql="INSERT INTO admission1(Name,email,phone,class,message) values('$data_name','$data_email','$data_phone','$data_class','$data_message')";

		$result=mysqli_query($data,$sql);
if($result)
{
    $_SESSION['message']="your Application sent successfully";
    header("location:index.php");
}
else
{
    echo "Apply Failed";
}

?>
