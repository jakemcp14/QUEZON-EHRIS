<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW AUTHORITY TO RENDER OVERTIME INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.AuthorityToRenderOvertime.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.AuthorityToRenderOvertime.emp_num }}</td>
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
            <td class="italic">{{ data.AuthorityToRenderOvertime.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.date_requested }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME IN : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.time_in }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME OUT : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.time_out }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.purpose }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.AuthorityToRenderOvertime.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.AuthorityToRenderOvertime.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.AuthorityToRenderOvertime.approve == 4"> CONFIRMED </span>
              <span ng-if="data.AuthorityToRenderOvertime.approve == 3"> CANCELLED </span>
              <span ng-if="data.AuthorityToRenderOvertime.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.AuthorityToRenderOvertime.approve == 1"> APPROVED </span>
              <span ng-if="data.AuthorityToRenderOvertime.approve == 0"> PENDING </span>
            </td>
          </tr> 
        </table>
      </div>  
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/authority-to-render-overtime/edit/{{ data.AuthorityToRenderOvertime.id }}" ng-disabled="data.AuthorityToRenderOvertime.approve != 0 && data.AuthorityToRenderOvertime.approve != 2" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.AuthorityToRenderOvertime.id )"><i class="fa fa-print"></i> PRINT</button>
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.AuthorityToRenderOvertime.approve != 0" ng-click="remove(data.AuthorityToRenderOvertime)"><i class="fa fa-trash"></i> DELETE</button>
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