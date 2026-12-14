<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> EMPLOYEE #<i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.employee_num" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> FIRSTNAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.first_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> LASTNAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.last_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> EMAIL <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.email" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> CONTACT NUMBER <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.contact_no" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> USER NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Register.username" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> PASSWORD <i class="required">*</i></label>
                <input type="password" class="form-control" ng-model="data.Register.password" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> RE-TYPE PASSWORD <i class="required">*</i></label>
                <input type="password" class="form-control" ng-model="confirmPassword" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="clearfix"></div><hr>
          </div>  
        </form>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>




