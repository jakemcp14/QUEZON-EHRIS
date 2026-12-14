<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TRAVEL ORDER APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> TRAVEL REFFERENCE NO. : </th>
            <td class="italic">{{ data.TravelApplication.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.TravelApplication.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.TravelApplication.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="italic">{{ data.TravelApplication.designation }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.TravelApplication.contact }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAVEL PURPOSE : </th>
            <td class="italic">{{ data.TravelApplication.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESTINATION : </th>
            <td class="italic">{{ data.TravelApplication.destination }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TravelApplication.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEPARTURE DATE : </th>
            <td class="italic">{{ data.TravelApplication.date_departure }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN DATE : </th>
            <td class="italic">{{ data.TravelApplication.date_return }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.TravelApplication.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.TravelApplication.approve == 1"> APPROVED </span>
              <span ng-if="data.TravelApplication.approve == 0"> PENDING </span>
            </td>
          </tr>    
        </table>
      </div>  
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/travel-application/edit/{{ data.TravelApplication.id }}" ng-disabled="data.TravelApplication.approve != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.TravelApplication)"><i class="fa fa-trash"></i> DELETE</button>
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