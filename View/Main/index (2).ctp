<!DOCTYPE html>
<html>

<head>
	<title>Electronic Human Resource Management Information System | QUEZON</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/scrollbar/jquery.mCustomScrollbar.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/angular-loading/loading-bar.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<link rel="icon" href="<?php echo $this->base ?>/assets/img/logo_url.png">
	<script>
		var base = '<?php echo $base ?>';
		var api = '<?php echo $api  ?>';
		var tmp = '<?php echo $tmp  ?>';
	</script>
	<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>

	<base href="<?php echo $this->base ?>/">
</head>

<body ng-app="ecms">

	<?php if ($currentUser['Role']['code'] == 'employee') { ?>

		<?php echo $this->element('self_service') ?>

	<?php } else if ($currentUser['Role']['code'] == 'dtr-recorder') { ?>

	<?php } else if ($currentUser['Role']['code'] == 'External') { ?>

		<?php echo $this->element('register') ?>

	<?php } else { ?>

		<?php echo $this->element('navbar') ?>

	<?php } ?>

	<div class="main">
		<div class="col-md-3">
			<?php echo $this->element('user') ?>
		</div>
		<div class="col-md-9">
			<div style="padding: 5px">
				<button id="btn-back" type="button" onclick="history.back()" class="btn btn-danger btn-min" title="Go back one page">
					<i class="fa fa-arrow-left"></i>
				</button>
				<button id="btn-forward" type="button" onclick="history.forward()" class="btn btn-primary btn-min" title="Go forward one page">
					<i class="fa fa-arrow-right"></i>
				</button>
			</div>
			<div ng-view>

			</div>
		</div>
	</div>

	<?php echo $this->element('angularjs') ?>
	<?php echo $this->element('scripts') ?>
	<?php echo $this->fetch('extrajs') ?>

</body>

</html>