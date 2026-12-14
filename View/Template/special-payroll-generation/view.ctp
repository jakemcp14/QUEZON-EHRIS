<?php if (hasAccess('special payroll generation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SPECIAL PAYROLL </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-12">
          <table class="table table-striped">
            <tr>
              <th class="text-right" style="width: 20%"> CODE : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.code }}</td>
            </tr>
            <tr>
              <th class="text-right"> PAYROLL CODE : </th>
              <td class="uppercase italic">{{ data.PayrollRecord.code }}</td>
            </tr>
            <tr>
              <th class="text-right"> REQUESTED BY : </th>
              <td class="uppercase italic">{{ data.Employee.full_name }}</td>
            </tr>
            <tr>
              <th class="text-right"> PAYROLL CODE : </th>
              <td class="uppercase italic">{{ data.PayrollRecord.code }}</td>
            </tr>
            <tr>              
              <th class="text-right"> AMOUNT : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.amount | number : 2 }}</td>
            </tr>  
            <tr>           
              <th class="text-right"> REQUESTED DATE : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.date }}</td>
            </tr>    
            <tr ng-show = "data.PayrollRequest.approvedStatus">           
              <th class="text-right"> BANK : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.bank_name }}</td>
            </tr>   
            <tr ng-show = "data.PayrollRequest.approvedStatus">           
              <th class="text-right"> CHECK NUMBER : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.check_number }}</td>
            </tr>   
            <tr ng-show = "data.PayrollRequest.approvedStatus">           
              <th class="text-right"> CHECK DATE : </th>
              <td class="uppercase italic">{{ data.PayrollRequest.check_date }}</td>
            </tr>                        
          </table>
        </div>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('special payroll generation/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.PayrollRequest)" ng-disabled="data.PayrollRequest.approvedStatus" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
        <?php  endif ?>
        <?php if (hasAccess('special payroll generation/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.PayrollRequest)" ng-disabled="data.PayrollRequest.disapprovedStatus" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-times"></i> DISAPPROVED </a>
        <?php  endif ?>
        <?php if (hasAccess('special payroll generation/edit', $currentUser)): ?>
          <a href="#/special-payroll-generation/edit/{{ data.PayrollRequest.id }}" ng-disabled="data.PayrollRequest.approved != 0 || data.PayrollRequest.disapproved != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
        <?php  endif ?>
        <?php if (hasAccess('special payroll generation/print', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="print()" class="btn btn-info btn-sm btn-min" ><i class="fa fa-print"></i> PRINT </a>
        <?php  endif ?>
      </div>
    </div>
  </div>
</div>
<?php  endif ?>
<div class="modal fade" id="approval-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"> CHECK DETAILS</h4>
      </div>
      <div class="modal-body">
        <form id="bank_form">
          <div class="col-md-12">
            <div class="form-group">
              <label>SELECT BANK <i class="required">*</i></label>
              <select class="form-control" ng-model="app.bank" id="bank" ng-options="opt.id as opt.value for opt in bank_coas" data-validation-engine="validate[required]"></select>
              <option value=""></option>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>CHECK NUMBER </label>
              <input type="text" number class="form-control"  ng-model="app.check_number" >
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>CHECK DATE <i class="required">*</i></label>
              <input type="text"  class="form-control datepicker" ng-model="app.check_date" ng-init="app.check_date = today" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-disabled="app.bank == '' || app.bank == null || app.check_date == '' || app.check_date == null" ng-click="final_approve()"> APPROVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->