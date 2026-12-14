<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERMIT TO LEAVE STATION APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> REFFERENCE NO. : </th>
            <td class="italic">{{ data.LeaveStation.ref_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.LeaveStation.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.LeaveStation.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.LeaveStation.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> LEAVE STATION DATE : </th>
            <td class="italic">{{ data.LeaveStation.leave_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN STATION DATE : </th>
            <td class="italic">{{ data.LeaveStation.return_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="italic">{{ data.LeaveStation.designation }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.LeaveStation.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.LeaveStation.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> ADDRESS DURING ABSENCE : </th>
            <td class="italic">{{ data.LeaveStation.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS : </th>
            <td class="uppercase italic">
              <span ng-if="data.LeaveStation.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.LeaveStation.approve == 1"> APPROVED </span>
              <span ng-if="data.LeaveStation.approve == 0"> PENDING </span>
            </td>
          </tr>
        </table> 
        <div class="clearfix"></div><hr>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right"> 
          <a href="#/self-leave-stations/edit/{{ data.LeaveStation.id }}" ng-disabled="data.LeaveStation.approve != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.LeaveStation)"><i class="fa fa-trash"></i> DELETE</button>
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
