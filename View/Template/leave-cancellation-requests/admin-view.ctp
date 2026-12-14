<?php if (hasAccess('leave cancellation approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LEAVE CANCELLATION REQUEST INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.LeaveCancellationRequest.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.LeaveCancellationRequest.employee_name }}</td>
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
            <td class="italic">{{ data.LeaveCancellationRequest.reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE OF APPLICATION : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> LEAVE APPLICATION REFERENCE : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.leave_application_ref }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.LeaveCancellationRequest.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.LeaveCancellationRequest.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.LeaveCancellationRequest.approve == 4"> APPROVED </span>
              <span ng-if="data.LeaveCancellationRequest.approve == 3"> CANCELLED </span>
              <span ng-if="data.LeaveCancellationRequest.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.LeaveCancellationRequest.approve == 1"> ENDORSED </span>
              <span ng-if="data.LeaveCancellationRequest.approve == 0"> PENDING </span>
            </td>
          </tr>        
        </table> 
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('leave cancellation approval/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.LeaveCancellationRequest)" ng-disabled="data.LeaveCancellationRequest.approve == 1 || data.LeaveCancellationRequest.approve == 4 || data.LeaveCancellationRequest.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
          <?php endif ?>
          <?php if (hasAccess('leave cancellation approval/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.LeaveCancellationRequest)" ng-disabled="data.LeaveCancellationRequest.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('leave cancellation approval/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.LeaveCancellationRequest)" ng-disabled="data.LeaveCancellationRequest.approve == 2 || data.LeaveCancellationRequest.approve == 4 || data.LeaveCancellationRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('leave cancellation approval/edit', $currentUser)): ?>
          <a href="#/admin-leave-cancellation-requests/edit/{{ data.LeaveCancellationRequest.id }}" ng-disabled="data.LeaveCancellationRequest.approve == 4 || data.LeaveCancellationRequest.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('leave cancellation approval/print', $currentUser)): ?>
          <!-- <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.LeaveCancellationRequest.id )"><i class="fa fa-print"></i> PRINT</button> -->
          <?php endif ?>
          <?php if (hasAccess('LeaveCancellationRequest application apprleave cancellation approval/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.LeaveCancellationRequest)" ng-disabled = "data.LeaveCancellationRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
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
