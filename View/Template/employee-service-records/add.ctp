<div>

  <div class="panel panel-primary">

    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW EMPLOYEE SERVICE RECORD </div>

    	<div class="panel-body">

    		<div class="col-md-12">

  	  		<form id="form">

        		<div class="row">

              <div class="col-md-4">
      
                <div class="form-group">
    
                  <label>NAME <i class="required">*</i></label>

                    <input type="text" class="form-control" ng-model="data.EmployeeServiceRecord.customer_name" data-validation-engine="validate[required]">
    
                 <!--  <select class="form-control" ng-model="data.EmployeeServiceRecord.customer_name" ng-options="opt.id as opt.value for opt in customer_name" 
                  data-validation-engine="validate[required]">
                  
                    <option value=""></option>
                  
                  </select> -->
   
                </div>
     
              </div>

              <div class="col-md-4">

                <div class="form-group">

                  <label>SERVICE FROM <i class="required">*</i></label>

                  <input type="text" class="form-control datepicker" ng-model="data.EmployeeServiceRecord.service_from" data-validation-engine="validate[required]">
                
                </div>
    
              </div>

              <div class="col-md-4">

                <div class="form-group">

                  <label>SERVICE TO <i class="required">*</i></label>

                  <input type="text" class="form-control datepicker" ng-model="data.EmployeeServiceRecord.service_to" data-validation-engine="validate[required]">
                
                </div>
    
              </div>

              <div class="col-md-4">

                <div class="form-group">

                  <label>DESIGNATION <i class="required">*</i></label>

                  <input type="text" class="form-control" ng-model="data.EmployeeServiceRecord.designation" data-validation-engine="validate[required]">

                </div>

              </div>

        			<div class="col-md-4">
      
                <div class="form-group">
    
                  <label>STATUS <i class="required">*</i></label>
    
                  <select class="form-control" ng-model="data.EmployeeServiceRecord.status" data-validation-engine="validate[required]">
                  
                    <option value=""></option>
                    <option value="Regular">REGULAR</option>
                    <option value="Permanent">PERMANENT</option>
                    <option value="Contractual">CONTRACTUAL</option>
              
                  </select>
   
                </div>
     
              </div>
      
        			<div class="col-md-4">
    
        				<div class="form-group">
  
          				<label>SALARY <i class="required">*</i></label>
  
          				<input type="text" class="form-control" ng-model="data.EmployeeServiceRecord.salary" data-validation-engine="validate[required]">
  
        				</div>

        			</div>

              <div class="col-md-4">

                <div class="form-group">

                  <label>PLACE OF ASSIGNMENT <i class="required">*</i></label>

                  <input type="text" class="form-control" ng-model="data.EmployeeServiceRecord.place_of_assignment" data-validation-engine="validate[required]">

                </div>

              </div>

        			<div class="col-md-4">

                <div class="form-group">

                  <label>BRANCH <i class="required">*</i></label>

                  <input type="text" class="form-control" ng-model="data.EmployeeServiceRecord.branch" data-validation-engine="validate[required]">

                </div>

              </div>

              <div class="col-md-4">

                <div class="form-group">

                  <label>SEPARATION DATE <i class="required">*</i></label>

                  <input type="text" class="form-control datepicker" ng-model="data.EmployeeServiceRecord.separation_date" data-validation-engine="validate[required]">
                
                </div>
    
              </div>

              <div class="col-md-12">

                <div class="form-group">

                  <label>SEPARATION CAUSE <i class="required">*</i></label>

                    <textarea class="form-control" ng-model="data.EmployeeServiceRecord.separation_cause"></textarea>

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

<script>

  $('#form').validationEngine('attach');

  $('#formModal').validationEngine('attach');

  $('#editformModal').validationEngine('attach');

</script>