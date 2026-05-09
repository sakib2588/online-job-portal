<?php
// controllers/process_login.php
// Validates hardcoded credentials, sets session + optional cookie.

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]) ? true : false;

    // Hardcoded credentials as required by the spec
    $validUser = "recruiter";
    $validPass = "job123";

    if ($username == $validUser && $password == $validPass) {

        // Save into session under key 'user' (per spec)
        $_SESSION["user"] = $username;

        // Set a one-week cookie only when "Remember Me" is ticked
        if ($remember) {
            setcookie("job_user", $username, time() + (7 * 24 * 60 * 60), "/");
        }

        // Redirect to dashboard after successful login
        header("Location: ../views/dashboard.php");
        exit;

    } else {
        // Wrong credentials -> back to login with error flag
        header("Location: ../views/login.php?error=1");
        exit;
    }

}
else {
    // Non-POST hit -> back to login form
    header("Location: ../views/login.php");
    exit;
}
?>
