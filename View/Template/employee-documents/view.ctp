<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">

        <table class="table table-striped">
          <tr>
            <th style="width:20%"> EMPLOYEE NAME : </th>
            <td style="width:30%" class="text-uppercase italic">{{ data.EmployeeDocument.name }}</td>
            <th style="width:20%"> DATE : </th>
            <td style="width:30%" class="text-uppercase italic">{{ data.EmployeeDocument.date }}</td>
          </tr>
          <tr>  
            <th> REMARKS : </th>
            <td  class="text-uppercase italic">{{ data.EmployeeDocument.remarks}}</td>
            <th></th>
            <td></td>
          </tr>
        </table>

      </div> 
     
      <div class="clearfix"></div>

      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class = "text-left" colspan="2">UPLOADED FILES</th>
            </tr>
            <tr>
              <th class="w30px text-center">#</th>
              <th class="text-center">FILE NAME</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="image in employeeDocumentImage">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="uppercase text-left">
                <a href="{{ image.imageSrc }}">{{ image.images }}</a>
            </tr>
          </tbody>
        </table>
      </div>

    </div>

    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">

          <a href="#/employee-documents/edit/{{ data.EmployeeDocument.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <button class="btn btn-danger btn-min" ng-click="remove(data.EmployeeDocument)"><i class="fa fa-trash"></i> DELETE</button>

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