<?php if (hasAccess('locator slip approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LOCATOR SLIP INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.LocatorSlip.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.LocatorSlip.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.LocatorSlip.emp_num }}</td>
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
            <td class="italic">{{ data.LocatorSlip.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE NEEDED : </th>
            <td class="italic">{{ data.LocatorSlip.date_needed }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME NEEDED : </th>
            <td class="italic">{{ data.LocatorSlip.time_needed }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.LocatorSlip.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESTINATION : </th>
            <td class="italic">{{ data.LocatorSlip.destination }}</td>
          </tr>
          <tr>
            <th class="text-right"> ASSIGNED VEHICLE : </th>
            <td class="italic">{{ data.LocatorSlip.vehicle_use }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.LocatorSlip.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.LocatorSlip.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.LocatorSlip.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.LocatorSlip.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.LocatorSlip.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.LocatorSlip.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.LocatorSlip.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.LocatorSlip.approve == 4"> APPROVED </span>
              <span ng-if="data.LocatorSlip.approve == 3"> CANCELLED </span>
              <span ng-if="data.LocatorSlip.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.LocatorSlip.approve == 1"> ENDORESED </span>
              <span ng-if="data.LocatorSlip.approve == 0"> PENDING </span>
            </td>
          </tr> 
        </table>
      </div>  
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('locator slip approval/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.LocatorSlip)" ng-disabled="data.LocatorSlip.approve == 1 || data.LocatorSlip.approve == 4 || data.LocatorSlip.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> ENDORESE </a>
          <?php endif ?>
          <?php if (hasAccess('locator slip approval/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.LocatorSlip)" ng-disabled="data.LocatorSlip.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('locator slip approval/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.LocatorSlip)" ng-disabled="data.LocatorSlip.approve == 2 || data.LocatorSlip.approve == 4 || data.LocatorSlip.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('locator slip approval/edit', $currentUser)): ?>
          <a href="#/admin-locator-slip/edit/{{ data.LocatorSlip.id }}" ng-disabled="data.LocatorSlip.approve == 4 || data.LocatorSlip.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('locator slip approval/print locator slip', $currentUser)): ?>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.LocatorSlip.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('locator slip approval/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.LocatorSlip)" ng-disabled = "data.LocatorSlip.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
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