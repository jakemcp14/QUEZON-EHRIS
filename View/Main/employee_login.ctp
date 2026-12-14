<!DOCTYPE html>
 <html lang="en">
  <head>
    <title>Login >> DEMO - MCP INC. - Human Resource Information System - Copyright 2021</title>
<!--  <script>
        var base = '<?php echo $base ?>';
        var api  = '<?php echo $api  ?>';
        var tmp  = '<?php echo $tmp  ?>';
      </script> -->
      <style type="text/css">
            body {
            /*background-color: #344a72;*/
            font-family: "Roboto", sans-serif;
            }
            .signup-box {
              width: 500px;
              height: 400px;
              margin: auto;
              background: rgba(0, 0, 0, 0.5);
              border-radius: 3px;
              color: white;
              border-radius: 30px;

            }

            .login-box {
              width: 360px;
              height: 300px;
              margin: auto;
              border-radius: 3px;
              background-color: white;
            }

            h1 {
              text-align: center;
              padding-top: 15px;
            }

            h4 {
              text-align: center;
            }

            form {
              width: 457px;
              margin-left: 20px;
            }

            form label {
              display: flex;
              margin-top: 20px;
              font-size: 18px;
            }

            form input {
              width: 100%;
              height: 80px;
              padding: 25px;
              border: none;
              border-radius: 5px;
              outline: none;
              color: black; 
            }
            input[type="button"] {
              width: 155px;
              height: 35px;
              margin-top: 30px;
              margin-left: 50%;
              border: none;
              background-color: #49c1a2;
              color: white;
              font-size: 15px;
              padding: 5px;
              
            }
            p {
              text-align: center;
              padding-top: 20px;
              font-size: 15px;
            }
            .para-2 {
              text-align: center;
              color: black;
              font-size: 17px;
              margin-top: -10px;

            }
            .para-2 a {
              color: #fff;
              float: left;
            }

            input[type="button"]:hover
            {
                cursor: pointer;
                background: #39dc79;
                color: #000;
            }
      </style>

    <head>
      <title>Login >> DEMO - MCP INC. - Human Resource Information System - Copyright 2021</title>
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/login.css">
      <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
      <script type="text/javascript" src="<?php echo $this->base ?>/assets/js/svg-icon.js"></script>
      <link rel="icon" href = "<?php echo $this->base ?>/assets/img/demo-logo.png">
    </head>

  <body ng-app="ecms" ng-controller="EmployeeloginController">
      <section id="login">
        <div class="col-md-3 col-md-offset-3" style="padding-top:20px;">
            <img src="<?php echo $this->base ?>/assets/img/ecms-demo-login.png" width="100%" style="float:left;margin-left:0;"> 
            <div class="clearfix"></div>
        </div>
        <header>
          <h1 style="font-size:75px; margin-top: 1%; text-align: left;"><font face="Times New Roman">eHRIS - Demo</font></h1>
          <p style="text-align: left;"><font face="Times New Roman">Electronic Human Resource Information System</font></p>
        </header>
        <div class="clearfix"></div>
      </section>

    <div class="signup-box">
      <h1>Self Service Login</h1>

      <br>
          <?php echo $this->Form->create('Register', array('url'=>array('controller'=>'main', 'action'=>'employee_login'), 'class'=>'', 'id'=>'', 'inputDefaults'=>array('label'=>false, 'div'=>false, 'class'=>'form-control' ))) ?>
            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-user"></i></span>
                <?php echo $this->Form->input('username', array('required'=>true, 'placeholder'=>'Username', 'autofocus'=>true, 'class'=>'form-control input-form')) ?>
                <!-- <input type="text" class="form-control" placeholder="USERNAME" ng-model="data.login.username" data-validation-engine="validate[required]"> -->
            </div>
              <br>
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-key"></i></span>
                <?php echo $this->Form->input('password', array('required'=>true, 'placeholder'=>'Password', 'class'=>'form-control input-form')) ?>
                <!-- <input type="password" class="form-control" placeholder="PASSWORD" ng-model="data.login.password" data-validation-engine="validate[required]"> -->
            </div><br>
            <button class="btn btn-success pull-right btn-min">
                SIGN IN
            </button>
            <?php echo $this->Form->end() ?>

            <p class="para-2" style="color: white; margin-left: 20px">
              <a href="/password_request">Forgot Password?</a>
            </p>
            <br><br><br>
            <p class="" style="color: white">
              Dont have an account? <a href="/registers">Register here</a>
            </p>
    </div>
  </body>
 </html>

      <div style="  color: #FFF;
        font-size:12px;
        width: 100%;
        position:fixed;
        margin-top:130px;

        bottom: 0px;
        padding: 0px;
        background: rgba(0,0,0,0.15);
      ">
            <div class="copyright">COPYRIGHT &copy 2021 | ALL RIGHTS RESERVED</div>
            <div class="poweredby">POWERED BY: <a href="http://mycreativepanda.com"> MY CREATIVE PANDA</a></div>
        </div>