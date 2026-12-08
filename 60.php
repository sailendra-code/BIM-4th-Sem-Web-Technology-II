<?php
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    setcookie("username", "", time() - 3600, "/");
    header("Location: 60.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "12345") {
        $_SESSION['username'] = $username;
        setcookie("username", $username, time() + 3600, "/");
        header("Location: 60.php?page=dashboard");
        exit();
    } else {
        echo "Invalid username or password.";
    }
}

if (isset($_GET['page']) && $_GET['page'] === "dashboard") {
    if (!isset($_SESSION['username'])) {
        header("Location: 60.php");
        exit();
    }
    echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']);
    echo '<br><a href="60.php?logout=1">Logout</a>';
    exit();
}
?>
<form method="post">
    Username:
    <input type="text" name="username" required><br><br>
    Password:
    <input type="password" name="password" required><br><br>
    <input type="submit" name="login" value="Login">
</form>