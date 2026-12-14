<?php if (hasAccess('dtr manual entry request approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW DTR MANUAL ENTRY REQUEST INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.DtrManualEntryRequest.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.DtrManualEntryRequest.employee_name }}</td>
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
            <th class="text-right"> REASON : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE OF APPLICATION : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> INCLUSIVE DATE : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.inclusive_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME IN (AM) : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.am_in }}</td>
          </tr>
          <tr>
            <th class="text-right"> BREAK OUT (AM) : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.am_out }}</td>
          </tr>
          <tr>
            <th class="text-right"> BREAK IN (PM) : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.pm_in }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME OUT (PM) : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.pm_out }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.approved_by_name != ''">
            <th class="text-right"> ENDORSED BY : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.confirmed_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.DtrManualEntryRequest.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.DtrManualEntryRequest.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.DtrManualEntryRequest.approve == 4"> APPROVED </span>
              <span ng-if="data.DtrManualEntryRequest.approve == 3"> CANCELLED </span>
              <span ng-if="data.DtrManualEntryRequest.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.DtrManualEntryRequest.approve == 1"> ENDORSED </span>
              <span ng-if="data.DtrManualEntryRequest.approve == 0"> PENDING </span>
            </td>
          </tr>        
        </table> 
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('dtr manual entry request approval/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.DtrManualEntryRequest)" ng-disabled="data.DtrManualEntryRequest.approve == 1 || data.DtrManualEntryRequest.approve == 4 || data.DtrManualEntryRequest.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
          <?php endif ?>
          <?php if (hasAccess('dtr manual entry request approval/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.DtrManualEntryRequest)" ng-disabled="data.DtrManualEntryRequest.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('dtr manual entry request approval/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.DtrManualEntryRequest)" ng-disabled="data.DtrManualEntryRequest.approve == 2 || data.DtrManualEntryRequest.approve == 4 || data.DtrManualEntryRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('dtr manual entry request approval/edit', $currentUser)): ?>
          <a href="#/admin-dtr-manual-entry-requests/edit/{{ data.DtrManualEntryRequest.id }}" ng-disabled="data.DtrManualEntryRequest.approve == 4 || data.DtrManualEntryRequest.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('dtr manual entry request approval/print', $currentUser)): ?>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.DtrManualEntryRequest.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('dtr manual entry request approval/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.DtrManualEntryRequest)" ng-disabled = "data.DtrManualEntryRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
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
