<head>
  <title>Forgot Password >> LBP INSURANCE BROKERAGE - MCP INC. - Human Resource Management Information System - Copyright <?php echo date('Y'); ?></title>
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
<body ng-app="ecms" ng-controller="ForgotPasswordController">
	<div class="form-gap"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-4 col-md-offset-4">
	      <div class="panel panel-default">
	        <div class="panel-body">
	          <div class="text-center">
	            <h3><i class="fa fa-lock fa-4x"></i></h3>
	            <h2 class="text-center">Forgot Password?</h2>
	            <p>You can reset your password here.</p>
	            <div class="panel-body">
	              <form id="form">
	                <div class="form-group">
	                  <div class="input-group">
	                    <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
	                    <input id="email" name="email" ng-model = "data.email" class="form-control" placeholder="Email Address" type="email" data-validation-engine="validate[required]">
	                  </div>
	                </div>
	                <div class="form-group">
	                  <input name="recover-submit" class="btn btn-lg btn-primary btn-block" ng-click = "sendEmail()" value="Reset Password" type="submit">
	                </div>
	                <input type="hidden" class="hide" name="token" id="token" value=""> 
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
	<script type="text/javascript">

		app.controller('ForgotPasswordController', function($scope, $timeout,ForgotPassword, Select) {

  		$('#form').validationEngine('attach');

  		$scope.data = {}

  		$scope.validateEmail = function(value) {

			  var input = document.createElement('input');

			  input.type = 'email';

			  input.required = true;

			  input.value = value;

			  return typeof input.checkValidity === 'function' ? input.checkValidity() : /\S+@\S+\.\S+/.test(value);

			}

  		$scope.sendEmail = function(){

		    valid = $("#form").validationEngine('validate');

		    if (valid) {

		    	if($scope.validateEmail($scope.data.email)){

		        bootbox.confirm('Are you sure you want to send reset password link ?', function (c) {

		          if (c) {

		            ForgotPassword.save($scope.data, function(e) {

		              if (e.ok) {

		                $.gritter.add({

						          title: 'Successful!',

						          text:  e.msg,

						        });

		                window.location = 'login';

		              }else{

		                $.gritter.add({

						          title: 'Warning!',

						          text:  e.msg,

						        });

		              }

		            });

		          }

		        });

		      }else{

            $.gritter.add({

		          title: 'Warning!',

		          text:  'Email is not valid.',

		        });

		      }

  			}

		  }

		});

	</script>