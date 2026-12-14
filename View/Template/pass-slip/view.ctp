<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PASS SLIP APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> REFERENCE NUMBER : </th>
            <td class="italic">{{ data.PassSlip.ref_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.PassSlip.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.PassSlip.emp_num }}</td>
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
            <td class="italic">{{ data.PassSlip.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> LEAVE STATION DATE : </th>
            <td class="italic">{{ data.PassSlip.leave_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN STATION DATE : </th>
            <td class="italic">{{ data.PassSlip.return_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REASON : </th>
            <td class="italic">{{ data.PassSlip.reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.PassSlip.purpose }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.PassSlip.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.PassSlip.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.PassSlip.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.PassSlip.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.PassSlip.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.PassSlip.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.PassSlip.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.PassSlip.approve == 4"> CONFIRMED </span>
              <span ng-if="data.PassSlip.approve == 3"> CANCELLED </span>
              <span ng-if="data.PassSlip.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.PassSlip.approve == 1"> APPROVED </span>
              <span ng-if="data.PassSlip.approve == 0"> PENDING </span>
            </td>
          </tr>        
        </table> 
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">

          <a href="#/pass-slip/edit/{{ data.PassSlip.id }}" ng-disabled="data.PassSlip.approve == 4 || data.PassSlip.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 

          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PassSlip.id )"><i class="fa fa-print"></i> PRINT</button>
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.PassSlip.approve != 0" ng-click="remove(data.PassSlip)"><i class="fa fa-trash"></i> DELETE</button>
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
