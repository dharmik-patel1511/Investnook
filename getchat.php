<?php
include 'connection.php';

$sql = "SELECT message FROM chat_messages ORDER BY id DESC LIMIT 10";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p><strong>Previous:</strong> " . $row["message"] . "</p>";
    }
} else {
    echo "<p>No previous messages.</p>";
}

$con->close();
?>
