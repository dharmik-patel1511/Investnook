<?php
// chat.php

// Retrieve product and investor information from URL parameters
$productId = isset($_GET['productId']) ? $_GET['productId'] : '';
$investorId = isset($_GET['investorId']) ? $_GET['investorId'] : '';

// Check if both productId and investorId are provided
if (!$productId || !$investorId) {
    // Redirect to the home page or display an error message
    header("Location: index.php");
    exit();
}

// Define the path to store chat messages
$chatFilePath = "chats/chat_$productId.txt";

// Check if the chat file exists, create it if not
if (!file_exists($chatFilePath)) {
    file_put_contents($chatFilePath, '');
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize the message
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $message = htmlspecialchars($message);

    // Append the new message to the chat file
    file_put_contents($chatFilePath, "$investorId: $message\n", FILE_APPEND);
}

// Read and display the chat history
$chatHistory = file_get_contents($chatFilePath);

// HTML structure for the chat page
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        #chat-container {
            max-width: 600px;
            margin: 0 auto;
        }

        #chat-history {
            border: 1px solid #ccc;
            padding: 10px;
            height: 300px;
            overflow-y: scroll;
            margin-bottom: 10px;
        }

        #message-form {
            display: flex;
        }

        #message-input {
            flex: 1;
            margin-right: 10px;
        }

            cursor: pointer;
        }
    </style>
</head>

<body>
    <div id="chat-container">
        <h2>Chat for Product <?php echo $productId; ?></h2>
        <div id="chat-history">
            <?php echo nl2br($chatHistory); ?>
        </div>
        <form id="message-form" method="post">
            <input type="text" id="message-input" name="message" placeholder="Type your message" required>
            <button type="submit" id="send-button">Send</button>
        </form>
    </div>
</body>

</html>
