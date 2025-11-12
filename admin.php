<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | CodeNova</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="images/logo.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/c0a2bf1066.js" crossorigin="anonymous"></script>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    .admin-login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 2rem;
    }
    
    .admin-login-box {
      background: white;
      padding: 3rem;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 450px;
      animation: slideUp 0.5s ease;
    }
    
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .admin-login-box .logo {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 1.8rem;
      font-weight: 700;
      color: #667eea;
    }
    
    .admin-login-box h1 {
      text-align: center;
      margin-bottom: 0.5rem;
      color: #333;
      font-size: 2rem;
      font-weight: 600;
    }
    
    .admin-login-box p {
      text-align: center;
      color: #666;
      margin-bottom: 2rem;
      font-size: 0.95rem;
    }
    
    .admin-form-group {
      margin-bottom: 1.5rem;
    }
    
    .admin-form-group label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.5rem;
      color: #333;
      font-weight: 500;
      font-size: 0.95rem;
    }
    
    .admin-form-group label i {
      color: #667eea;
    }
    
    .admin-form-group input {
      width: 100%;
      padding: 0.875rem;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s, box-shadow 0.3s;
      font-family: 'Poppins', sans-serif;
    }
    
    .admin-form-group input:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .admin-error {
      background: linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);
      color: #d32f2f;
      padding: 1.25rem 1.5rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      border-left: 4px solid #ff6b6b;
      box-shadow: 0 4px 12px rgba(255, 107, 107, 0.15);
      font-size: 0.95rem;
      display: none;
      align-items: center;
      gap: 0.75rem;
      animation: errorSlideIn 0.4s ease-out;
      position: relative;
      overflow: hidden;
    }
    
    .admin-error::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #ff6b6b 0%, #ee5a52 100%);
    }
    
    .admin-error i {
      font-size: 1.25rem;
      color: #ff6b6b;
      animation: errorIconPulse 2s ease-in-out infinite;
      flex-shrink: 0;
    }
    
    .admin-error span {
      flex: 1;
      font-weight: 500;
      line-height: 1.5;
    }
    
    @keyframes errorSlideIn {
      from {
        opacity: 0;
        transform: translateY(-10px) scale(0.95);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    
    @keyframes errorIconPulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.1);
      }
    }
    
    .admin-error.show {
      display: flex;
    }
    
    .admin-back-link {
      text-align: center;
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid #e0e0e0;
    }
    
    .admin-back-link a {
      color: #667eea;
      text-decoration: none;
      font-size: 0.95rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: color 0.3s;
    }
    
    .admin-back-link a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.875rem 1.5rem;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      font-family: 'Poppins', sans-serif;
      text-decoration: none;
    }

    .btn-large {
      width: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .btn-large:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-large:active {
      transform: translateY(0);
    }
    
    @media (max-width: 768px) {
      .admin-login-container {
        padding: 1rem;
      }

      .admin-login-box {
        padding: 2rem 1.5rem;
      }
      
      .admin-login-box h1 {
        font-size: 1.75rem;
      }

      .admin-login-box .logo {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <!-- LOADING SCREEN -->
  <div id="preloader">
    <div class="loader-wrapper">
      <div class="loader"></div>
      <h2>Loading <span>Admin Login...</span></h2>
    </div>
  </div>

  <div class="admin-login-container">
    <div class="admin-login-box">
      <div class="logo">CodeNova</div>
      <h1>Admin Login</h1>
      <p>Enter your credentials to access the admin dashboard</p>
      
      <?php if (isset($_GET['error'])): ?>
      <div class="admin-error show" id="errorMessage">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span id="errorText"><?php echo htmlspecialchars($_GET['error']); ?></span>
      </div>
      <?php endif; ?>
      
      <form id="loginForm" action="admin-login.php" method="POST">
        <div class="admin-form-group">
          <label for="username">
            <i class="fa-solid fa-user"></i> Username
          </label>
          <input type="text" id="username" name="username" required autofocus placeholder="Enter your username">
        </div>
        
        <div class="admin-form-group">
          <label for="password">
            <i class="fa-solid fa-lock"></i> Password
          </label>
          <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>
        
        <button type="submit" class="btn btn-large">
          <i class="fa-solid fa-sign-in-alt"></i> Login
        </button>
      </form>
      
      <div class="admin-back-link">
        <a href="index.html">
          <i class="fa-solid fa-arrow-left"></i> Back to Website
        </a>
      </div>
    </div>
  </div>

  <script>
    // Preloader fade-out
    window.addEventListener("load", () => {
      const preloader = document.getElementById("preloader");
      setTimeout(() => {
        preloader.classList.add("fade-out");
        setTimeout(() => preloader.remove(), 800);
      }, 400);
    });
  </script>

</body>
</html>
