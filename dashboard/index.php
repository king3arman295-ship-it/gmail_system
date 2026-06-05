
<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

/* Get logged-in user data */
$userId = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<style>
* {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

/* TOP BAR */
.topbar {
    height: 60px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    border-bottom: 1px solid #dadce0;
}

.logo {
    font-size: 20px;
    font-weight: bold;
    color: #202124;
}

.logout {
    background: #1a73e8;
    color: white;
    padding: 8px 14px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
}

/* MAIN LAYOUT */
.wrapper {
    display: flex;
    height: calc(100vh - 60px);
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #f1f3f4;
    padding: 20px;
}

.sidebar h3 {
    font-size: 14px;
    color: #5f6368;
    margin-bottom: 10px;
}

.menu {
    margin-top: 20px;
}

.menu div {
    padding: 10px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    color: #202124;
}

.menu div:hover {
    background: #e8eaed;
}

/* CONTENT */
.content {
    flex: 1;
    background: #ffffff;
    padding: 30px;
}

.card {
    max-width: 600px;
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
    text-align: center;
}

.profile-pic {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #1a73e8;
    margin-bottom: 15px;
}

.card h2 {
    color: #202124;
    margin-bottom: 10px;
}

.info {
    color: #5f6368;
    font-size: 14px;
    margin: 5px 0;
}


@media (max-width: 768px) {
    .sidebar {
        display: none;
    }
}
</style>

<div class="topbar">
    <div class="logo">Gmail</div>
    <a class="logout" href="../auth/logout.php">Logout</a>
</div>

<div class="wrapper">

    <div class="sidebar">
        <h3>Menu</h3>

        <div class="menu">
            <div>📩 Dashboard</div>
            <div>👤 Profile</div>
            <div>⚙ Settings</div>
        </div>
    </div>

    <div class="content">

        <div class="card">

            <img
                class="profile-pic"
                src="../uploads/<?php echo $user['profile_pic']; ?>"
                alt=""
            >

            <h2>
                Welcome,
                <?php echo htmlspecialchars($user['name']); ?> 👋
            </h2>

            <p class="info">
                <b>Email:</b>
                <?php echo htmlspecialchars($user['email']); ?>
            </p>

            <p class="info">
                Status: Active User
            </p>

        </div>

    </div>

</div>

