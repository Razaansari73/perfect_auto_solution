<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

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
      background: url('https://cdn1.expresscomputer.in/wp-content/uploads/2023/01/09194651/EC_Digital_Research_Growth_750.jpg') center center;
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

    .strength-meter {
      height: 8px;
      width: 100%;
      background: #444;
      border-radius: 8px;
      margin-top: 6px;
      overflow: hidden;
    }

    .strength-meter-fill {
      height: 100%;
      width: 0%;
      background: red;
      transition: width 0.3s ease, background-color 0.3s ease;
      border-radius: 8px;
    }

    .strength-text {
      margin-top: 8px;
      font-size: 14px;
      color: #ccc;
      font-weight: 600;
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
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column-reverse;
      }

      .side-image {
        height: 200px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="side-image"></div>
  <div class="form-box">
    <h2>PERFECT MANAGEMENT</h2>
    <form action="<?= base_url('auth/save_user') ?>" method="POST" novalidate>
      <div class="input-box">
        <label>Full Name</label>
        <input type="text" name="name" required placeholder="Enter your name" />
      </div>
      <div class="input-box">
        <label>Email</label>
        <input type="email" name="email" required placeholder="Enter your email" />
      </div>
      <div class="input-box">
        <label>Password</label>
        <div class="password-wrapper">
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="Create password"
            autocomplete="new-password"
          />
          <span onclick="togglePassword()" id="toggleIcon">👁️</span>
        </div>
        <div class="strength-meter">
          <div class="strength-meter-fill" id="strengthFill"></div>
        </div>
        <div class="strength-text" id="strengthText">Password strength: </div>
      </div>
      <button type="submit" class="login-btn">Register</button>
      <div class="register">
        Already have an account? <a href="<?= base_url('auth/login') ?>">Login here</a>
      </div>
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

  const passwordInput = document.getElementById("password");
  const strengthFill = document.getElementById("strengthFill");
  const strengthText = document.getElementById("strengthText");

  passwordInput.addEventListener("input", function () {
    const val = passwordInput.value;
    let strength = 0;

    if (val.length >= 8) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[a-z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[\W]/.test(val)) strength++;

    switch (strength) {
      case 0:
      case 1:
        strengthFill.style.width = "20%";
        strengthFill.style.backgroundColor = "red";
        strengthText.textContent = "Password strength: Very Weak";
        break;
      case 2:
        strengthFill.style.width = "40%";
        strengthFill.style.backgroundColor = "orange";
        strengthText.textContent = "Password strength: Weak";
        break;
      case 3:
        strengthFill.style.width = "60%";
        strengthFill.style.backgroundColor = "yellow";
        strengthText.textContent = "Password strength: Medium";
        break;
      case 4:
        strengthFill.style.width = "80%";
        strengthFill.style.backgroundColor = "#9acd32";
        strengthText.textContent = "Password strength: Strong";
        break;
      case 5:
        strengthFill.style.width = "100%";
        strengthFill.style.backgroundColor = "limegreen";
        strengthText.textContent = "Password strength: Very Strong";
        break;
    }
  });
</script>

</body>
</html>
