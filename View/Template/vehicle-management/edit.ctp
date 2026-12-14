<?php if (hasAccess('vehicle management/edit', $currentUser)): ?>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE VEHICLE </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">

            <div class="col-md-12">
              <div class="form-group">
                <label> PLATE NO. <i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.Vehicle.plate_no" data-validation-engine="validate[required]">
              </div>
            </div>
      
          </div>  
        </form>
        <hr>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">SAVE</button>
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


          

