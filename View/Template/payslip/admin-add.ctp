<?php if (hasAccess('payslip approval/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD PAYSLIP REQUEST </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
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
                  <td style="{{ data.Payslip.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Payslip.employee_name }}</td>
                  <td style="{{ data.Payslip.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Payslip.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Payslip.employee_name = null; data.Payslip.employee_id = null;" ng-init="data.Payslip.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.Payslip.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.Payslip.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.Payslip.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Payslip.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE REQUESTED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Payslip.date_filed"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> YEAR AND MONTH </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addMonth()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" style="width: 5%;">#</th>
                  <th class="text-center"> YEAR AND MONTH </th>
                  <th style="width: 5%;"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PayslipMonth">
                  <td class="text-center"> {{ $index + 1 }} </td>
                  <td class="text-left">
                    <input type="text" class="form-control monthpicker" ng-model="sub.month">
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeMonth($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PayslipMonth == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PURPOSE <i class="required">*</i></label>
              <textarea type="text" class="form-control " ng-model="data.Payslip.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<?php echo $this->element('modals/employee/searched-employee-modal') ?>