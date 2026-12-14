<div>
	<div class="panel panel-primary">
	    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT COOPERATIVE INFORMATION</div>
	    <div class="panel-body">
			<form id="form">
	    	<div class="col-md-12">
	    		<div class="form-group">
	    			<label>{{ data.Setting.name }}</label>
	    			<input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Setting.value">
	    		</div>
	    	</div>
	    	</form>
	    	<div class="clearfix"></div>
	    	<hr>
	    	<div class="col-md-3 pull-right">
	    		<button class="btn btn-primary btn-sm btn-block" ng-click="update()">SAVE</button>
	    	</div>
	    </div>
	</div>
</div>
<script>
$('#form').validationEngine('attach');	
</script>
