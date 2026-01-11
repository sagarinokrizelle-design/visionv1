<?php
// -----------------------------
// VISION BLE DATA VIEWER
// -----------------------------

// Set PHP timezone to Philippine time
date_default_timezone_set('Asia/Manila');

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

// Fetch all students
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY time_in DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>VISION BLE - Student Log</title>
    <style>
        body {
            background:#0a0a0a;
            color:white;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            text-align:center;
            margin-bottom:30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background:#111;
        }
        th, td {
            padding:12px;
            text-align:left;
            border-bottom:1px solid #333;
        }
        th {
            background:#00eaff;
            color:black;
        }
        tr:hover {
            background:#222;
        }
        .container {
            max-width:900px;
            margin:auto;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📋 Student Attendance Log</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Date / Time In</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['full_name']."</td>";
                echo "<td>".$row['time_in']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No records found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>

<?php
// Close DB connection
mysqli_close($conn);
?>