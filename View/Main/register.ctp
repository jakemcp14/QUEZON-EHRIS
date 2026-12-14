<head>
  <title>Login >> LBP (Land Bank of the Phil.) Insurance Brokerage, Inc. - MCP INC. - Human Resource Information System - Copyright 2022</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/login.css">
  <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
  <script type="text/javascript" src="<?php echo $this->base ?>/assets/js/svg-icon.js"></script>
  <link rel="icon" href = "<?php echo $this->base ?>/assets/img/libi.png">
  <script>
    var base = '<?php echo $base ?>';
    var api  = '<?php echo $api  ?>';
    var tmp  = '<?php echo $tmp  ?>';
  </script>
  <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
</head>
<body ng-app="ecms" ng-controller="RegisterController">
  <div class="form-gap" style="margin-top: 2%;"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-4 col-md-offset-4">
        <div class="panel panel-default">
          <div class="panel-body">
            <div class="text-center">
              <div class="panel-body">
                <form id="form">
                  <div class="login-form-head">
                    <img src="<?php echo $this->base ?>/assets/img/libi.png" width="100%"> 
                    <h4>Sign up</h4>
                    <p><?php echo $this->Global->Settings('lgu_name'); ?></p>
                  </div>
                  <hr>
                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-user color-blue"></i></span>
                      <input ng-model = "data.first_name" class="form-control" placeholder="First Name" type="text" data-validation-engine="validate[required]">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-user color-blue"></i></span>
                      <input ng-model = "data.middle_name" class="form-control" placeholder="Middle Name" type="text">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-user color-blue"></i></span>
                      <input ng-model = "data.last_name" class="form-control" placeholder="Last Name" type="text" data-validation-engine="validate[required]">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-user color-blue"></i></span>
                      <input ng-model = "data.username" class="form-control" placeholder="Username" type="text" data-validation-engine="validate[required]">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-lock color-blue"></i></span>
                      <input ng-model = "data.password" class="form-control" placeholder="Password" type="password" data-validation-engine="validate[required]">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon"><i class="glyphicon glyphicon-lock color-blue"></i></span>
                      <input ng-model = "data.confirmPassword" class="form-control" placeholder="Confirm Password" type="password" data-validation-engine="validate[required]">
                    </div>
                  </div>


                  <div class="submit-btn-area">
                    <button class="btn btn-lg btn-primary btn-block" id="form_submit" type="submit" ng-click = "save();">Submit <i class="ti-arrow-right"></i></button>
                  </div>
                  <div class="form-footer text-center">
                    <p class="text-muted">Already have an account? <a href="login">Log in</a></p>
                  </div> 
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php echo $this->element('angularjs') ?>
  <?php echo $this->element('scripts') ?>
  <?php echo $this->fetch('extrajs') ?>
  
</body>

<style type="text/css">
  .login-form-head {
    text-align: center;
    /*padding-top: 50px;*/
    /*padding-bottom: 20px;*/
  }
  .login-form-head h4 {
    letter-spacing: 0;
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 7px;
    color: black;
  }
  .login-form-head p {
    color: black;
    font-size: 16px;
    line-height: 22px;
  }
  .form-footer p{
    margin-top: 15px;
    margin-bottom: -15px;
  }
  .form-footer a {
    margin-left: 5px;
  }
</style>

<script type="text/javascript">

  app.controller('RegisterController', function($scope, $timeout,Register, Select) {

    $('#form').validationEngine('attach');

    // Select.get({code: 'selection-process'}, function(e) {

    //   $scope.selectionProcess = e.data;

    // });

    $scope.data = {};

    $scope.save = function() {

      valid = $("#form").validationEngine('validate');

      if (valid) {

        bootbox.confirm('Are you sure you want to register ?', function (c) {

          if (c) {

            if ($scope.data.password != $scope.data.confirmPassword) {

              $.gritter.add({

                title: 'Warning!',

                text:  'Password does not match.',

              });

            }else{

              Register.save($scope.data, function(e) {

                if (e.ok) {

                  $.gritter.add({

                    title: 'Successful!',

                    text:  e.msg,

                  });

                  setTimeout(function(){

                    window.location = 'login';

                  },750)

                }else{

                  $.gritter.add({

                    title: 'Warning!',

                    text:  e.msg,

                  });

                }

              });

            }

          }

        });

      }

    }

  });

</script>