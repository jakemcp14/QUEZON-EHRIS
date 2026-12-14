<?php if (hasAccess('training facilities/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT TRAINING FACILITIES </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" ng-model="data.TrainingFacility.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> TRAINING FACILITY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingFacility.training_facility" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STREET ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingFacility.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PHONE NUMBER </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingFacility.phone_number">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FAX NUMBER </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingFacility.fax_number">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMAIL ADDRESS </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingFacility.email">
            </div>
          </div>
          <div  class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.TrainingFacility.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.TrainingFacility.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>  
      </form>
      <div  class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>