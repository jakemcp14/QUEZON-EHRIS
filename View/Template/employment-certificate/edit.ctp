<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYMENT CERTIFICATE REQUEST </div>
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
                  <td class="text-left uppercase">{{ data.EmploymentCertificate.employee_number }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.EmploymentCertificate.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> OFFICE </th>
                  <td class="text-left uppercase">{{ data.EmploymentCertificate.office }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.EmploymentCertificate.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.EmploymentCertificate.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Certificate Only">Certificate Only</option>
                <option value="Certificate with gross">Certificate with gross</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE REQUESTED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="date" ng-model="data.EmploymentCertificate.date_requested"  data-validation-engine="validate[required]">
            </div>
          </div>
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">UPDATE</button>
      </div>
    </div>
  </div>
</div>