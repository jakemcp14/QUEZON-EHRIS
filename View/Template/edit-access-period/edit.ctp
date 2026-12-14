<?php if (hasAccess('edit access period/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE EDIT ACCESS PERIOD </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> YEAR <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" ng-model="data.EditAccessPeriod.year" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.EditAccessPeriod.date_from" data-validation-engine="validate[required]" ng-disabled="data.EditAccessPeriod.year == null">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.EditAccessPeriod.date_to" data-validation-engine="validate[required]" ng-disabled="data.EditAccessPeriod.year == null">
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save();">UPDATE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 