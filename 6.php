<?php
$conn = new mysqli("localhost","root","","college");
if($conn->connect_error) die("Connection Failed!");

$conn->query("CREATE TABLE IF NOT EXISTS result(
id INT AUTO_INCREMENT PRIMARY KEY,
roll VARCHAR(20),
name VARCHAR(100),
subject VARCHAR(100),
marks INT
)");

if(isset($_POST['save'])){
$conn->query("INSERT INTO result(roll,name,subject,marks)
VALUES('{$_POST['roll']}','{$_POST['name']}','{$_POST['subject']}','{$_POST['marks']}')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Result Management</title>
</head>
<body>

<h2>Student Result Management System</h2>

<form method="post">
Roll No:
<input type="text" name="roll" required><br><br>

Student Name:
<input type="text" name="name" required><br><br>

Subject:
<input type="text" name="subject" required><br><br>

Marks:
<input type="number" name="marks" min="0" max="100" required><br><br>

<input type="submit" name="save" value="Save Result">
</form>

<hr>

<h3>Student Results</h3>

<table border="1" cellpadding="5">
<tr>
<th>Roll</th>
<th>Name</th>
<th>Subject</th>
<th>Marks</th>
<th>Status</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM result ORDER BY marks DESC");
while($row = $result->fetch_assoc()){
$status = ($row['marks']>=40) ? "Pass" : "Fail";

echo "<tr>
<td>{$row['roll']}</td>
<td>{$row['name']}</td>
<td>{$row['subject']}</td>
<td>{$row['marks']}</td>
<td>$status</td>
</tr>";
}
?>

</table>

<hr>

<h3>Result Summary</h3>

<?php
$summary = $conn->query("SELECT
COUNT(*) AS total,
AVG(marks) AS average,
MAX(marks) AS highest,
MIN(marks) AS lowest
FROM result");

$data = $summary->fetch_assoc();

echo "Total Students: ".$data['total']."<br>";
echo "Average Marks: ".number_format($data['average'],2)."<br>";
echo "Highest Marks: ".$data['highest']."<br>";
echo "Lowest Marks: ".$data['lowest'];
?>

</body>
</html>