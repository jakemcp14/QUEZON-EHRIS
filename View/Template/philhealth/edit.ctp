<?php if (hasAccess('philhealth computation/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> SALARY RANGE FROM <i class="required">*</i></label>
            <input decimal type="text" class="form-control" autocomplete="off" ng-model="data.Philhealth.salaryRange1" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SALARY RANGE TO <i class="required">*</i></label>
            <input decimal type="text" class="form-control" autocomplete="off" ng-model="data.Philhealth.salaryRange2" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> PREMIUM RATE <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Philhealth.salaryBase" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> MONTHLY PREMIUM <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Philhealth.totalMonthlyPremium" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="clearfix"></div><hr>
        <div class="col-md-4 pull-right">
        
          <button class="btn btn-primary pull-right btn-sm btn-min" id="save" ng-click="update()">SAVE</button>
        
        </div>
      </div>
    </form> 
  </div>
</div>
<?php endif ?>
