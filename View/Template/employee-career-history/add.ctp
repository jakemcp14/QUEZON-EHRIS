<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW EMPLOYEE CAREER HISTORY </div>
    	<div class="panel-body">
    		<div class="col-md-12">
  	  		<form id="form">
        		<div class="row">
              <div class="col-md-4" >
                <div class="form-group">
                  <label>NAME <i class="required">*</i></label>
                    <select  selectize ng-change="getName(data.EmployeeCareerHistory.employee_id)" ng-model="data.EmployeeCareerHistory.employee_id" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
                      <option value=""></option>
                    </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>START DATE <i class="required">*</i></label>
                  <input type="text" class="form-control datepicker" ng-model="data.EmployeeCareerHistory.start_date" data-validation-engine="validate[required]">         
                </div> 
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>END DATE <i class="required">*</i></label>
                  <input type="text" class="form-control datepicker" ng-model="data.EmployeeCareerHistory.end_date" data-validation-engine="validate[required]">                
                </div>    
              </div>
              <div class="clearfix"></div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>POSITION <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="data.EmployeeCareerHistory.position" data-validation-engine="validate[required]">
                </div>
              </div>
        			<div class="col-md-4">
                <div class="form-group">
                  <label>COMPANY <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="data.EmployeeCareerHistory.company" data-validation-engine="validate[required]">
                </div>
              </div>
        			<div class="col-md-4"> 
        				<div class="form-group">
          				<label>DUTY <i class="required">*</i></label>
          				<textarea class="form-control" ng-model="data.EmployeeCareerHistory.duty"></textarea>
        				</div>
        			</div>
            </div>
      		</form>
				  <div class="clearfix">
			  	<hr>
					<div class="row">
						<div class="col-md-4 pull-right">
							<button class="btn btn-primary pull-right btn-sm btn-min" ng-click="save()"> SAVE</button>
						</div>
					</div>
    			</div>
    		</div>
  		</div>
  		</div>
	</div>
</div>
