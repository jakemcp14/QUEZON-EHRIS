<?php if (hasAccess('compensatory time-off approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW COMPENSATORY TIME-OFF INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.CompensatoryTimeOff.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.CompensatoryTimeOff.emp_num }}</td>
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
            <th class="text-right"> DATE OF FILLING : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.date_applied }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.period }}</td>
          </tr>
          <tr>
            <th class="text-right"> NO. OF HOURS : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.no_of_hours }}</td>
          </tr>  
          <tr ng-show = "data.CompensatoryTimeOff.approved_by_name != ''">
            <th class="text-right"> ENDORSED BY : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompensatoryTimeOff.confirmed_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompensatoryTimeOff.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompensatoryTimeOff.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.CompensatoryTimeOff.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompensatoryTimeOff.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.CompensatoryTimeOff.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.CompensatoryTimeOff.approve == 4"> APPROVED </span>
              <span ng-if="data.CompensatoryTimeOff.approve == 3"> CANCELLED </span>
              <span ng-if="data.CompensatoryTimeOff.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.CompensatoryTimeOff.approve == 1"> ENDORSED </span>
              <span ng-if="data.CompensatoryTimeOff.approve == 0"> PENDING </span>
            </td>
          </tr> 
        </table>
      </div>  
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class = "text-left" colspan="2">UPLOADED FILES</th>
            </tr>
            <tr>
              <th class="w30px text-center">#</th>
              <th class="text-center">FILE NAME</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="image in ctoImage">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="uppercase text-left">
                <a href="{{ image.imageSrc }}">{{ image.name }}</a>
            </tr>
            <tr ng-if = "ctoImage == ''">
              <td class="text-center" colspan="2">No data available . . .</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('compensatory time-off approval/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.CompensatoryTimeOff)" ng-disabled="data.CompensatoryTimeOff.approve == 1 || data.CompensatoryTimeOff.approve == 4 || data.CompensatoryTimeOff.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
          <?php endif ?>
          <?php if (hasAccess('compensatory time-off approval/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.CompensatoryTimeOff)" ng-disabled="data.CompensatoryTimeOff.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('compensatory time-off approval/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.CompensatoryTimeOff)" ng-disabled="data.CompensatoryTimeOff.approve == 2 || data.CompensatoryTimeOff.approve == 4 || data.CompensatoryTimeOff.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('compensatory time-off approval/edit', $currentUser)): ?>
          <a href="#/admin-compensatory-time-off/edit/{{ data.CompensatoryTimeOff.id }}" ng-disabled="data.CompensatoryTimeOff.approve == 4 || data.CompensatoryTimeOff.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('compensatory time-off approval/print compensatory time-off', $currentUser)): ?>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.CompensatoryTimeOff.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('compensatory time-off approval/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.CompensatoryTimeOff)" ng-disabled = "data.CompensatoryTimeOff.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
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