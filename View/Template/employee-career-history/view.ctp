<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">

        <table class="table table-striped">
          <tr>
            <th style="width:10%"> NAME : </th>
            <td style="width:40%" class="text-uppercase italic">{{ data.EmployeeCareerHistory.name }}</td>
            <th style="width:10%"> START DATE : </th>
            <td style="width:40%" class="text-uppercase italic">{{ data.EmployeeCareerHistory.start_date }}</td>
          </tr>
          <tr>  
            <th> END DATE : </th>
            <td class="text-uppercase italic">{{ data.EmployeeCareerHistory.end_date}}</td>
            <th> POSITION : </th>
            <td class="text-uppercase italic">{{ data.EmployeeCareerHistory.position}}</td>
          </tr>
          <tr>  
            <th> COMPANY : </th>
            <td class="text-uppercase italic">{{ data.EmployeeCareerHistory.company}}</td>
            <th> DUTY : </th>
            <td class="text-uppercase italic">{{ data.EmployeeCareerHistory.duty}}</td>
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

          <a href="#/employee-career-history/edit/{{ data.EmployeeCareerHistory.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <button class="btn btn-danger btn-min" ng-click="remove(data.EmployeeCareerHistory)"><i class="fa fa-trash"></i> DELETE</button>

        </div> 
      </div>
    </div>
  </div>
</div>