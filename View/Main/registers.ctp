<!DOCTYPE html>
<html lang="en">
  <head>
        <title>Login >> DEMO - MCP INC. - Human Resource Information System - Copyright 2021</title>
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
      <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/login.css">
      <link rel="icon" href = "<?php echo $this->base ?>/assets/img/demo-logo.png">
      <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet"/>
<script>
  var base = '<?php echo $base ?>';
  var api  = '<?php echo $api  ?>';
  var tmp  = '<?php echo $tmp  ?>';
</script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
<base href="<?php echo $this->base ?>/">

<!-- <link rel="icon" type="image/png" href="<?php echo $this->base ?>/assets/img/demo-logo.png" />
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/scrollbar/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/angular-loading/loading-bar.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    <script>
      var base = '<?php echo $base ?>';
      var api  = '<?php echo $api  ?>';
      var tmp  = '<?php echo $tmp  ?>';
    </script>
    <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
    <base href="<?php echo $this->base ?>/">
 -->



    </head>

  <body ng-app="ecms" ng-controller="RegisterController">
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
      <h1>Register here</h1>
      <br>
      <form>

            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-user" class="required"></i></span>
                <input type="text" class="form-control" placeholder="EMPLOYEE NUMBER" ng-model="data.Register.employee_num" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control" placeholder="FIRSTNAME" ng-model="data.Register.first_name" data-validation-engine="validate[required]">
            
                <span class="input-group-addon" style="color: black"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control" placeholder="LASTNAME" ng-model="data.Register.last_name" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-envelope-o"></i></span>
                <input type="email" class="form-control" placeholder="EMAIL" ng-model="data.Register.email" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-phone"></i></span>
                <input type="text" class="form-control" placeholder="CONTACT NUMBER" ng-model="data.Register.contact_no" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
                <span class="input-group-addon" style="color: black"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control" placeholder="USERNAME" ng-model="data.Register.username" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-key"></i></span>
              <input type="password" class="form-control" placeholder="PASSWORD" ng-model="data.Register.password" data-validation-engine="validate[required]">
            </div>
            <br>

            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-key"></i></span>
              <input type="password" class="form-control" placeholder="RE-TYPE PASSWORD" ng-model="confirmPassword" data-validation-engine="validate[required]">
            </div>
            <br>
            <button class="btn btn-success pull-right btn-min" ng-click="save()">
                REGISTER
            </button>
      </form>

      <br>
      <br>
      <p class="para-2" style="color: white">
      Already have an account? <a href="/employee_login">Login here</a>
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

<?php echo $this->element('app/angularjs') ?>
<?php echo $this->element('app/scripts') ?>
<?php echo $this->element('app/controllers') ?>

<script>

  app.controller('RegisterController', function($scope, Registers, $routeParams, Select) {

    $('#form').validationEngine('attach');

    $scope.data = {

      Register: {}

    };

    $scope.save = function () {

      valid = $("#form").validationEngine('validate');

      if (valid) {

        if ($scope.data.Register.password != $scope.confirmPassword) {

          $.gritter.add({

            title: 'Warning!',

            text:  'Password does not match.',

          });

        } else {

          Registers.save($scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:   e.msg

              });

              window.location = '#/registers';

            } else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

            }

          });

        }

      }

    }

  });

</script>

<style type="text/css">
  body {
  /*background-color: #344a72;*/
  font-family: "Roboto", sans-serif;
}
  

.signup-box {
  width: 500px;
  height: 550px;
  margin: auto;
  background: rgba(0, 0, 0, 0.5);
  border-radius: 3px;
  color: white;
  border-radius: 30px;

}

.login-box {
  width: 360px;
  height: 280px;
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
  height: 40px;
  padding: 25px;
  border: none;
  /*border: 1px solid gray;*/
  border-radius: 5px;
  outline: none;
  color: black; 
}
input[type="button"] {
  width: 155px;
  height: 35px;
  margin-top: 30px;
  margin-left: 66%;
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
  color: #49c1a2;
}

input[type="button"]:hover
{
    cursor: pointer;
    background: #39dc79;
    color: #000;
}

</style>