<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div ng-show="data.CashAdvance.employee_id != null">
          <div class="col-md-6">
            <div class="form-group">
              <label>EMPLOYEE<i class="required">*</i></label>
              <select selectize id="employee" ng-model="data.CashAdvance.employee_id" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
        </div>  
        <div ng-show="data.CashAdvance.labor_id != null">
          <div class="col-md-6">
            <div class="form-group">
              <label>MANPOWER<i class="required">*</i></label>
              <select selectize id="employee" ng-model="data.CashAdvance.labor_id" ng-options="opt.id as opt.value for opt in labors" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">  
            <label>DATE<i class="required">*</i></label>
            <input type="text" class="form-control datepicker" data-date-end-date="0d" id="date" ng-model="data.CashAdvance.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT <i class="required">*</i></label>
            <input decimal type="text" class="form-control" ng-model="data.CashAdvance.amount" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>DEDUCTION/PAYROLL <i class="required">*</i></label>
            <input decimal type="text" class="form-control" ng-model="data.CashAdvance.deduct" data-validation-engine="validate[required]">
          </div>
        </div>
      </div> 
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-3 pull-right">
      
        <button  class="btn btn-primary pull-right btn-sm btn-min" id="save" ng-click="update()">SAVE</button>
     
      </div>
    </div>
  </div>
</div>

