<?php
$conn = new mysqli("localhost", "root", "", "examdb");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];

    $sql = "INSERT INTO registration(name, course)
            VALUES('$name', '$course')";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Examination Registration System</title>
</head>
<body>

<h2>Examination Registration System</h2>

<form method="post">
    Student Name:
    <input type="text" name="name" required><br><br>

    Select Course:
    <select name="course">
        <option>PHP</option>
        <option>Java</option>
        <option>DBMS</option>
        <option>Web Technology</option>
    </select><br><br>

    <input type="submit" name="register" value="Register">
</form>

<h3>Registered Students</h3>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Course</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM registration");

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>