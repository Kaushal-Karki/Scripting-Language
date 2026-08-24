<?php
$conn = new mysqli("localhost","root","","college");
if($conn->connect_error) die("Connection Failed!");

$conn->query("CREATE TABLE IF NOT EXISTS employee(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
department VARCHAR(100),
salary DECIMAL(10,2)
)");

if(isset($_POST['add'])){
    $conn->query("INSERT INTO employee(name,department,salary)
    VALUES('{$_POST['name']}','{$_POST['department']}','{$_POST['salary']}')");
}

if(isset($_POST['update'])){
    $conn->query("UPDATE employee SET
    name='{$_POST['name']}',
    department='{$_POST['department']}',
    salary='{$_POST['salary']}'
    WHERE id='{$_POST['id']}'");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM employee WHERE id=".$_GET['delete']);
}

$search="";
if(isset($_POST['search'])) $search=$_POST['searchdept'];

$sql = ($search=="") ?
"SELECT * FROM employee ORDER BY name ASC" :
"SELECT * FROM employee WHERE department='$search' ORDER BY name ASC";
?>

<!DOCTYPE html>
<html>
<head><title>Employee Management</title></head>
<body>

<h2>Employee Management System</h2>

<form method="post">
ID(Update):
<input type="number" name="id"><br><br>

Name:
<input type="text" name="name" required><br><br>

Department:
<input type="text" name="department" required><br><br>

Salary:
<input type="number" name="salary" required><br><br>

<input type="submit" name="add" value="Add">
<input type="submit" name="update" value="Update">
</form>

<hr>

<form method="post">
Search Department:
<input type="text" name="searchdept">
<input type="submit" name="search" value="Search">
</form>

<hr>

<table border="1" cellpadding="5">
<tr>
<th>ID</th>
<th>Name</th>
<th>Department</th>
<th>Salary</th>
<th>Delete</th>
</tr>

<?php
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['department']}</td>
<td>{$row['salary']}</td>
<td><a href='?delete={$row['id']}'>Delete</a></td>
</tr>";
}
?>

</table>

</body>
</html>