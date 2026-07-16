<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type = $_POST['type'];

    // Check if the email already exists
    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        // User with the same email already exists, show an alert
        echo "<script>alert('Account with this email already exists. Please use a different email.'); window.location.href='signup.html';</script>";
    } else {
        // Insert the new user data into the database
        $insertQuery = "INSERT INTO users (name, email, password, user_type) VALUES ('$name', '$email', '$password', '$user_type')";

        if ($conn->query($insertQuery) === TRUE) {
            // Start a session and store relevant user data
            session_start();
            $_SESSION['user_id'] = $conn->insert_id; // Store the user's ID in the session
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['user_type'] = $user_type;

            echo "<script>alert('Registration successful'); window.location.href='login.html';</script>";
        } else {
            echo "Error: " . $insertQuery . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>
