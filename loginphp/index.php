<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="index.css"> 
</head>
<body>
    <div class="login-container">
        <h2>TIRVEDI SHARMA</h2>
        <form action="home.php" method="post">
            <div class="input-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="userpass" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>