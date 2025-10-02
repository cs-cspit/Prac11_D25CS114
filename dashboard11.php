<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login11.php?msg=Please login first!");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard 11</title>
    <style>
        body { background:#fff0ff; display:flex; justify-content:center; align-items:center; height:100vh; font-family:Arial; }
        .box { background:#ca79e0; color:white; padding:30px; border-radius:12px; width:350px; text-align:center; }
        a { display:inline-block; margin-top:12px; padding:8px 14px; background:#8e2f9e; border-radius:6px; color:white; text-decoration:none; }
    </style>
</head>
<body>
    <div class="box">
        <h2> Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>This is your student dashboard 11.</p>
        <a href="logout11.php"> Logout</a>
    </div>
</body>
</html>
