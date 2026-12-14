<?php if (hasAccess('purchase management/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD VEHICLE</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>UNIT ID <i class="required">*</i></label>
            <input type="text" class="form-control" disabled="" ng-model="data.Purchase.unit_id" data-validation-engine="validate[required]">
          </div>
        </div> 

        <div class="col-md-6">
          <div class="form-group">
            <label>COMPANY/BUSINESS NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.company_business_name" data-validation-engine="validate[required]">
          </div>
        </div> 

        <div class="col-md-6">
          <div class="form-group">
            <label> CLIENT NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.client_name" data-validation-engine="validate[required]">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label> CHASSIS # <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.chassis_no" data-validation-engine="validate[required]">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label> ENGINE # <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.engine_no" data-validation-engine="validate[required]">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label> MAKE <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.make" data-validation-engine="validate[required]">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label> BODY <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.body" data-validation-engine="validate[required]">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label> PLATE # <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.plate_no" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label> REMARKS <i class="required">*</i></label>
            <textarea type="text" class="form-control" ng-model="data.Purchase.remarks" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>

        <div class="clearfix"></div>
        <hr>

      </div><!-- ./row -->
    </form><!-- /form -->
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" id="save" ng-click="save()">SAVE</button>
        <br/>
      </div>
    </div>

  </div>
</div>

 <?php endif ?>
