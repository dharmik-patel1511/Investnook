<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'];

    // Validate and sanitize user input before storing in the database

    $sql = "INSERT INTO chat_messages (message) VALUES ('$message')";

    if ($con->query($sql) === TRUE) {
        echo "Message saved successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}

$con->close();
?>
