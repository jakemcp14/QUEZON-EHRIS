<div>
    <div class="panel panel-primary">
        <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT DEPARTMENT</div>
        <div class="panel-body">
        	<div class="col-md-12">
	        	<form id="form">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>NAME <i class="required">*</i></label>
								<input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Department.name">
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label>DESCRIPTION</label>
								<input type="text" class="form-control" ng-model="data.Department.description">
							</div>
						</div>
					</div>
				</form>
				<hr>
				<div class="row">
					<div class="col-md-3 pull-right">
						<button class="btn btn-primary btn-sm btn-block" ng-click="update()">SAVE</button>
					</div>
				</div>
        	</div>
        </div>
    </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>
