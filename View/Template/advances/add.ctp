<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD ADVANCES</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
          <label>EMPLOYEE TYPE</label>
            <select class="form-control uppercase input-sm text-center" ng-model="selectEmployee" data-validation-engine="validate[required]">
              <option value="">SELECT EMPLOYEE TYPE</option>
              <option value="staff">STAFF</option>
              <option value="manpower">MANPOWER</option>
            </select>
          </div>
        </div>
        <div ng-hide="selectEmployee == 'manpower'">
          <div class="col-md-6">
            <div class="form-group">
              <label>EMPLOYEE</label>
              <select selectize id="employee" ng-model="data.employee_id" ng-options="opt.id as opt.value for opt in employees" >
  		          <option value=""></option>
  		        </select>
            </div>
          </div>
        </div>
        <div ng-show="selectEmployee == 'manpower'">
          <div class="col-md-6">
            <div class="form-group">
              <label>MANPOWER</label>
              <select selectize id="employee" ng-model="data.labor_id" ng-options="opt.id as opt.value for opt in labors">
                <option value=""></option>
              </select>
            </div>
          </div>
        </div>     
      </div>
      

      <div ng-show="selectEmployee == 'staff'">  
        <h3 class="table-top-title">CASH ADVANCE</h3> 
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" id="date_advance" ng-model="data.CashAdvance.date">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT</label>
              <input decimal type="text" class="form-control" ng-model="data.CashAdvance.amount">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT DEDUCTION/PAYROLL</label>
              <input decimal type="text" class="form-control" ng-model="data.CashAdvance.deduct">
            </div>
          </div>
        </div>
       <div class="clearfix"></div> <hr>
      </div>
      <div ng-show="selectEmployee == 'manpower'">  
        <h3 class="table-top-title">VALE 1</h3>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" id="date_vale" ng-model="data.Vale.date">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT</label>
              <input decimal type="text" class="form-control" ng-model="data.Vale.amount">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT DEDUCTION/PAYROLL</label>
              <input decimal type="text" class="form-control" ng-model="data.Vale.deduct">
            </div>
          </div>
        </div>  
        <h3 class="table-top-title">VALE 2</h3>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" id="date_vale2" ng-model="data.Vale2.date">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT</label>
              <input decimal type="text" class="form-control" ng-model="data.Vale2.amount">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>AMOUNT DEDUCTION/PAYROLL</label>
              <input decimal type="text" class="form-control" ng-model="data.Vale2.deduct">
            </div>
          </div>
        </div> 
      </div>  
      <div class="clearfix"></div><hr>
      <h3 class="table-top-title">MEALS</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" id="date_meal" ng-model="data.Meal.date">
            </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT</label>
            <input decimal type="text" class="form-control" ng-model="data.Meal.amount">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT DEDUCTION/PAYROLL</label>
            <input decimal type="text" class="form-control" ng-model="data.Meal.deduct">
          </div>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <h3 class="table-top-title">STORE</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">  
            <label>DATE</label>
            <input type="text" class="form-control" id="date_store" ng-model="data.Store.date">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT</label>
            <input decimal type="text" class="form-control" ng-model="data.Store.amount">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT DEDUCTION/PAYROLL</label>
            <input decimal type="text" class="form-control" ng-model="data.Store.deduct">
          </div>
        </div>
      </div>      
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-3 pull-right">
   
        <button class="btn btn-primary btn-sm btn-block" id="save" ng-click="save()"><i class="fa fa-save"></i> SAVE</button>
    
      </div>
    </div>
  </div>
</div>

<style>
 #employee, #type
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }
</style>