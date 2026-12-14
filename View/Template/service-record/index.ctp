<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SERVICE RECORD PRINTING </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
        
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr class="bg-info">
              <th class="text-center">EMPLOYEE NUMBER</th>
              <th class="text-center">NAME</th>
              <th class="text-center">POSITION</th>
              <th class="text-center">DATE HIRED</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in employees">
              <td class="text-center uppercase">{{ data.employeeNumber }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-left uppercase">{{ data.title }}</td>
              <td class="text-center uppercase">{{ data.date_hired }}</td>
              <td class="text-center">
                <div class="btn-group btn-group-xs">
                    <a href="#/service-record/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>          
                    <!-- <a href="#/service-record/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>     -->
                </div>
              </td>
            </tr>
          </tbody>
          <tbody ng-if="employees == ''">
            <td colspan="7" class="text-center">No data available</td>
          </tbody>
        </table>
      </div>
    </div>
    <div class="clearfix"></div>
  </div>
</div>


