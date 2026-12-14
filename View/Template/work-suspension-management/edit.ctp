<?php if (hasAccess('work suspension management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT WORK SUSPENSION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" ng-model="data.WorkSuspensionManagement.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> SCHEDULE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.WorkSuspensionManagement.schedule" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="MORNING">MORNING</option>
                <option value="AFTERNOON">AFTERNOON</option>
                <option value="WHOLE DAY">WHOLE DAY</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.WorkSuspensionManagement.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.WorkSuspensionManagement.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="update();">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>