<?php if (hasAccess('division/add', $currentUser)): ?>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW DIVISION </div>
    <div class="panel-body">
    	<div class="col-md-12">
    	  <form id="form">
          <div class="row">

            <div class="col-md-6">
              <div class="form-group">
                <label> DIVISION <i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.PlantillaDivision.name" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>DATE<i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.PlantillaDivision.date"  data-validation-engine="validate[required]">
              </div>
            </div>

          </div>  
        </form>
			  <hr>
				<div class="row">
					<div class="col-md-2 pull-right">
						<button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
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


          

