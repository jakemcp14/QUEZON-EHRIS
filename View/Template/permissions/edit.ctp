<?php if (hasAccess('permission management/edit', $currentUser)): ?>
<div>
    <div class="panel panel-primary">
        <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PERMISSIONS </div>
        <div class="panel-body">
        	<div class="col-md-12">
        	 <form id="form">
              <div class="row">
                 
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Module <i class="required">*</i></label>
                      <input type="text" class="form-control"  ng-model="data.Permission.module" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Action <i class="required">*</i></label>
                      <input type="text" class="form-control" ng-model="data.Permission.action" data-validation-engine="validate[required]">
                    </div>
                  </div>
          
                </div>  
            </form>
				<hr>
				<div class="col-md-12">
					<div class="pull-right">
            <?php if (hasAccess('settings - permissions/edit', $currentUser)): ?> 
						  <button class="btn btn-primary btn-sm btn-min" ng-click="update()">SAVE</button>
            <?php endif ?>
					</div>
				</div>
        	</div>
        </div>
    </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>