<?php
session_start();

$timeout = 60;

// Handle logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: 61.php");
    exit();
}

// Handle login submission
if (isset($_POST['login'])) {
    if ($_POST['username'] === "admin" && $_POST['password'] === "12345") {
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['last_activity'] = time();
        header("Location: 61.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}

// If logged in, check 60-second inactivity timeout and show dashboard
if (isset($_SESSION['username'])) {
    if (isset($_SESSION['last_activity'])) {
        $inactive = time() - $_SESSION['last_activity'];
        if ($inactive > $timeout) {
            session_unset();
            session_destroy();
            header("Location: 61.php?expired=1");
            exit();
        }
    }

    $_SESSION['last_activity'] = time();
    echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']);
    echo "<br>Session is active.";
    echo '<br><a href="61.php?logout=1">Logout</a>';
    exit();
}

if (isset($_GET['expired'])) {
    echo "Session expired after 60 seconds of inactivity.<br><br>";
}
if (isset($error)) {
    echo $error . "<br><br>";
}
?>
<form method="post">
    Username:
    <input type="text" name="username" required><br><br>
    Password:
    <input type="password" name="password" required><br><br>
    <input type="submit" name="login" value="Login">
</form>