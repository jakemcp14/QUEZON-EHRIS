<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> NAME : </dt>
          <dd>{{ data.Training.name}}</dd>
          <dt> LOCATION : </dt>
          <dd>{{ data.Training.room }}</dd>
          <dt> DESCRIPTION : </dt>
          <dd>{{ data.Training.description }}</dd>
          <dt> DATE : </dt>
          <dd>{{ data.Training.date }}</dd>
        </dl>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered text-center">
          <tr class="bg-info">
            <th class="w30px">#</th>
            <th class="text-center"> ATTENDEES </th>
            <th class="text-center"> DEPARTMENT </th>
          </tr>
          <tr ng-repeat="sub in data.EmployeeTraining">
            <td>{{ $index +1 }}</td>
            <td class="text-left uppercase">{{ sub.name }}</td>
            <td class="text-left uppercase">{{ sub.department }}</td>
          </tr>
          <tr ng-if="data.EmployeeSeminar == ''">
            <td colspan="3">No data available.</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right"> 
       
          <a href="#/trainings/edit/{{ data.Training.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
       
          <a href="javascript:void(0)" ng-click="removeTraining(data.Training)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
        </div>
      </div>
    </div>
  </div>
</div>



