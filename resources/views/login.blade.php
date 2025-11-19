<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>

  <!-- Font Awesome -->
 <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #bbdefb, #90caf9); /* BIRU */
    }

    .login-box {
      width: 350px;
      padding: 2rem;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(15px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      text-align: center;
    }

    .login-box h2 {
      margin-bottom: 1.5rem;
      color: #0d47a1; /* Biru gelap */
    }

    .input-box {
      position: relative;
      margin-bottom: 1rem;
    }

    .input-box input {
      width: 100%;
      padding: 12px 40px 12px 40px;
      border: none;
      border-radius: 8px;
      outline: none;
      font-size: 14px;
    }

    .input-box i {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: #0d47a1;
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      font-size: 14px;
      color: #0d47a1;
    }

    .options a {
      text-decoration: none;
      color: #1565c0;
      font-style: italic;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 30px;
      background: #1976d2;   /* BIRU */
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #63a4ff;   /* HOVER BIRU MUDA */
    }
  </style>
</head>

<body>
  <div class="login-box">
    <h2>Login</h2>

    <form action="{{ route('login') }}" method="POST">
      @csrf

      <div class="input-box">
        <i class="fa fa-user"></i>
        <input type="email" id="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-box">
        <i class="fa fa-lock"></i>
        <input type="password" id="password" name="password" placeholder="Password" required>
      </div>

      <div class="options">
        <label><input type="checkbox"> Remember me</label>
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="login-btn">LOGIN</button>
    </form>

  </div>
</body>
</html>
