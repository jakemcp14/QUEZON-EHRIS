<?php if (hasAccess('fund cluster/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW FUND CLUSTER </div>
  <div class="panel-body">
  	<div class="col-md-12">
  	  <form id="form">
        <div class="row">
          
          <div class="col-md-12">
            <div class="form-group">
              <label>NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.FundCluster.name" data-validation-engine="validate[required]">
            </div>
          </div>
        

        </div>  
      </form>
		  <hr>
			<div class="row">
				<div class="col-md-3 pull-right">
					<button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
				</div>
			</div>
  	</div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>
