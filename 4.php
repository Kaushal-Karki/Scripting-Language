<?php
$conn = new mysqli("localhost","root","","college");
if($conn->connect_error) die("Connection Failed!");

$conn->query("CREATE TABLE IF NOT EXISTS products(
id INT AUTO_INCREMENT PRIMARY KEY,
product_id VARCHAR(20),
name VARCHAR(100),
category VARCHAR(50),
price DECIMAL(10,2),
quantity INT
)");

if(isset($_POST['save'])){
$conn->query("INSERT INTO products(product_id,name,category,price,quantity)
VALUES('{$_POST['pid']}','{$_POST['name']}','{$_POST['category']}',
'{$_POST['price']}','{$_POST['qty']}')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Inventory System</title>
</head>
<body>

<h2>Product Inventory System</h2>

<form method="post">
Product ID:
<input type="text" name="pid" required><br><br>

Name:
<input type="text" name="name" required><br><br>

Category:
<input type="text" name="category" required><br><br>

Price:
<input type="number" step="0.01" name="price" required><br><br>

Quantity:
<input type="number" name="qty" required><br><br>

<input type="submit" name="save" value="Add Product">
</form>

<hr>

<h3>All Products (Grouped by Category)</h3>

<table border="1" cellpadding="5">
<tr>
<th>Product ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Quantity</th>
</tr>

<?php
$result=$conn->query("SELECT * FROM products ORDER BY category,name");
while($row=$result->fetch_assoc()){
echo "<tr>
<td>{$row['product_id']}</td>
<td>{$row['name']}</td>
<td>{$row['category']}</td>
<td>{$row['price']}</td>
<td>{$row['quantity']}</td>
</tr>";
}
?>
</table>

<hr>

<h3>Category Summary</h3>

<table border="1" cellpadding="5">
<tr>
<th>Category</th>
<th>Total Products</th>
<th>Average Price</th>
</tr>

<?php
$summary=$conn->query("SELECT category,
COUNT(*) AS total_products,
AVG(price) AS average_price
FROM products
GROUP BY category");

while($r=$summary->fetch_assoc()){
echo "<tr>
<td>{$r['category']}</td>
<td>{$r['total_products']}</td>
<td>".number_format($r['average_price'],2)."</td>
</tr>";
}
?>
</table>

</body>
</html>