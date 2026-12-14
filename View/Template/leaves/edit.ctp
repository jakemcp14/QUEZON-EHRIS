<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT LEAVE</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label class="uppercase"> EMPLOYEE <i class="required">*</i></label>
            <select selectize ng-change="getEmployeedata(data.Leave.employeeId)" ng-model="data.Leave.employeeId" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>        
        <div class="col-md-4">
          <div class="form-group">
            <label> POSITION <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Leave.position" disabled data-validation-engine="validate[required]">
          </div>
        </div>         
        <div class="col-md-4">
          <div class="form-group">
            <label> DEPARTMENT <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Leave.department" disabled data-validation-engine="validate[required]">
          </div>
        </div>        
        <div class="col-md-4">
          <div class="form-group">
            <label> LEAVE TYPE <i class="required">*</i></label>
            <select class="form-control" ng-model="data.Leave.leave_type" data-validation-engine="validate[required]">
              <option value></option>
              <option value="Vacation">Vacation</option>
              <option value="Sick">Sick</option>
              <option value="Maternity">Maternity</option>
              <option value="Emergency Leave">Emergency Leave</option>
              <option value="Paternity Leave">Paternity Leave</option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" id="date" class="form-control datepicker" ng-model="data.Leave.date_filed" ng-init="data.MaterialRequest..date = today" data-validation-engine="validate[required]">
          </div>
        </div>        
        <div class="col-md-4">
          <div class="form-group">
            <label>START DATE: <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.Leave.date" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>END DATE: <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.Leave.endDate" data-validation-engine="validate[required]">
          </div>
        </div>
      </div>
    </form>

    <div class="clearfix"></div><hr>

    <div class="row">
      <div class="col-md-3 pull-right">
        <button class="pull-right btn btn-primary btn-sm btn-min" id="save" ng-click="update()">SAVE</button>
      </div>
    </div>

  </div>
 
</div>
