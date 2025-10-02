<?php
include "db11.php";
$message = "";


$conn->query("CREATE TABLE IF NOT EXISTS student_portal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO student_portal (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed);

    if ($stmt->execute()) {
        $message = " Registration successful! <a href='login11.php'>Login here</a>";
    } else {
        $message = " Username already exists!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Student 11</title>
    <style>
        body { background:#f5e6ff; display:flex; justify-content:center; align-items:center; height:100vh; font-family:Arial; }
        .box { background:#ca79e0; color:white; padding:25px; border-radius:12px; width:330px; text-align:center; }
        input { width:90%; padding:10px; margin:8px 0; border-radius:5px; border:none; }
        button { width:95%; padding:10px; background:#8e2f9e; color:white; border:none; border-radius:6px; cursor:pointer; }
        .msg { margin-top:12px; background:white; color:#8e2f9e; padding:6px; border-radius:6px; font-weight:bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2> Register 11</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Register</button>
        </form>
        <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <p>Already registered? <a href="login11.php" style="color:yellow;">Login</a></p>
    </div>
</body>
</html>
