<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT TRAVEL ORDER APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> TRAVEL REFFERENCE NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.TravelOrderApplication.reference" data-validation-engine="validate[required]" disabled="">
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
                  <td class="text-left uppercase">{{ data.TravelOrderApplication.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.TravelOrderApplication.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.TravelOrderApplication.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> OFFICE ORDER <i class="required">*</i></label>
              <input type="text" class="form-control uppercase"  ng-model="data.TravelOrderApplication.office_order" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DESTINATION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase"  ng-model="data.TravelOrderApplication.destination" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelOrderApplication.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEPARTURE DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelOrderApplication.date_departure" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> RETURN DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.TravelOrderApplication.date_return" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TRAVEL PURPOSE <i class="required">*</i></label>
              <textarea class="form-control uppercase"  ng-model="data.TravelOrderApplication.purpose" data-validation-engine="validate[required]"></textarea>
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