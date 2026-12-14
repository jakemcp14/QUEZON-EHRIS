<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PASCO APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> PASCO REFFERENCE NO. <i class="required"></i></label>
              <input type="text" class="form-control uppercase" disabled ng-model="data.PascoApplication.ref_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PascoApplication.employee_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NAME <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PascoApplication.employee_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESIGNATION <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PascoApplication.designation" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.PascoApplication.contact_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PascoApplication.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> COMPENSATION TYPE <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PascoApplication.compensation" data-validation-engine="validate[required]">
                <option value="Base Pay">BASE PAY</option>
                <option value="Commissions">COMMISSIONS</option>
                <option value="Overtime Pay">OVERTIME PAY</option>
                <option value="Bonuses, Profit Sharing, Merit Pay">BONUSES, PROFIT SHARING, MERIT PAY</option>
                <option value="Stock Options">STOCK OPTION</option>
                <option value="Allowance">ALLOWANCE</option>
                <option value="Benefits">BENEFITS</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>DEPARTURE DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PascoApplication.departure_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PascoApplication.return_date" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label>DESTINATION<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.PascoApplication.destination" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>PURPOSE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.PascoApplication.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>  
      </form>
      <div class="clearfix"></div><hr>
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