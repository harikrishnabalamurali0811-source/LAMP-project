<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------- LAMP STACK DEMO PAGE ----------

// DATABASE CONFIGURATION
$servername = "localhost";
$username = "root";
$password = "MyNewPass123!"; // ← enter your MySQL root password if any
$dbname = "EMP_details";

// ---------- CREATE DATABASE IF NOT EXISTS ----------
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
// 2. Handle form submission (Insert new user)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $roll_no = $_POST['roll_no'];
    $role =$_POST['role'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];

    $sql = "INSERT INTO users (name, email, roll_no, role, phone, location)
            VALUES ('$name', '$email', '$roll_no', '$role', '$phone', '$location')";
    $conn->query($sql);
}
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// ---------- CREATE TABLE IF NOT EXISTS ----------
$tableSql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20),
    name VARCHAR(100),
    email VARCHAR(100),
    location VARCHAR(100),
    phone VARCHAR(20),
    role VARCHAR(100)
)";
$conn->query($tableSql);

// ---------- INSERT SAMPLE DATA ----------
$resultCheck = $conn->query("SELECT COUNT(*) as count FROM users");
$rowCheck = $resultCheck->fetch_assoc();
if ($rowCheck['count'] == 0){
	$conn->query("INSERT INTO users (name, email, roll_no, role, location, phone) VALUES
    ('Vinoth', 'vinoth@gmail.com', '101', 'Manager', 'Chennai', '5463891645'),	
    ('Hari', 'hari@yahoo.com', '102', 'Testing', 'Chennai', '6573919341'),
    ('John Doe', 'john@google.com', '103', 'Developer', 'Bangalore', '8673519325'),
    ('Krishna', 'krishna@google.com', '104', 'Linux', 'Kovai', '6758235413'),
    ('Bala', 'bala@google.com', '105', 'DevopsEngineer', 'Chennai', '8756341678'),	
    ('Raghul', 'raghul@google.com', '106', 'HR', 'Indore', '9754732693')   	
    ;");
}

// ---------- FETCH AND DISPLAY DATA ----------
$result = $conn->query("SELECT * FROM users");

echo "<!DOCTYPE html>
<html>
<head>
<title>LAMP Project </title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; margin:40px; }
h1 { color:#007bff; }
table { border-collapse: collapse; width: 50%; margin-top:20px; }
th, td { border: 1px solid #ccc; padding:8px; text-align:left; }
th { background:#007bff; color:#fff; }
</style>
</head>
<body>
<h1>✅ LAMP Stack Working Successfully</h1>
<p>Connected to MySQL database: <b>$dbname</b></p>
<h3>User Records:</h3>
<table>
<tr><th>ID</th><th>Roll No</th><th>Name</th><th>Email</th><th>Role</th><th>location</th><th>Phone</th></tr>
";

// Display rows
while ($row = $result->fetch_assoc()) {
echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['roll_no']}</td>
	<td>{$row['name']}</td>
	<td>{$row['email']}</td>
	<td>{$row['role']}</td>
	<td>{$row['location']}</td>
	<td>{$row['phone']}</td>
      </tr>";
}

echo "</table>
</body>
</html>";

$conn->close();
?>
