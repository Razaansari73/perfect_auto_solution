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

    /* .input-box input:invalid {
      border: 1px solid #ff6b6b !important;
    } */

    .error-message {
      color: #ff6b6b;
      display: none;
      margin-top: 5px;
      font-size: 14px;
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
      margin-top: 10px;
    }

    .login-btn:hover:not(:disabled) {
      background-color: #5a4ecf;
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .login-btn:disabled {
      background-color: #4a4a6a;
      cursor: not-allowed;
      opacity: 0.7;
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
    <form action="<?= base_url('auth/login') ?>" method="POST" id="loginForm">
    <?php if ($this->session->flashdata('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline" style="color: red;"><?= $this->session->flashdata('success') ?></span>
                <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= $this->session->flashdata('error') ?></span>
                <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" method="POST">
            <div class="rounded-md shadow-sm -space-y-px">
                <div class="input-box">
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" required 
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" 
                           placeholder="Email address">
                </div>
                <div class="input-box">
                   <div class="password-wrapper">
          <input type="password" id="password" name="password" required 
                 placeholder="Enter your password"
                 >
          <span onclick="togglePassword()" id="toggleIcon">👁️</span>
        </div>
                </div>
            </div>

            <div class="input-box">
              <button type="submit" class="login-btn" id="loginBtn">Login</button>
            </div>
<!-- 
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Don't have an account? 
                    <a href="<?= base_url('register') ?>" class="font-medium text-blue-600 hover:text-blue-500">
                        Register here
                    </a>
                </p>
            </div> -->
        </form>
    </div>
    </form>
  </div>
</div>

<script>
  // Toggle password visibility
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

  // Validate email format
  function validateEmail(email) {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailRegex.test(email);
  }

  // Validate password (minimum 8 characters)
  // function validatePassword(password) {
  //   return password.length >= 8;
  // }

  // Validate entire form and enable/disable login button
  // function validateForm() {
  //   const emailInput = document.getElementById('emailInput');
  //   const passwordInput = document.getElementById('password');
  //   const loginBtn = document.getElementById('loginBtn');
  //   const emailError = document.getElementById('emailError');
  //   const passwordError = document.getElementById('passwordError');
    
  //   // Validate email
  //   const isEmailValid = validateEmail(emailInput.value);
  //   if (!isEmailValid && emailInput.value) {
  //     emailError.textContent = 'Please enter a valid email address (e.g., user@example.com)';
  //     emailError.style.display = 'block';
  //     emailInput.style.border = '1px solid #ff6b6b';
  //   } else {
  //     emailError.style.display = 'none';
  //     emailInput.style.border = 'none';
  //   }
    
  //   // Validate password
  //   const isPasswordValid = validatePassword(passwordInput.value);
  //   if (!isPasswordValid && passwordInput.value) {
  //     passwordError.textContent = 'Password must be at least 8 characters';
  //     passwordError.style.display = 'block';
  //     passwordInput.style.border = '1px solid #ff6b6b';
  //   } else {
  //     passwordError.style.display = 'none';
  //     passwordInput.style.border = 'none';
  //   }
    
  //   // Enable/disable login button
  //   loginBtn.disabled = !(isEmailValid && isPasswordValid && emailInput.value && passwordInput.value);
  // }

  // Form submission validation
  // document.getElementById('loginForm').addEventListener('submit', function(e) {
  //   const emailInput = document.getElementById('emailInput');
  //   const passwordInput = document.getElementById('password');
    
  //   if (!validateEmail(emailInput.value) || !validatePassword(passwordInput.value)) {
  //     e.preventDefault();
  //     // validateForm(); // Show error messages
  //   }
  // });

  // Initial validation check
  document.addEventListener('DOMContentLoaded', function() {
    // validateForm();
    
    // Add event listeners for better real-time validation
    document.getElementById('emailInput').addEventListener('blur', validateForm);
    document.getElementById('password').addEventListener('blur', validateForm);
  });
</script>

</body>
</html>