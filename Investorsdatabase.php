<?php
$server = "localhost";
$user = "root";
$pssd = "";
$dbname = "investnook";

$conn = new mysqli($server, $user, $pssd, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['Photo'] = $_POST['p_i'];
    $_SESSION['Name'] = $_POST['i_n'];
    $_SESSION['Phone'] = $_POST['i_p'];
    $_SESSION['Email'] = $_POST['email'];
    $_SESSION['C_Name'] = $_POST['c_n'];
    $_SESSION['GST_Num'] = $_POST['g_n'];
    $_SESSION['Invested_C'] = $_POST['c_i'];
    $_SESSION['Amount'] = $_POST['t_a'];
    $_SESSION['Investing_year'] = $_POST['i_s'];
    $_SESSION['AOI'] = $_POST['aoi'];

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO investor_database (Photo, Name, Phone, Email, C_Name, GST_Num, Invested_C, Amount, Investing_year, AOI) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Check if the prepare statement succeeded
    if ($stmt === false) {
        die("Error in prepare statement: " . $conn->error);
    }
    
    $result = $stmt->bind_param("ssissssiis", $_SESSION['Photo'], $_SESSION['Name'], $_SESSION['Phone'], $_SESSION['Email'], $_SESSION['C_Name'], $_SESSION['GST_Num'], $_SESSION['Invested_C'], $_SESSION['Amount'], $_SESSION['Investing_year'], $_SESSION['AOI']);
    
    // Check if the bind_param succeeded
    if ($result === false) {
        die("Error in bind_param: " . $stmt->error);
    }
    
    $stmt->execute();
    $stmt->close();
    
    echo "<script>
        alert('Data Inserted');
        window.location.href = 'investor_retrive.php';
        </script>";
} else {
    echo "Invalid request.";
}

$conn->close();
?>
