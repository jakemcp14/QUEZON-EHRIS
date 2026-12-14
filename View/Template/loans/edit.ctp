<?php if (hasAccess('loan management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW LOAN </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label> CODE </label>
            <input disabled type="text" class="form-control" ng-model="data.Loan.code">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> EMPLOYEE <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.Loan.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Loan.employee_name }}</td>
                <td style="{{ data.Loan.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Loan.employee_name == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Loan.employee_name = null; data.Loan.employee_id = null;" ng-init="data.Loan.employee_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <div class="form-group">  
            <label> DATE GRANTED <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.Loan.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">  
            <label> DUE DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.Loan.due_date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> LOAN TYPE <i class="required">*</i></label>
            <select  class="form-control" ng-model="data.Loan.loan_type_id" ng-options="opt.id as opt.value for opt in loan_types" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> TERMS (MONTHS) <i class="required">*</i></label>
            <input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Loan.months">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> LOAN AMOUNT <i class="required">*</i></label>
            <input decimal type="text" class="form-control" ng-model="data.Loan.amount" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label> DEDUCTION(FIRST PERIOD) <i class="required">*</i></label>
            <input decimal type="text" class="form-control" ng-model="data.Loan.deduct" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label> DEDUCTION(SECOND PERIOD) <i class="required">*</i></label>
            <input decimal type="text" class="form-control" ng-model="data.Loan.deduct_two" data-validation-engine="validate[required]">
          </div>
        </div>
      </div>  
    </form>
    <div class="clearfix"></div> <hr>
    <div class="row">
      <div class="col-md-3 pull-right">
       
        <button class="pull-right btn btn-primary btn-sm btn-min" id="save" ng-click="update()">SAVE</button>
     
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
