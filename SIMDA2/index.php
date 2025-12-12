<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMDA</title>
    <link rel="stylesheet" href="style_login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <img src="assets/logodispora.png" alt="Logo" class="logo">
            <h2>SIMDA</h2>
            <p>Sistem Informasi Manajemen Data</p>
            
            <!-- Form Login -->
            <form action="login.php" method="POST">
                <input type="text" name="username" placeholder="User Name" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
