<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">
    <div><b>Gmail System</b></div>

    <div>
        <a href="/gmail-system/">Home</a>

        <?php if (isset($_SESSION["user_id"])) { ?>
            <a href="/gmail-system/dashboard/index.php">Dashboard</a>
            <a href="/gmail-system/auth/logout.php">Logout</a>
        <?php } else { ?>
            <a href="/gmail-system/auth/login.php">Login</a>
            <a href="/gmail-system/auth/register.php">Register</a>
        <?php } ?>
    </div>
</div>