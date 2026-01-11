<?php
date_default_timezone_set('Asia/Manila');

$host = "sql113.byethost18.com";
$user = "b18_40603494";
$pass = "visionX";
$dbname = "b18_40603494_vision";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) die("DB Connection Failed: " . mysqli_connect_error());

// Get all records, sorted by date and time
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY time_in DESC");

// Organize records by date
$records_by_date = [];
while($row = mysqli_fetch_assoc($result)){
    $date = date('F d, Y', strtotime($row['time_in']));
    $records_by_date[$date][] = $row;
}

$today = date('F d, Y');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Folder-Like Student History</title>
    <style>
        body { background:#0a0a0a; color:white; font-family: Arial, sans-serif; padding:20px; }
        .container { max-width:900px; margin:auto; }
        h2 { text-align:center; margin-bottom:20px; }
        .folder { cursor:pointer; padding:10px; background:#00eaff; color:black; margin-top:5px; border-radius:4px; }
        .folder:hover { background:#00c4d6; }
        .folder.active { background:#00c4d6; }
        .records { display:none; padding-left:20px; margin-bottom:10px; }
        .record { padding:5px; border-bottom:1px solid #333; }
        .today-folder { background:#0a5 !important; color:black; }
    </style>
    <script>
        function toggleFolder(id) {
            var folder = document.getElementById('folder-'+id);
            var records = document.getElementById('records-'+id);
            if(records.style.display === 'block'){
                records.style.display = 'none';
                folder.classList.remove('active');
            } else {
                records.style.display = 'block';
                folder.classList.add('active');
            }
        }
    </script>
</head>
<body>
<div class="container">
    <h2>📂 Student History (Folder-Like)</h2>

    <?php $i=0; foreach($records_by_date as $date => $records): $i++; ?>
        <div class="folder <?php echo ($date==$today)?'today-folder':''; ?>" id="folder-<?php echo $i; ?>" onclick="toggleFolder('<?php echo $i; ?>')">
            <?php echo $date; ?> ↓
        </div>
        <div class="records" id="records-<?php echo $i; ?>">
            <?php foreach($records as $r): ?>
                <div class="record">
                    <?php echo $r['full_name'] . ' – ' . date('H:i:s', strtotime($r['time_in'])); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

</div>
</body>
</html>

<?php mysqli_close($conn); ?>