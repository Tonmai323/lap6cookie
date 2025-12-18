<?php
$welcome_message = "กรุณากรอกชื่อของคุณ";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    setcookie("user", $username, time() + (86400 * 30), "/");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_COOKIE['user'])) {
    $welcome_message = "ยินดีต้อนรับ " . $_COOKIE['user'];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ทดสอบ Cookie</title>
</head>
<body>

<h1><?php echo $welcome_message; ?></h1>

<form method="post">
    <input type="text" name="username" required>
    <input type="submit" name="submit" value="บันทึกชื่อ">
</form>

</body>
</html>
