<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
    background:##020024;
    background:linear-gradient(90deg, rgba(2, 0, 36, 1) 0%, rgba(66, 43, 116, 1) 50%, rgba(86, 180, 199, 1) 100%);
    background-size:cover;
    background-attachment: fixed;color:white;font-family:Arial;text-align:center;margin-top:100px;
}
input{
    padding:12px;width:200px;margin:5px;border-radius:6px;border:none;
}
button{
    padding:12px 25px;background:#00eaff;border:none;border-radius:6px;font-weight:bold;
}
</style>
</head>
<body>

<h2>🔐 ADMIN LOGIN</h2>

<form action="auth.php" method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">LOGIN</button>
</form>

</body>
<a href="viewer.php">

    <button style="background:#ffdb4d; margin-top:20px;">

        📄 VIEW ATTENDANCE RECORDS

    </button>

</a>
</html>