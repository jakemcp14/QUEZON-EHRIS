<?php if (hasAccess('human resource - payroll requests/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE OR POSTING </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> CODE <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.OrPosting.code" disabled>
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> PAYROLL <i class="required">*</i></label>
            <select class="form-control" ng-model="data.OrPosting.payroll_request_id" ng-change = "getTotalAmount(data.OrPosting.payroll_request_id)" ng-options="opt.id as opt.value for opt in payrollRequests" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> O.R. NUMBER <i class="required">*</i></label>
            <input class="form-control" ng-model="data.OrPosting.or_number" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> O.R. DATE <i class="required">*</i></label>
            <input class="form-control datepicker" ng-model="data.OrPosting.or_date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover center vcenter">
            <thead>
              <tr class="bg-info">
                <th colspan="2" class="text-center">PAYROLL FOR POSTING</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-right" style="width: 20%"> PAYROLL CODE </th>
                <td class="text-left">{{ data.OrPosting.payroll_code }}</td>
              </tr>
              <tr>
                <th class="text-right"> PAYROLL DATE </th>
                <td class="text-left">{{ data.OrPosting.payroll_date }}</td>
              </tr>
              <tr>
                <th class="text-right"> PAYROLL PERIOD </th>
                <td class="text-left">{{ data.OrPosting.payroll_period }}</td>
              </tr>
              <tr>
                <th class="text-right"> PAYROLL AMOUNT </th>
                <td class="text-left">{{ data.OrPosting.payroll_amount | number : 2 }}</td>
              </tr>
              <tr>
                <th class="text-right"> NO. OF EMPLOYEES </th>
                <td class="text-left">{{ data.OrPosting.payroll_employees }}</td>
              </tr>
              <tr>
                <th class="text-right"> PAYROLL TYPE </th>
                <td class="text-left">{{ data.OrPosting.payroll_type }}</td>
              </tr>
            </tbody>          
          </table>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> TRANSACTION DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.OrPosting.date" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> REMARKS <i class="required">*</i></label>
            <textarea class="form-control" ng-model="data.OrPosting.remarks" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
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