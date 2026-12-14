<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TRAVEL ORDER APPLICATION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> TRAVEL REFFERENCE NO. : </th>
            <td class="italic">{{ data.TravelOrderApplication.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.TravelOrderApplication.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.TravelOrderApplication.employee_name }}</td>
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
            <th class="text-right"> OFFICE ORDER : </th>
            <td class="italic">{{ data.TravelOrderApplication.office_order }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESTINATION : </th>
            <td class="italic">{{ data.TravelOrderApplication.destination }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TravelOrderApplication.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEPARTURE DATE : </th>
            <td class="italic">{{ data.TravelOrderApplication.date_departure }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN DATE : </th>
            <td class="italic">{{ data.TravelOrderApplication.date_return }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAVEL PURPOSE : </th>
            <td class="italic">{{ data.TravelOrderApplication.purpose }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.TravelOrderApplication.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.TravelOrderApplication.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.TravelOrderApplication.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.TravelOrderApplication.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.TravelOrderApplication.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.TravelOrderApplication.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.TravelOrderApplication.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.TravelOrderApplication.approve == 4"> CONFIRMED </span>
              <span ng-if="data.TravelOrderApplication.approve == 3"> CANCELLED </span>
              <span ng-if="data.TravelOrderApplication.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.TravelOrderApplication.approve == 1"> APPROVED </span>
              <span ng-if="data.TravelOrderApplication.approve == 0"> PENDING </span>
            </td>
          </tr>        
        </table> 
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/travel-order-application/edit/{{ data.TravelOrderApplication.id }}" ng-disabled="data.TravelOrderApplication.approve != 0 && data.TravelOrderApplication.approve != 2" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <!-- <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.TravelOrderApplication.id )"><i class="fa fa-print"></i> PRINT</button> -->
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.TravelOrderApplication.approve != 0" ng-click="remove(data.TravelOrderApplication)"><i class="fa fa-trash"></i> DELETE</button>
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
