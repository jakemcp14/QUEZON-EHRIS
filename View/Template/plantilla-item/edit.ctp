<?php if (hasAccess('item number/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT </div>
  <div class="panel-body">
  	<div class="col-md-12">
  	  <form id="form">
        <div class="row">
          <div class="col-md-8">
            <div class="form-group">
              <label> ITEM NUMBER  <i class="required">*</i></label>
              <input type="text" class="form-control"  ng-model="data.PlantillaItem.item_num" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.PlantillaItem.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
			<div class="row">
				<div class="col-md-2 pull-right">
					<button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
				</div>
			</div>
	  </div>
  </div>
</div>
<?php endif ?> 
<script>
$('#form').validationEngine('attach');
</script>

    </div>
  </div>
</div>