<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD AUTHORITY TO RENDER OVERTIME </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AuthorityToRenderOvertime.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AuthorityToRenderOvertime.date"  data-validation-engine="validate[required]">
            </div>
          </div>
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
                  <td class="text-left uppercase">{{ data.AuthorityToRenderOvertime.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.AuthorityToRenderOvertime.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.AuthorityToRenderOvertime.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AuthorityToRenderOvertime.date_requested"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> TIME IN <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.AuthorityToRenderOvertime.time_in" data-validation-engine="validate[required]" id="time">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> TIME OUT <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.AuthorityToRenderOvertime.time_out" data-validation-engine="validate[required]" id="time">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PURPOSE <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.AuthorityToRenderOvertime.purpose"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <p><strong>Overtime work shall not be allowed under the following circumstances:</strong></p>
            <p>1. When the employee reported late or/and left early from work for a total of one (1) hour or more.</p>
            <p>2. When the employee has been absent for half day on the same day.</p>
            <p>3. When the employee has been absent on the day immediately preceding the day when the overtime will be rendered.</p>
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
