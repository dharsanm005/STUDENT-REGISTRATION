
<?php
$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS student_db");
mysqli_select_db($conn, "student_db");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS students(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(50)
)");

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students(name,email,course)
            VALUES('$name','$email','$course')";

    if(mysqli_query($conn, $sql)) {
        echo "<h3>Registration Successful!</h3>";
    }
}
?>

<html>
<head>
<title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

Name:
<input type="text" name="name" required><br><br>

Email:
<input type="email" name="email" required><br><br>

Course:
<select name="course">
<option>MCA</option>
<option>MBA</option>
<option>BCA</option>
<option>BSc</option>
</select><br><br>

<input type="submit" name="submit" value="Register">

</form>

</body>
</html>
