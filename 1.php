<?php
$conn = new mysqli("localhost", "root", "", "college");
if ($conn->connect_error) die("Connection Failed!");

// Create table if it doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS students(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    roll VARCHAR(20),
    email VARCHAR(100),
    gender VARCHAR(10),
    address TEXT,
    dob DATE
)");

if(isset($_POST['save'])){
    $name = trim($_POST['name']);
    $roll = trim($_POST['roll']);
    $email = trim($_POST['email']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $dob = $_POST['dob'];

    if($name != "" && $roll != "" && filter_var($email, FILTER_VALIDATE_EMAIL)){

        $sql = "INSERT INTO students(name, roll, email, gender, address, dob)
                VALUES('$name', '$roll', '$email', '$gender', '$address', '$dob')";

        if($conn->query($sql)){
            echo "<p style='color:green;'>Record Saved Successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error: ".$conn->error."</p>";
        }

    } else {
        echo "<p style='color:red;'>Invalid Input!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="post">
    Name:
    <input type="text" name="name" required><br><br>

    Roll No:
    <input type="text" name="roll" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Address:<br>
    <textarea name="address" rows="1" cols="25" required></textarea>
    <br><br>

    Date of Birth:
    <input type="date" name="dob" required>
    <br><br>

    <input type="submit" name="save" value="Register">
</form>

<hr>

<h2>Registered Students</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll</th>
        <th>Email</th>
        <th>Gender</th>
        <th>Address</th>
        <th>DOB</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['roll']}</td>
                <td>{$row['email']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['address']}</td>
                <td>{$row['dob']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7' align='center'>No records found.</td></tr>";
}

$conn->close();
?>

</table>

</body>
</html>