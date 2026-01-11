<?php
// -----------------------------
// VISION BLE SCANNER - check.php
// -----------------------------

// Set PHP timezone to Philippine time
date_default_timezone_set('Asia/Manila');
$time = date("Y-m-d H:i:s"); // current PH time

// Database connection
$host = "sql113.byethost18.com";   
$user = "b18_40603494";            
$pass = "visionX";                  
$dbname = "b18_40603494_vision";   

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Connection test
if (!$conn) {
    die("❌ Database Connection Failed: " . mysqli_connect_error());
}

// Check if BLE device name is sent
if(isset($_GET['name'])){
    $name = $_GET['name'];

    // Verify if student exists
    $check = mysqli_query($conn, "SELECT * FROM students WHERE full_name='$name'");
    if(mysqli_num_rows($check) > 0){

        // Update time_in with correct PH time
        $update = mysqli_query($conn, "UPDATE students SET time_in='$time' WHERE full_name='$name'");

        if($update){
            echo "🟢 REGISTERED DEVICE<br>";
            echo "👤 Name: <b>$name</b><br>";
            echo "⏱ Date/Time In: <b>$time</b>";
        } else {
            echo "❌ Failed to update time_in: " . mysqli_error($conn);
        }

    } else {
        echo "🔴 DEVICE NOT FOUND<br>";
        echo "Name Scanned: <b>$name</b>";
    }

} else {
    echo "⚠ No BLE device name received";
}

// Close DB connection
mysqli_close($conn);
?>