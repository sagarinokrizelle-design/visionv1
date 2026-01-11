<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>VISION BLE SCANNER</title>
    <style>
        body{
    background:#020024;
    background:linear-gradient(180deg,
        rgba(2, 0, 36, 1) 0%,
        rgba(66, 43, 116, 1) 50%,
        rgba(86, 180, 199, 1) 100%
    );
    background-size:cover;
    background-attachment:fixed;

    color:white;
    font-family:'Poppins', sans-serif;
    text-align:center;
    margin:0;
    padding:25px;
}

/* 🔥 Rounded + Glowing Animated Buttons */
button{
    background:#00eaff;
    color:black;
    padding:14px 22px;
    border:none;
    border-radius:50px;
    font-size:18px;
    font-weight:bold;
    width:90%;
    max-width:380px;
    margin-top:15px;
    cursor:pointer;

    animation:pulse 1.8s infinite ease-in-out;
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* Glow pulse animation */
@keyframes pulse {
    0%   { box-shadow:0 0 6px #00eaff; }
    50%  { box-shadow:0 0 20px #00eaff; }
    100% { box-shadow:0 0 6px #00eaff; }
}
}

/* Mobile responsive button */
button{
    background:#00eaff;
    color:black;
    padding:14px 22px;
    border:none;
    border-radius:50px;
    font-size:17px;
    font-weight:bold;
    width:90%;                  /* full button on phones */
    max-width:400px;
    margin-top:10px;
    cursor:pointer;
}

#result{
    margin-top:25px;
    font-size:18px;
    background:#111;
    padding:20px;
    display:block;
    border-radius:10px;
    width:90%;
    max-width:450px;
    margin-left:auto;
    margin-right:auto;
}

/* Header larger on desktop, medium on mobile */
h2{
    font-size:24px;
}

@media (min-width:600px){
    h2{ font-size:32px; }  /* enlarge text on PC only */
    button{ font-size:18px; padding:16px 30px; }
}
    </style>
</head>
<body>

<h2>🔷 VISION BLE SCANNER</h2>
<p>Click scan and choose a BLE advertiser (from nRF Connect or BLE tag)</p>

<button onclick="scanBLE()">SCAN DEVICE</button>

<a href="viewer.php">

    <button style="background:#ffdb4d; margin-top:20px;">

        📄 VIEW ATTENDANCE RECORDS

    </button>

</a>
<a href="logout.php">
<button style="background:#ff4e4e;padding:10px 20px;border:none;border-radius:6px;">
    🔓 LOGOUT ADMIN
</button>
</a>
<div id="result">Waiting for scan...</div>

<script>
async function scanBLE(){
    try{
        const device = await navigator.bluetooth.requestDevice({
            acceptAllDevices: true
        });

        let name = device.name || "Unknown Device";

        updateDB(name);

    } catch(error){
        document.getElementById("result").innerHTML =
        "❌ Scan Failed or Cancelled<br>"+error;
    }
}

// Sends the scanned device name to check.php and updates the result
function updateDB(name){
    fetch("check.php?name=" + encodeURIComponent(name))
    .then(res => res.text())
    .then(data =>{
        document.getElementById("result").innerHTML = data;

        // Optionally, you can automatically rescan immediately
        // scanBLE();  // Uncomment if you want continuous scanning
    })
    .catch(err => {
        document.getElementById("result").innerHTML =
        "❌ Error connecting to server<br>"+err;
    });
}
</script>

</body>
</html>