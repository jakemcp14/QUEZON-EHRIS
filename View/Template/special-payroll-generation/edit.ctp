<?php if (hasAccess('special payroll generation/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE SPECIAL PAYROLL REQUEST </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> PAYROLL <i class="required">*</i></label>
            <select class="form-control" ng-model="data.PayrollRequest.payroll_record_id" ng-change = "getTotalAmount(data.PayrollRequest.payroll_record_id)" ng-options="opt.id as opt.value for opt in payrollRecords" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> CODE <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PayrollRequest.code" disabled>
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH REQUESTOR </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> REQUESTED BY <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.PayrollRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PayrollRequest.employee_name }}</td>
                <td style="{{ data.PayrollRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PayrollRequest.employee_name == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PayrollRequest.employee_name = null; data.PayrollRequest.employee_id = null;" ng-init="data.PayrollRequest.employee_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <div class="form-group">
            <label> AMOUNT <i class="required">*</i></label>
            <input decimal class="form-control" disabled ng-model="data.PayrollRequest.amount" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> REQUEST DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.PayrollRequest.date" data-validation-engine="validate[required]">
          </div>
        </div>   
        <div class="col-md-6">
          <div class="form-group">
            <label> CHARGE TO <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PayrollRequest.charge_to" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> EXPLANATION </label>
            <textarea type="text" class="form-control" ng-model="data.PayrollRequest.description"></textarea>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>    
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
 </div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<!-- </script>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SPECIAL PAYROLL</div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> SPECIAL PAYROLL <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.SpecialPayrollGeneration.special_payroll" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE ADDED <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.SpecialPayrollGeneration.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="clearfix"></div><hr>
          </div>  
        </form>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>
 -->