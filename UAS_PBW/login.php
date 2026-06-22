<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Warung gnuraW</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #fafafa; }
    .login-box {
      max-width: 400px; margin: 50px auto; background: white;
      padding: 20px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    input { width: 100%; padding: 10px; margin: 10px 0; }
    button { background: #ff7b00; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; }
    button:hover { background: #e86f00; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2 style="text-align:center;">Login Admin</h2>
    <form action="proses_login.php" method="post">
      <label for="username">Username:</label>
      <input type="text" name="username" required>
      
      <label for="password">Password:</label>
      <input type="password" name="password" required>
      
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
