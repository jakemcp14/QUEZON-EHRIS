<?php if (hasAccess('holiday management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE HOLIDAY </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> HOLIDAY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.HolidayManagement.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.HolidayManagement.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.HolidayManagement.type" data-validation-engine="validate[required]">
                <option value="REGULAR HOLIDAY">REGULAR HOLIDAY</option>
                <option value="SPECIAL NON-WORKING DAYS">SPECIAL NON-WORKING DAYS</option>
              </select>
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
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>