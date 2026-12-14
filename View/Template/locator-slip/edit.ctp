<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT LOCATOR SLIP </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.LocatorSlip.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.LocatorSlip.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.LocatorSlip.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.LocatorSlip.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.LocatorSlip.date_filed"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE NEEDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.LocatorSlip.date_needed"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">  
            <div class="form-group">
              <label> TIME NEEDED </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="data.LocatorSlip.time_needed" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PURPOSE <i class="required">*</i></label>
              <textarea type="text" class="form-control " ng-model="data.LocatorSlip.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESTINATION <i class="required">*</i></label>
              <input type="text" class="form-control " ng-model="data.LocatorSlip.destination" data-validation-engine="validate[required]">
            </div>
          </div>
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>