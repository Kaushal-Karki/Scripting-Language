<?php
$conn = new mysqli("localhost","root","","college");
if($conn->connect_error) die("Connection Failed!");

$conn->query("CREATE TABLE IF NOT EXISTS uploads(
id INT AUTO_INCREMENT PRIMARY KEY,
photo VARCHAR(255),
resume VARCHAR(255)
)");

if(isset($_POST['upload'])){
    $photo = $_FILES['photo']['name'];
    $resume = $_FILES['resume']['name'];

    move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo);
    move_uploaded_file($_FILES['resume']['tmp_name'],"uploads/".$resume);

    $conn->query("INSERT INTO uploads(photo,resume)
    VALUES('$photo','$resume')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>File Upload System</title>
</head>
<body>

<h2>Upload Profile Picture and Resume</h2>

<form method="post" enctype="multipart/form-data">
Profile Picture:
<input type="file" name="photo" accept="image/*" required><br><br>

Resume (PDF):
<input type="file" name="resume" accept=".pdf" required><br><br>

<input type="submit" name="upload" value="Upload">
</form>

<hr>

<h2>Uploaded Files</h2>

<table border="1" cellpadding="5">
<tr>
<th>ID</th>
<th>Profile Picture</th>
<th>Resume</th>
</tr>

<?php
$result=$conn->query("SELECT * FROM uploads");
while($row=$result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td><img src='uploads/{$row['photo']}' width='80'></td>
<td><a href='uploads/{$row['resume']}' download>{$row['resume']}</a></td>
</tr>";
}
?>

</table>

</body>
</html>