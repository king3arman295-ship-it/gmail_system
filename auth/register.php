
<?php
include "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    /* Profile Picture Upload */
    $profilePic = "default.png";

    if (
        isset($_FILES["profile_pic"]) &&
        $_FILES["profile_pic"]["error"] == 0
    ) {

        $uploadDir = "../uploads/";

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName =
            time() . "_" .
            basename($_FILES["profile_pic"]["name"]);

        $targetFile = $uploadDir . $fileName;

        if (
            move_uploaded_file(
                $_FILES["profile_pic"]["tmp_name"],
                $targetFile
            )
        ) {
            $profilePic = $fileName;
        }
    }

    $stmt = $conn->prepare(
        "INSERT INTO users(name,email,password,profile_pic)
         VALUES(?,?,?,?)"
    );

    $stmt->bind_param(
        "ssss",
        $name,
        $email,
        $password,
        $profilePic
    );

if ($stmt->execute()) {

    header("Location: login.php?registered=1");
    exit();

} else {

    $message = "Error occurred: " . $conn->error;

}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="register-container">

        <div class="register-box">

            <h2>Create an Account</h2>

            <p class="success-msg">
                <?php echo $message; ?>
            </p>

            <form method="POST" enctype="multipart/form-data">

                <label>Full Name</label>
                <input type="text" name="name" required>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Re-enter Password</label>
                <input type="password" name="confirm_password" required>

                <label>Gender</label>
                <select name="gender">
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <label>Phone Number</label>
                <input type="text" name="phone">

                <label>City</label>
                <input type="text" name="city">

                <label>Profile Picture</label>
                <input
                    type="file"
                    name="profile_pic"
                    accept="image/*"
                >

                <button type="submit">
                    Create Account
                </button>

            </form>

            <a class="signin-link" href="login.php">
                Already have an account? Sign in here
            </a>

        </div>

    </div>

</body>

</html>
