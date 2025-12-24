<?php
error_reporting(0);
session_start();
session_destroy();

if(isset($_SESSION['message']))
{
   $message=$_SESSION['message'];
    echo "<script type='text/javascript'>
    alert('$message');
    </script>";
}
?>
<?php
// Database configuration
$servername = "localhost";  
$username = "root";     
$password = ""; 
$dbname = "schoolproject";  

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Prepare and bind SQL statement
    $stmt = $conn->prepare("INSERT INTO contact (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    // Execute the statement
    if ($stmt->execute()) {
        echo "inserted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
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
<title>Contact Us</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        margin: 0;
        padding: 0;
    }

    .contain {
        max-width: 800px;
        margin: 50px auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .contact-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .contact-info div {
        flex: 1;
        padding: 10px;
        background-color: #f5f5f5;
        border-radius: 4px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .contact-info div h3 {
        margin-top: 0;
        color: #333;
    }

    .contact-info div p {
        margin-bottom: 0;
    }

    .contact-form {
        background-color: #f5f5f5;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 6px;
    }

    label {
        display: block;
        font-weight: bold;
        color: #333;
    }

    input[type="text"], input[type="email"], textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        font-size: 14px;
    }

    textarea {
        height: 40px;
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }
</style>
<body>
    <div>
<div class="contain">
    <h2>Contact Us</h2>

    <div class="contact-info">
        <div>
            <h3>Address</h3>
            <p>SREE VISHWA SHANTI HIGH SCHOOL<br>Kagaznagar 504296,<br>Telangana</p>
        </div>
        <div>
            <h3>Phone</h3>
            <p>91-9822911658</p>
        </div>
        <div>
            <h3>Email</h3>
            <p>sreevishwashantischool@gmail.com</p>
        </div>
    </div>

    <div class="contact-form">
        <form action="#" method="post">
            <div class="form-group">
                <label for="name"> Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Your Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
             <div class="form-group">
                <label for="name">Phone:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            <div>
            <input class="btn btn-primary" type="Submit" id="submit" value="apply" name="apply">
            </div>
</div>
        </form>
    </div>
</div>
</body>
</html>