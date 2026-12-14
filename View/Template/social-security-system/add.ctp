<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>SALARY RANGE FROM <i class="required">*</i></label>
            <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.salaryRange1" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>SALARY RANGE TO <i class="required">*</i></label>
            <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.salaryRange2" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> EMPLOYEE COMPENSATION <i class="required">*</i></label>
            <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.employee_compensation" ng-change = "compute(data.SocialSecuritySystem.employee_compensation)" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> MANDATORY PROVIDENT FUND <i class="required">*</i></label>
            <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.provident_fund" ng-change = "computaTotals(data.SocialSecuritySystem.provident_fund)" data-validation-engine="validate[required]">
          </div>
        </div>                  
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr>
              <th class="text-center" colspan="3">REGULAR SOCIAL SECURITY</th>   
              <th class="text-center" colspan="3">EMPLOYEES COMPENSATION</th>   
              <th class="text-center" colspan="3">MANDATORY PROVIDENT</th>   
              <th class="text-center" colspan="3">TOTAL</th>                                          
            </tr>
            <tr>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
            </tr>                         
          </thead>
          <tbody>
            <tr>
              <td class="text-center">{{ data.SocialSecuritySystem.er_regular | number : 2 }}</td>
              <td class="text-center">{{ data.SocialSecuritySystem.ee_regular | number: 2 }}</td>
              <td class="text-center">{{ data.SocialSecuritySystem.total_regular | number: 2 }}</td>
              <td class="text-center">
                <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.er_employee" ng-change = "computeEmployee()">
              </td>
              <td class="text-center">
                <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.ee_employee" ng-change = "computeEmployee()">
              </td>
              <td class="text-center">{{ data.SocialSecuritySystem.total_employee | number: 2 }}</td>  
              <td class="text-center">
                <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.er_mandatory" ng-change = "computeMandatory()">
              </td>
              <td class="text-center">
                <input type="text" decimal class="form-control" ng-model="data.SocialSecuritySystem.ee_mandatory" ng-change = "computeMandatory()">
              </td>            
              <td class="text-center">{{ data.SocialSecuritySystem.total_mandatory | number: 2 }}</td>              
              <td class="text-center">{{ data.SocialSecuritySystem.total_ee | number: 2 }}</td>
              <td class="text-center">{{ data.SocialSecuritySystem.total_er | number: 2 }}</td>              
              <td class="text-center">{{ data.SocialSecuritySystem.total | number: 2 }}</td>     
            </tr>
          </tbody>
        </table>
      </div>
      </div>
    </form> 
    <div class="row">
      <div class="pull-right" style="margin-right:  15px;">
  
        <button class="btn btn-primary btn-sm btn-min" id="save" ng-click="save()">SAVE</button>
 
      </div>
    </div>
  </div>
</div>

