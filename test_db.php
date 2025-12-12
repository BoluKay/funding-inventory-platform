<?php
// 1. Try connecting to MySQL WITHOUT picking a database yet
$host = "127.0.0.1";
$user = "root";
$pass = "";
$port = 3306;

$conn = new mysqli($host, $user, $pass, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h3>Connected to MySQL successfully.</h3>";

// 2. Show what databases this PHP connection can see
echo "<p>Databases visible to PHP:</p><ul>";
$result = $conn->query("SHOW DATABASES");
if ($result) {
    while ($row = $result->fetch_row()) {
        echo "<li>" . htmlspecialchars($row[0]) . "</li>";
    }
    $result->free();
} else {
    echo "<li>SHOW DATABASES failed: " . $conn->error . "</li>";
}
echo "</ul>";

// 3. Now try selecting funding_inventory
if ($conn->select_db("funding_inventory")) {
    echo "<p style='color: green;'><strong>Successfully selected database funding_inventory ✅</strong></p>";
} else {
    echo "<p style='color: red;'><strong>Failed to select funding_inventory ❌</strong><br>";
    echo "Error: " . $conn->error . "</p>";
}

$conn->close();
?>
