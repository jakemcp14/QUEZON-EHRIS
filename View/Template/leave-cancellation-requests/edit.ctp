<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT LEAVE CANCELLATION REQUEST </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.LeaveCancellationRequest.reference" data-validation-engine="validate[required]" disabled="">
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
                  <td class="text-left uppercase">{{ data.LeaveCancellationRequest.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.LeaveCancellationRequest.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.LeaveCancellationRequest.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE OF APPLICATION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.LeaveCancellationRequest.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> LEAVE APPLICATIONS <i class="required">*</i></label>
              <select  class="form-control" ng-change="getLeaveApplicationRef(data.LeaveCancellationRequest.leave_application_id)" ng-model="data.LeaveCancellationRequest.leave_application_id" ng-options="opt.id as opt.value for opt in applications" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REASON <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="data.LeaveCancellationRequest.reason" data-validation-engine="validate[required]"></textarea>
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