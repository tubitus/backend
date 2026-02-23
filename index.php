<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$db_username = "root";
$db_password = "root";
$dbname = "backend";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form_username = isset($_POST['username']) ? $_POST['username'] : '';
    $stiznost = isset($_POST['stiznost']) ? $_POST['stiznost'] : '';

    // Uložení stížnosti do databáze
    $sql = "INSERT INTO formular (username, stiznost) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        $message = "Chyba při přípravě dotazu: " . $conn->error;
    } else {
        $stmt->bind_param("ss", $form_username, $stiznost);
        
        if ($stmt->execute()) {
            $message = "Stížnost byla odeslána.";
        } else {
            $message = "Chyba při odesílání: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>

    </header>
    <main>
        <div>
            <form action="" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="text" name="stiznost" placeholder="Stížnost" required>
                <button type="submit">Send</button>
            </form>
            <?php if ($message): ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <h2>Seznam stížností</h2>
            <?php
            $sql = "SELECT username, stiznost FROM formular ORDER BY id DESC";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    echo "<li><strong>" . htmlspecialchars($row['username']) . ":</strong> " . htmlspecialchars($row['stiznost']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>Žádné stížnosti.</p>";
            }
            ?>
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>
<?php
$conn->close();
?>