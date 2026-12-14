<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW LOAN REQUEST </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <div class="form-group">  
            <label>  DATE OF APPLICATION <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.LoanRequest.date" data-validation-engine="validate[required]">
          </div>
        </div>
 
        <div class="col-md-6">
          <div class="form-group">
            <label> LOAN TYPE <i class="required">*</i></label>
            <select  class="form-control" ng-model="data.LoanRequest.loan_type_id" ng-options="opt.id as opt.value for opt in loan_types" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
 
        <div class="col-md-12">
          <div class="form-group">
            <label> DESCRIPTION <i class="required">*</i></label>
            <textarea ng-model="data.LoanRequest.description" class="form-control"></textarea>
          
          </div>
        </div>
      </div>  
    </form>
    <div class="clearfix"></div> <hr>
    <div class="row">
      <div class="col-md-3 pull-right">
       
        <button class="pull-right btn btn-primary btn-sm btn-min" id="save" ng-click="save()">SAVE</button>
     
      </div>
    </div>
  </div>
</div>

<?php echo $this->element('modals/employee/searched-employee-modal') ?>
