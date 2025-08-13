<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(270deg, #1e1e2f, #2b2b44, #4b4b6a, #1e1e2f);
      background-size: 800% 800%;
      animation: gradientAnimation 20s ease infinite;
      overflow: hidden;
    }

    @keyframes gradientAnimation {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .container {
      display: flex;
      width: 900px;
      max-width: 95%;
      background-color: rgba(26, 26, 46, 0.85);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }

    .side-image {
      flex: 1;
      background: url('https://media.istockphoto.com/id/1336716297/photo/quality-assurance-and-certification-certified-internet-businesses-and-services-compliance-to.jpg?s=612x612&w=0&k=20&c=wmSh0-qSMUmEOGZpMTaYEDIN1E3eLz79cg4kAfBhAvc=') center center;
      background-size: cover;
      filter: brightness(0.85);
    }

    .form-box {
      flex: 1;
      padding: 40px;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      backdrop-filter: blur(8px);
    }

    .form-box h2 {
      font-size: 28px;
      margin-bottom: 25px;
      text-align: center;
    }

    .input-box {
      margin-bottom: 20px;
    }

    .input-box label {
      display: block;
      margin-bottom: 6px;
      color: #cfcfcf;
      font-weight: 600;
    }

    .input-box input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #2a2a40;
      color: white;
      font-size: 16px;
      outline: none;
      transition: border 0.3s ease;
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      padding-right: 40px;
    }

    .password-wrapper span {
      position: absolute;
      right: 10px;
      top: 12px;
      cursor: pointer;
      color: #bbb;
      user-select: none;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      background-color: #6c5ce7;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 20px;
    }

    .login-btn:hover {
      background-color: #5a4ecf;
    }

    .register {
      text-align: center;
      margin-top: 15px;
    }

    .register a {
      color: #9b89ff;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .register a:hover {
      color: #6c5ce7;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column-reverse;
        width: 95%;
        max-width: 400px;
      }

      .side-image {
        height: 150px;
      }

      .form-box {
        padding: 30px 20px;
      }

      .form-box h2 {
        font-size: 24px;
        margin-bottom: 20px;
      }
    }

    @media (max-width: 480px) {
      .container {
        width: 98%;
        margin: 10px;
      }

      .form-box {
        padding: 25px 15px;
      }

      .form-box h2 {
        font-size: 20px;
        margin-bottom: 15px;
      }

      .input-box input {
        padding: 10px;
        font-size: 14px;
      }

      .login-btn {
        padding: 10px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="side-image"></div>
  <div class="form-box">
    <h2>PERFECT MANAGEMENT</h2>
    
    <?php if($this->session->flashdata('error')): ?>
      <div style="background: rgba(255, 0, 0, 0.1); border: 1px solid #ff0000; color: #ff0000; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
        <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('success')): ?>
      <div style="background: rgba(0, 255, 0, 0.1); border: 1px solid #00ff00; color: #00ff00; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>
    
    <form action="<?= base_url('auth/login') ?>" method="POST" novalidate>
      <div class="input-box">
        <label>Email</label>
        <input type="email" name="email" required placeholder="Enter your email" value="<?= set_value('email') ?>" />
        <?php if(form_error('email')): ?>
          <div style="color: #ff0000; font-size: 12px; margin-top: 5px;"><?= form_error('email') ?></div>
        <?php endif; ?>
      </div>
      <div class="input-box">
        <label>Password</label>
        <div class="password-wrapper">
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="Enter your password"
            autocomplete="current-password"
          />
          <span onclick="togglePassword()" id="toggleIcon">👁️</span>
        </div>
        <?php if(form_error('password')): ?>
          <div style="color: #ff0000; font-size: 12px; margin-top: 5px;"><?= form_error('password') ?></div>
        <?php endif; ?>
      </div>
      <button type="submit" class="login-btn">Login</button>
      <!-- <div class="register">
        Don't have an account? <a href="<?= base_url('auth/register') ?>">Register here</a>
      </div> -->
    </form>
  </div>
</div>

<script>
  function togglePassword() {
    const pass = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");
    if (pass.type === "password") {
      pass.type = "text";
      icon.textContent = "🙈";
    } else {
      pass.type = "password";
      icon.textContent = "👁️";
    }
  }
</script>

</body>
</html>