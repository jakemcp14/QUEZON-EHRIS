<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW REQUEST OF VEHICLE INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.VehicleRequest.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.VehicleRequest.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.VehicleRequest.emp_num }}</td>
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
            <td class="italic">{{ data.VehicleRequest.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE NEEDED : </th>
            <td class="italic">{{ data.VehicleRequest.date_needed }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME NEEDED : </th>
            <td class="italic">{{ data.VehicleRequest.time_needed }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.VehicleRequest.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESTINATION : </th>
            <td class="italic">{{ data.VehicleRequest.destination }}</td>
          </tr>
          <tr>
            <th class="text-right"> ASSIGNED VEHICLE : </th>
            <td class="italic">{{ data.VehicleRequest.vehicle_use }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.approved_by_name != ''">
            <th class="text-right"> ENDORSED BY : </th>
            <td class="italic">{{ data.VehicleRequest.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.confirmed_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.VehicleRequest.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.VehicleRequest.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.VehicleRequest.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.VehicleRequest.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.VehicleRequest.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.VehicleRequest.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.VehicleRequest.approve == 4"> APPROVED </span>
              <span ng-if="data.VehicleRequest.approve == 3"> CANCELLED </span>
              <span ng-if="data.VehicleRequest.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.VehicleRequest.approve == 1"> ENDORSED </span>
              <span ng-if="data.VehicleRequest.approve == 0"> PENDING </span>
            </td>
          </tr>
        </table>
      </div>  
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/vehicle-requests/edit/{{ data.VehicleRequest.id }}" ng-disabled="data.VehicleRequest.approve != 0 && data.VehicleRequest.approve != 2" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.VehicleRequest.id )"><i class="fa fa-print"></i> PRINT</button>
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.VehicleRequest.approve != 0" ng-click="remove(data.VehicleRequest)"><i class="fa fa-trash"></i> DELETE</button>
        </div> 
      </div>
    </div>
  </div>
</div>

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>