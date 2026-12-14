<?php if (hasAccess('payslip approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PAYSLIP REQUEST INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.Payslip.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.Payslip.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.Payslip.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.Employee.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.Payslip.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.Payslip.purpose }}</td>
          </tr>
          <tr ng-show = "data.Payslip.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.Payslip.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.Payslip.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.Payslip.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.Payslip.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.Payslip.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.Payslip.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.Payslip.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.Payslip.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.Payslip.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.Payslip.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.Payslip.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.Payslip.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.Payslip.approve == 1"> APPROVED </span>
              <span ng-if="data.Payslip.approve == 0"> PENDING </span>
            </td>
          </tr> 
        </table>
      </div>  
      <div class="clearfix"></div><hr>
		  <h3 class="table-top-title"> YEAR AND MONTH </h3>
		  <div class="clearfix"></div>
		  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
		    <table class="table table-bordered table-striped table-hover">
		      <thead>
		        <tr class="bg-info">
		          <th class="text-center" style="width: 5%;">#</th>
		          <th class="text-center"> YEAR AND MONTH </th>
		        </tr>
		      </thead>
		      <tbody>
		        <tr ng-repeat="sub in data.PayslipMonth">
		          <td class="text-center"> {{ $index + 1 }} </td>
		          <td class="text-left"> {{ sub.month }} </td>
		        </tr>
		        <tr ng-if="data.PayslipMonth == ''">
		          <td class="text-center" colspan="2">No data available.</td>
		        </tr>
		      </tbody>
		    </table>
		  </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('payslip approval/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.Payslip)" ng-disabled="data.Payslip.approve == 1" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('payslip approval/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.Payslip)" ng-disabled="data.Payslip.approve == 2" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('payslip approval/edit', $currentUser)): ?>
            <a href="#/admin-payslip/edit/{{ data.Payslip.id }}" ng-disabled="data.Payslip.approve == 1" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('payslip approval/print', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.Payslip.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('payslip approval/delete', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="remove(data.Payslip)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> DELETE </a> 
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>