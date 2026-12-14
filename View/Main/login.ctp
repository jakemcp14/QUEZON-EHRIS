<!DOCTYPE html>
<html>

<head>
  <title>Login >> QUEZON - Human Resource Information System - Copyright 2025</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/login.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/enterprise.css">
  <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript" src="<?php echo $this->base ?>/assets/js/svg-icon.js"></script>
  <link rel="icon" href="<?php echo $this->base ?>/assets/img/logo_url.png">

  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      min-height: 100vh;
      background: url('<?php echo $this->base ?>/assets/img/bg.jpg') center/cover no-repeat;
      position: relative;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: linear-gradient(120deg, rgba(18,41,107,0.92) 0%, rgba(27,63,148,0.62) 55%, rgba(18,41,107,0.42) 100%);
      z-index: 0;
    }

    .login-shell {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 50px 20px 90px;
    }

    /* Brand row - pinned near the top */
    .brand-row {
      display: flex;
      align-items: center;
      gap: 18px;
      margin-bottom: 60px;
    }

    .brand-row img {
      height: 170px;
      width: auto;
      filter: drop-shadow(0 2px 6px rgba(0,0,0,0.4));
    }

    .brand-divider {
      width: 2px;
      height: 50px;
      background: rgba(255,255,255,0.35);
    }

    .brand-text .eyebrow {
      color: rgba(255,255,255,0.75);
      font-size: 18px;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin: 0 0 4px;
    }

    .brand-text h1 {
      color: #fff;
      font-family: 'Times New Roman', serif;
      font-size: 75px;
      margin: 0;
      line-height: 1.1;
    }

    .brand-text p {
      color: rgba(255,255,255,0.75);
      font-size: 30px;
      margin: 6px 0 0;
      font-family: 'Times New Roman', serif;
    }
    /* Card - wider, semi-transparent, with a blur so text stays legible */
    .login-content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
    }

    .login-card {
      width: 100%;
      max-width: 540px;
      background: rgba(255,255,255,0.55);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255,255,255,0.4);
      border-radius: 16px;
      padding: 40px 44px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.45);
    }

    .login-card h3 {
      font-family: 'Times New Roman', serif;
      font-size: 30px;
      margin: 0 0 4px;
      color: #1f2a24;
      text-align: center;
    }

    .login-card .subtitle {
      font-size: 16px;
      color: #3a3a3a;
      margin: 0 0 28px;
      text-align: center;
    }

    .field-group {
      margin-bottom: 20px;
    }

    .field-group label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1px;
      color: #2c2c2c;
      margin-bottom: 6px;
      text-transform: uppercase;
    }

    .input-group {
      border: 1px solid rgba(255,255,255,0.6);
      background: rgba(255,255,255,0.55);
      border-radius: 8px;
      overflow: hidden;
      transition: border-color .15s ease, box-shadow .15s ease;
    }

    .input-group:focus-within {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(27,63,148,0.16);
    }

    .input-group .input-group-addon {
      background: rgba(255,255,255,0.4);
      border: none;
      color: #4a4a4a;
    }

    .input-group .form-control.input-form {
      border: none;
      box-shadow: none;
      height: 46px;
      background: transparent;
      color: #1f2a24;
    }

    .input-group .form-control.input-form::placeholder {
      color: #5a5a5a;
    }

    .input-group .form-control.input-form:focus {
      box-shadow: none;
      background: rgba(255,255,255,0.4);
    }

    .btn-signin {
      width: 100%;
      background: #3f5bb8;
      border: none;
      color: #fff;
      font-weight: 700;
      letter-spacing: 1px;
      padding: 13px 0;
      border-radius: 8px;
      transition: background .15s ease;
    }

    .btn-signin:hover {
      background: #324496;
      color: #fff;
    }

    .forgot-link {
      display: block;
      text-align: center;
      margin-top: 16px;
      font-size: 13px;
      color: #262c79;
      font-weight: 600;
      text-decoration: none;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    /* Footer */
    .site-footer {
      position: fixed;
      left: 0; right: 0; bottom: 0;
      z-index: 2;
      color: #fff;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      padding: 10px 15px;
      background: rgba(0,0,0,0.35);
      backdrop-filter: blur(4px);
    }

    .site-footer img { height: 48px; width: auto; }
    .site-footer a { color: #fff; }

    @media (max-width: 480px) {
      .brand-row { flex-wrap: wrap; justify-content: center; text-align: center; }
      .brand-divider { display: none; }
      .brand-text h1 { font-size: 30px; }
      .login-card { padding: 30px 24px; }
    }
  </style>
</head>

<body>

  <div class="login-shell">

    <div class="brand-row">
      <img src="<?php echo $this->base ?>/assets/img/quezonlogo.png" alt="Logo">
      <div class="brand-divider"></div>
      <div class="brand-text">
        <h1>QUEZON &mdash; HRIS</h1>
        <!-- <p>Human Resource Information System</p> -->
        <p>HUMAN RESOURCE INFORMATION SYSTEM</p>
      </div>
    </div>

    <div class="login-content">
      <div class="login-card">
        <h3>Sign In</h3>
        <p class="subtitle">Enter your credentials to access your account</p>

        <?php echo $this->Form->create('User', array('url' => array('controller' => 'main', 'action' => 'login'), 'class' => '', 'id' => '', 'inputDefaults' => array('label' => false, 'div' => false, 'class' => 'form-control'))) ?>

        <div class="field-group">
          <label for="UserUsername">Username</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-user"></i></span>
            <?php echo $this->Form->input('username', array('required' => true, 'placeholder' => 'Enter username', 'autofocus' => true, 'class' => 'form-control input-form')) ?>
          </div>
        </div>

        <div class="field-group">
          <label for="UserPassword">Password</label>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-key"></i></span>
            <?php echo $this->Form->input('password', array('required' => true, 'placeholder' => 'Enter password', 'class' => 'form-control input-form')) ?>
          </div>
        </div>

        <button class="btn-signin" type="submit">SIGN IN</button>
        <a class="forgot-link" href="forgot-password">Forgot password?</a>

        <?php echo $this->Form->end() ?>
      </div>
    </div>

  </div>

  <div class="site-footer">
    <a href="https://mycreativepanda.com/" target="_blank">
      <img src="<?php echo $this->base ?>/assets/img/MCP%20FOOTER%20LOGO.png" alt="My Creative Panda Logo">
    </a>
    <div style="display:flex; flex-direction:column; justify-content:center; align-items:flex-start; line-height:1.5;">
      <div class="copyright">COPYRIGHT &copy;
        <script>document.write(new Date().getFullYear())</script> | ALL RIGHTS RESERVED
      </div>
      <div class="poweredby">POWERED BY: <a href="https://mycreativepanda.com/" target="_blank">My Creative Panda Inc.</a></div>
    </div>
  </div>

</body>

</html>