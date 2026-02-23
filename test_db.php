<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Test pripojeni k databazi</h2>";

$servername = "localhost";
$db_username = "root";
$db_password = ""; // XAMPP ma vychozi prazdne heslo
$dbname = "backend";

// Test 1: Pripojeni k MySQL
echo "<p>1. Pripojeni k MySQL serveru... ";
$conn = new mysqli($servername, $db_username, $db_password);
if ($conn->connect_error) {
    die("<span style='color:red'>CHYBA: " . $conn->connect_error . "</span></p>");
}
echo "<span style='color:green'>OK</span></p>";

// Test 2: Existuje databaze?
echo "<p>2. Databaze '$dbname'... ";
$result = $conn->query("SHOW DATABASES LIKE '$dbname'");
if ($result->num_rows == 0) {
    echo "<span style='color:red'>NEEXISTUJE - vytvarim...</span>";
    $conn->query("CREATE DATABASE $dbname");
}
echo "<span style='color:green'>OK</span></p>";

// Pripojeni k databazi
$conn->select_db($dbname);

// Test 3: Existuje tabulka?
echo "<p>3. Tabulka 'formular'... ";
$result = $conn->query("SHOW TABLES LIKE 'formular'");
if ($result->num_rows == 0) {
    echo "<span style='color:orange'>NEEXISTUJE - vytvarim...</span><br>";
    $sql = "CREATE TABLE formular (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL,
        stiznost TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql)) {
        echo "<span style='color:green'>Tabulka vytvorena!</span>";
    } else {
        echo "<span style='color:red'>Chyba: " . $conn->error . "</span>";
    }
} else {
    echo "<span style='color:green'>OK</span>";
}
echo "</p>";

// Test 4: Struktura tabulky
echo "<p>4. Struktura tabulky:</p>";
$result = $conn->query("DESCRIBE formular");
if ($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
}

echo "<p><br><a href='index.php'>Zpet na formular</a></p>";

$conn->close();
?>
