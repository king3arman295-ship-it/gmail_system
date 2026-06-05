<link rel="stylesheet" href="assets/css/style.css">

<style>
.home-wrapper {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background: #f1f3f4;
    text-align: center;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #202124;
    margin-bottom: 10px;
}

.subtitle {
    color: #5f6368;
    font-size: 14px;
    margin-bottom: 25px;
}

.home-card {
    background: white;
    padding: 30px 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    width: 320px;
}

.home-card a {
    display: block;
    text-decoration: none;
    background: #1a73e8;
    color: white;
    padding: 12px;
    border-radius: 4px;
    margin: 10px 0;
    font-size: 14px;
}

.home-card a.secondary {
    background: white;
    color: #1a73e8;
    border: 1px solid #dadce0;
}
</style>

<div class="home-wrapper">

    <div class="logo">Gmail System</div>
    <div class="subtitle">A simple authentication system</div>

    <div class="home-card">

        <a href="auth/login.php">Sign in</a>
        <a class="secondary" href="auth/register.php">Create account</a>

    </div>

</div>