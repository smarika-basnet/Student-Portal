<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = $theme === 'dark' ? '#1e1e1e' : '#fff';
$color = $theme === 'dark' ? '#f0f0f0' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">

<h2>Welcome, <?php echo $_SESSION["student_name"]; ?></h2>

<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

<p>This is your student dashboard.</p>

</body>
</html>
