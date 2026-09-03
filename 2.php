<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS user (
    id int auto_increment primary key,
    username varchar(100) unique,
    password varchar(100)
)");

$check = $conn->query("SELECT * FROM user WHERE username='admin'");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO user(username, password) VALUES('admin', 'admin')");
}

if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("username", "", time() - 3600);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['login'])) {
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);
    $sql = "SELECT * FROM user WHERE username='$u' AND password='$p'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $_SESSION['username'] = $u;
        setcookie("username", $u, time() + 3600);
        $msg = "<p style='color: green;'>Login Successful!</p>";
    } else {
        $msg = "<p style='color: red;'>Invalid Username or Password!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php Login System</title>
</head>
<body>
    <h2>Php Login System</h2>
    <form method="post">
        Username:
        <input type="text" name="username" value="<?php echo htmlspecialchars($_COOKIE['username'] ?? '', ENT_QUOTES); ?>" required><br><br>
        Password:
        <input type ="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>
    <?php
    echo $msg ?? '';
    if (isset($_SESSION['username'])) {
        echo "<br>";
        echo "<h3>Welcome, " . htmlspecialchars($_SESSION['username']) . "</h3>";
        echo "<p><b>session</b> Active</p>";

        if (isset($_COOKIE['username'])) {
            echo "<p><b>Cookie username:</b> " . htmlspecialchars($_COOKIE['username']) . "</p>";
        }
        echo '<a href="?logout=1">Logout</a>';
    }
    $conn->close();
    ?>
</body>
</html>
    
