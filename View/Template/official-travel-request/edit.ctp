<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT OFFICIAL TRAVEL PURPOSE SHEET AUTHORIZATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.OfficialTravelRequest.reference" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div>
          <hr>
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.OfficialTravelRequest.emp_num }}</td>
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.OfficialTravelRequest.employee_name }}</td>
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.OfficialTravelRequest.position }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div>
          <hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DESTINATION <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.destination" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ADDRESS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.address" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PURPOSE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.OfficialTravelRequest.instruction" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Deliver letter/policy">Deliver letter/policy</option>
                <option value="Get policy/endorsement/bond">Get policy/endorsement/bond</option>
                <option value="Deliver check/s; Issue OR">Deliver check/s; Issue OR</option>
                <option value="Collect check/s; Issue OR">Collect check/s; Issue OR</option>
                <option value="Mimeograph Service">Mimeograph Service</option>
                <option value="Mail letter/s">Mail letter/s</option>
                <option value="Buy postage Stamp">Buy postage Stamp</option>
                <option value="Send telegram">Send telegram</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OTHER PURPOSE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.other_instruction" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> ETD DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.etd_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> ETD TIME <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.OfficialTravelRequest.etd_time" data-validation-engine="validate[required]" id="time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> ETA DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.eta_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> ETA TIME <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.OfficialTravelRequest.eta_time" data-validation-engine="validate[required]" id="time">
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div>
      <hr>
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