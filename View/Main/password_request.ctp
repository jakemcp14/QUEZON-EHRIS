<!DOCTYPE html>
  <html>
  <head>
    <title></title>
    <link rel="icon" type="image/png" href="<?php echo $this->base ?>/assets/img/demo-logo.png" />
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/scrollbar/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/angular-loading/loading-bar.css">
    <!-- <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css"> -->
    <script>
      var base = '<?php echo $base ?>';
      var api  = '<?php echo $api  ?>';
      var tmp  = '<?php echo $tmp  ?>';
    </script>
    <script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
    <base href="<?php echo $this->base ?>/">
     <style type="text/css">
          body{
              margin: 0;
              padding: 0;
              background: url(../webroot/assets/img/bg01.jpg);
              height: 100vh;
              width: 100%;
              background-size: cover;
              background-position: center center;
              font-family: sans-serif;
          }
          .login-box{
              width: 400px;
              height: 500px;
              background: rgba(0, 0, 0, 0.5);
              color: #fff;
              top: 50%;
              left: 50%;
              position: absolute;
              transform: translate(-50%,-50%);
              box-sizing: border-box;
              padding: 70px 30px;
          }
          .avatar{
              width: 100px;
              height: 100px;
              border-radius: 50%;
              position: absolute;
              top: -50px;
              left: calc(50% - 50px);
          }
          h5{
              margin: 0;
              padding: 0 0 20px;
              text-align: center;
              font-size: 18px;
              color:  #FFFF00;
          }
          .login-box p{
              margin: 0;
              padding: 0;
              font-weight: bold;
          }
          .login-box input{
              width: 100%;
              margin-bottom: 20px;
          }
          .login-box input[type="text"], input[type="password"]
          {
              border: none;
              border-bottom: 1px solid #fff;
              background: transparent;
              outline: none;
              height: 40px;
              color: #fff;
              font-size: 16px;
          }
          .login-box input[type="submit"]
          {
              border: none;
              outline: none;
              height: 40px;
              background: #1c8adb;
              color: #fff;
              font-size: 18px;
              border-radius: 20px;
          }
          .login-box input[type="submit"]:hover
          {
              cursor: pointer;
              background: #39dc79;
              color: #000;
          }

          .login-box a{
              text-decoration: none;
              font-size: 14px;
              color: #fff;
          }
          .login-box a:hover
          {
              color: #39dc79;
          }
    </style>
  </head>
  <body ng-app="ecms" ng-controller="PasswordRequestAddController">
      <div class="login-box">
    <!-- <img src="avatar.png" class="avatar"> -->
        <h5>To request new password fill out the form below </h5>
        <br><br>
           <form id="form">
          <div class="row">


                <label> Employee Number <i class="required"></i></label>
                <input type="text" class="form-control uppercase" ng-model="data.PasswordRequest.emp_num" data-validation-engine="validate[required]">

                <label> Contact Number <i class="required"></i></label>
                <input type="text" class="form-control uppercase" ng-model="data.PasswordRequest.contact" data-validation-engine="validate[required]">

                <label> Email <sub>(Use your active email)</sub><i class="required"></i></label>
                <input type="text" class="form-control" ng-model="data.PasswordRequest.email" data-validation-engine="validate[required]">

          </div>  
        </form>
 
            <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SUBMIT</button>
    
          </div>
  </body>
  </html>  

  	<?php echo $this->element('app/angularjs') ?>
    <?php echo $this->element('app/scripts') ?>
    <?php echo $this->element('app/controllers') ?>

  <script>



  app.controller('PasswordRequestAddController', function($scope, PasswordRequest,$routeParams, Select) {

    $('#form').validationEngine('attach');

    $scope.data = {

      PasswordRequest: {}

    };

    $scope.save = function () {

      valid = $("#form").validationEngine('validate');

      if (valid) {



        PasswordRequest.save($scope.data, function(e) {



          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:   e.msg

            });

            window.location = '#/employee_login';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });
        
      }

    }

  });
</script>
    	  
				