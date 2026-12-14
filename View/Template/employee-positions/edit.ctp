<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYEE POSITION</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>POSITION NAME <i class="required">*</i></label>
            <input type="text" class="form-control | uppercase" ng-model="data.EmployeePosition.name" data-validation-engine="validate[required]">
          </div>
        </div>  
        <div class="col-md-6">
          <div class="form-group">
            <label>Department <i class="required">*</i></label>
            <select class="form-control" ng-model="data.EmployeePosition.departmentId" ng-options="opt.id as opt.value for opt in departments" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div> 
      </div><!-- ./row -->
    </form><!-- /form -->
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="pull-right" style="margin-right:  15px;">
   
        <button class="btn btn-primary btn-sm btn-min" id="save" ng-click="update()">SAVE</button>
     
        <br/>
      </div>
    </div>
  </div>
</div>
