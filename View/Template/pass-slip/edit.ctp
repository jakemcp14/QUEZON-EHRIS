<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PASS SLIP APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>REFERENCE NUMBER<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.PassSlip.ref_no" data-validation-engine="validate[required]" disabled="">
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
                  <td class="text-left uppercase">{{ data.PassSlip.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.PassSlip.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.PassSlip.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PassSlip.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> REASON <i class="required">*</i></label>
              <select class="form-control " ng-model="data.PassSlip.reason" data-validation-engine="validate[required]">
                <option value="activity">OFFICIAL ACTIVITY</option>
                <option value="reason">PERSONAL REASON</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>PURPOSE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.PassSlip.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEPARTURE DATE <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PassSlip.leave_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEPARTURE TIME (OFFICE) <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.PassSlip.leave_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE OF RETURN <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PassSlip.return_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIME OF RETURN <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.PassSlip.return_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>
