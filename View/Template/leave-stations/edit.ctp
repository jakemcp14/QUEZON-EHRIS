<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PERMIT TO LEAVE STATION </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>REFERENCE NUMBER<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.LeaveStation.ref_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="clearfix"></div><hr>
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
                  <td class="text-left uppercase">{{ data.LeaveStation.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.LeaveStation.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.LeaveStation.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>CONTACT NUMBER<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.LeaveStation.contact_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>LEAVE STATION DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.leave_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN STATION DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.return_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>DESIGNATION<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.LeaveStation.designation" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>LEAVE STATION TIME<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.LeaveStation.leave_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN STATION TIME<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.LeaveStation.return_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>PURPOSE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.LeaveStation.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>ADDRESS DURING ABSENCE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.LeaveStation.address" data-validation-engine="validate[required]"></textarea>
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