<head>
  <title>Retrieve Password >> LBP Insurance Brokerage - MCP INC. - Human Resource Management Information System - Copyright <?php echo date('Y'); ?></title>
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
<body ng-app="ecms" ng-controller="RetrievePasswordController">
	<div class="form-gap"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-4 col-md-offset-4">
	      <div class="panel panel-default">
	        <div class="panel-body">
	          <div class="text-center">
	            <h3><i class="fa fa-lock fa-4x"></i></h3>
	            <h2 class="text-center">Change your password here?</h2>
	            <div class="panel-body">
	              <form id="form">
					        <div class="col-md-12">
					          <div class="form-group">
					            <label> Temporary Password <i class="required">*</i></label>
					            <input type="text" class="form-control text-center" ng-model="data.tmp_password" data-validation-engine="validate[required]">
					          </div>
					        </div> 
					        <div class="col-md-12">
					          <div class="form-group">
					            <label> New Password <i class="required">*</i></label>
					            <input type="password" class="form-control text-center" ng-model="data.password" data-validation-engine="validate[required]">
					          </div>
					        </div> 
					        <div class="col-md-12">
					          <div class="form-group">
					            <label> Confirm New Password <i class="required">*</i></label>
					            <input type="password" class="form-control text-center" ng-model="data.confirmPassword" data-validation-engine="validate[required]">
					          </div>
					        </div> 
	                <div class="form-group">
	                  <input name="recover-submit" class="btn btn-lg btn-primary btn-block" ng-click = "save()" value="Reset Password" type="submit">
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

		app.controller('RetrievePasswordController', function($scope, $timeout,RetrievePassword, Select) {

  		$('#form').validationEngine('attach');

  		$scope.data = {}

  		$scope.save = function(){

		    valid = $("#form").validationEngine('validate');

		    if (valid) {

		      if ($scope.data.password != $scope.data.confirmPassword) {

		        $.gritter.add({

		          title: 'Warning!',

		          text:  'Password does not match.',

		        });

		      } else {

	          RetrievePassword.save($scope.data, function(e) {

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

  			}

		  }

		});

	</script>