<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">

        <table class="table table-striped">
          <tr>
            <th style="width:20%"> CUSTOMER NAME : </th>
            <td style="width:30%" class="text-uppercase italic">{{ data.EmployeeServiceRecord.customer_name }}</td>
            <th style="width:20%"> SERVICE FROM : </th>
            <td style="width:30%" class="text-uppercase italic">{{ data.EmployeeServiceRecord.service_from }}</td>
          </tr>
          <tr>  
            <th> SERVICE TO : </th>
            <td  class="text-uppercase italic">{{ data.EmployeeServiceRecord.service_to}}</td>
            <th> DESIGNATION : </th>
            <td  class="text-uppercase italic">{{ data.EmployeeServiceRecord.designation}}</td>
          </tr>
          <tr>  
            <th> STATUS : </th>
            <td  class="text-uppercase italic">{{ data.EmployeeServiceRecord.status}}</td>
            <th> SALARY : </th>
            <td class="text-uppercase italic">{{ data.EmployeeServiceRecord.salary}}</td>
          </tr>
          <tr>  
            <th> PLACE OF ASSIGNMENT : </th>
            <td class="text-uppercase italic">{{ data.EmployeeServiceRecord.place_of_assignment}}</td>
            <th> BRANCH : </th>
            <td class="text-uppercase italic">{{ data.EmployeeServiceRecord.branch}}</td>
          </tr>
          <tr>  
            <th> SEPARATION DATE : </th>
            <td class="text-uppercase italic">{{ data.EmployeeServiceRecord.separation_date}}</td>
            <th> SEPARATION CAUSE : </th>
            <td class="text-uppercase italic">{{ data.EmployeeServiceRecord.separation_cause}}</td>
          </tr>
        </table>

      </div> 
     
      <div class="clearfix"></div>

    </div>

    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">

          <a href="#/employee-service-records/edit/{{ data.EmployeeServiceRecord.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <button class="btn btn-danger btn-min" ng-click="remove(data.EmployeeServiceRecord)"><i class="fa fa-trash"></i> DELETE</button>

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