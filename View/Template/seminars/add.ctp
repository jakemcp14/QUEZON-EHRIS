<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW SEMINAR</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Seminar.name" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> LOCATION <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Seminar.location" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.Seminar.date" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-12">
          <div class="form-group">
            <label> DESCRIPTION <i class="required">*</i></label>
            <textarea type="text" class="form-control" ng-model="data.Seminar.description" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
        <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <button type="button" class="btn btn-primary btn-xs btn-block" ng-click="addEmployee()"><i class="fa fa-plus"></i> ADD ATTENDEE</button>
          </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered text-center">
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="text-center"> ATTENDEES </th>
              <th class="text-center"> DEPARTMENT </th>
              <th class="w50px"></th>
            </tr>
            <tr ng-repeat="sub in data.EmployeeSeminar">
              <td>{{ $index +1 }}</td>
              <td class="text-left uppercase">{{ sub.name }}</td>
              <td class="text-left uppercase">{{ sub.department }}</td>
              <td>
                <a class="btn btn-danger btn-xs" title="DELETE" ng-click="removeEmployee($index)"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
            <tr ng-if="data.EmployeeSeminar == ''">
              <td colspan="4">No data available.</td>
            </tr>
          </table>
        </div>
      </div>
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-3 pull-right">
        <button class="pull-right btn btn-primary btn-sm btn-min" id="save" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>


<!-- add employee -->
<div class="modal fade" id="add-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD ATTENDEES</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <th class="w30px">#</th>
            <th>EMPLOYEES</th>
            <th>DEPARTMENT</th>
          </thead>
          <tbody>
            <tr ng-repeat="optEmployee in employees | filter : {done : 0}">
              <td>
                <input icheck type="checkbox" ng-init="optEmployee.selected = false" ng-model="optEmployee.selected">
              </td>
              <td class="uppercase text-left">{{ optEmployee.value }}</td>
              <td class="uppercase text-left">{{ optEmployee.department }}</td>  
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveEmployee()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- .add permission -->