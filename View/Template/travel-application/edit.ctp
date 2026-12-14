<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT TRAVEL ORDER APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> TRAVEL REFFERENCE NO. <i class="required"></i></label>
              <input type="text" class="form-control uppercase" disabled ng-model="data.TravelApplication.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.TravelApplication.emp_num" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NAME <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.TravelApplication.employee_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESIGNATION <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.TravelApplication.designation" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control uppercase" ng-model="data.TravelApplication.contact" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> TRAVEL PURPOSE <i class="required">*</i></label>
              <input type="text" class="form-control uppercase"  ng-model="data.TravelApplication.purpose" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DESTINATION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase"  ng-model="data.TravelApplication.destination" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelApplication.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEPARTURE DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelApplication.date_departure" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> RETURN DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelApplication.date_return" data-validation-engine="validate[required]">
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