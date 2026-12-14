<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD ADVANCES</div>
  <div class="panel-body">
    <form id="form">
      
      <div class="row">

      <!--   <div class="col-md-6">
          <div class="form-group">          
            <label class="uppercase">PROJECT <i class="required">*</i></label>
            <select selectize id="select-id" ng-model="data.project_id" ng-options="opt.id as opt.value for opt in projects" data-validation-engine="validate[required]"></select>
          </div>
        </div>    -->

        <div class="col-md-6">
          <div class="form-group">
            <label>EMPLOYEE</label>
            <select selectize id="employee" ng-model="data.Meal.employee_id" ng-options="opt.id as opt.value for opt in employees">
              <option value=""></option>
            </select>
          </div>
        </div>


      </div>
      
       <h3 class="table-top-title">CASH ADVANCE</h3> 
      <div class="row">

        <!--<div class="col-md-4">-->
        <!--  <div class="form-group">-->
        <!--    <label>TYPE<i class="required">*</i></label>-->
        <!--    <select selectize id="type" ng-model="data.CashAdvance.type" data-validation-engine="validate[required]">-->
        <!--        <option value=""></option>-->
        <!--        <option value="1">CASH ADVANCE</option>-->
        <!--        <option value="2">VALE</option>-->
        <!--        <option value="3">MEAL</option>-->
        <!--    </select>-->
        <!--  </div>-->
        <!--</div>-->

        <div class="col-md-6">
          <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" data-date-end-date="0d" id="date_advance" ng-model="data.CashAdvance.date">
            </div>
        </div>

        <!--<div class="clearfix"></div>-->
        
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT</label>
            <input amount type="text" class="form-control" ng-model="data.CashAdvance.amount">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT DEDUCTION/PAYROLL</label>
            <input amount type="text" class="form-control" ng-model="data.CashAdvance.deduct">
          </div>
        </div>
      </div>

     <div class="clearfix"></div>
    <hr>

      <h3 class="table-top-title">VALE</h3>
      <div class="row">
        <!--<div class="col-md-6">-->
        <!--  <div class="form-group">-->
        <!--    <label>EMPLOYEE</label>-->
        <!--    <select selectize ng-model="data.Vale.employee_id" ng-options="opt.id as opt.value for opt in employees">-->
        <!--      <option value=""></option>-->
        <!--    </select>-->
        <!--  </div>-->
        <!--</div>-->

        <div class="col-md-6">
          <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" data-date-end-date="0d" id="date_vale" ng-model="data.Vale.date">
            </div>
        </div>

        <!--<div class="clearfix"></div>-->
        
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT</label>
            <input amount type="text" class="form-control" ng-model="data.Vale.amount">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT DEDUCTION/PAYROLL</label>
            <input amount type="text" class="form-control" ng-model="data.Vale.deduct">
          </div>
        </div>
      </div>  

    <div class="clearfix"></div>
    <hr>

      <h3 class="table-top-title">MEALS</h3>
      <div class="row">
        <!--<div class="col-md-6">-->
        <!--  <div class="form-group">-->
        <!--    <label>EMPLOYEE</label>-->
        <!--    <select selectize ng-model="data.Meal.employee_id" ng-options="opt.id as opt.value for opt in employees">-->
        <!--      <option value=""></option>-->
        <!--    </select>-->
        <!--  </div>-->
        <!--</div>-->

        <div class="col-md-6">
          <div class="form-group">  
              <label>DATE</label>
              <input type="text" class="form-control" data-date-end-date="0d" id="date_meal" ng-model="data.Meal.date">
            </div>
        </div>

        <!--<div class="clearfix"></div>-->
        
        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT</label>
            <input amount type="text" class="form-control" ng-model="data.Meal.amount">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>AMOUNT DEDUCTION/PAYROLL</label>
            <input amount type="text" class="form-control" ng-model="data.Meal.deduct">
          </div>
        </div>
      </div>
    </form>
    
    <div class="clearfix"></div>
    <hr>
        
    <div class="row">
      <div class="col-md-3 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()"><i class="fa fa-save"></i> SAVE</button>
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