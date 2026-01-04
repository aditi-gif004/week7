<?php
session_start();
include "header.php";

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: <?= $theme === "dark" ? "#1c1c1c" : "#f0f4f8" ?>;
    color: <?= $theme === "dark" ? "#fff" : "#333" ?>;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
}

.dashboard-container {
    max-width: 800px;
    width: 100%;
    background-color: <?= $theme === "dark" ? "#222" : "#fff8f0" ?>;
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
}

.welcome-gif {
    width: 200px;
    border-radius: 12px;
    margin-bottom: 20px;
}

a {
    display: inline-block;
    margin: 10px 15px;
    padding: 10px 20px;
    background-color: <?= $theme === "dark" ? "#444" : "#ffd6e8" ?>;
    color: <?= $theme === "dark" ? "#fff" : "#555" ?>;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s;
}

a:hover {
    background-color: <?= $theme === "dark" ? "#666" : "#ffb3c6" ?>;
    transform: translateY(-2px);
}

small {
    display: block;
    margin-top: 15px;
    color: <?= $theme === "dark" ? "#aaa" : "#999" ?>;
    font-size: 12px;
}
</style>
</head>
<body>

<div class="dashboard-container">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['student_id']) ?>!</h2>

    <img class="welcome-gif" src="https://i.pinimg.com/originals/c2/10/76/c210768f83b1a5ac3c4ee1344c52fa4b.gif" alt="Welcome GIF">

    <a href="preference.php">Change Theme</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>

<?php include "footer.php"; ?>
