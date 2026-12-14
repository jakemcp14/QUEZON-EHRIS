<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PASS SLIP APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE NUMBER <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.PassSlip.ref_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PassSlip.emp_num" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NAME <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PassSlip.employee_name" data-validation-engine="validate[required]">
            </div>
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
          <div class="col-md-3">
            <div class="form-group">
              <label>TIME OF DEPARTURE FROM OFFICE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.PassSlip.leave_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIME OF RETURN <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.PassSlip.return_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>DEPARTURE DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PassSlip.leave_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PassSlip.return_date" data-validation-engine="validate[required]">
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
