<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW POSITION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> Name : </dt>
          <dd>{{ data.EmployeePosition.name }}</dd>
          <dt> Department : </dt>
          <dd>{{ data.Department.name }}</dd>
        </dl>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right btn btn-group btn-sm"> 
         
          <a href="#/employee-positions/edit/{{ data.EmployeePosition.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
      
          <a href="javascript:void(0)" ng-click="remove(data.EmployeePosition)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
      
        </div>
      </div> 

    </div>
  </div>
</div>


