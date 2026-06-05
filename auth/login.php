<?php
session_start();
include "../config/db.php";

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: ../dashboard/index.php");
            exit;

        } else {
            $message = "Wrong password";
        }

    } else {
        $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="gmail-wrapper">

    <div class="gmail-logo">
        <span class="g1">G</span><span class="g2">m</span><span class="g3">a</span><span class="g4">i</span><span class="g5">l</span>
    </div>

    <div class="blue-bar">
        Welcome to Gmail
    </div>

    <div class="gmail-content">

        <div class="gmail-left">

            <h3>A Google approach to email.</h3>

            <ul>
                <li><strong>Search, don't sort.</strong></li>
                <li><strong>Don't throw anything away.</strong></li>
                <li><strong>Keep it all in context.</strong></li>
                <li><strong>No pop-up ads.</strong></li>
            </ul>

        </div>

        <div class="gmail-login-box">

            <h4>Sign in to Gmail</h4>

            <p class="msg"><?php echo $message; ?></p>

            <form method="POST">

                <label>Email Address:</label>
                <input type="email" name="email">

                <label>Password:</label>
                <input type="password" name="password">

                <button type="submit">
                    Sign In
                </button>

            </form>

            <a href="#">Forgot password?</a>

            <hr>

            <a href="register.php">
                Sign up for Gmail
            </a>

        </div>

    </div>

</div>

</body>
</html>