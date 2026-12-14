<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE ACCOUNT </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label> ACCOUNT CODE <i class="required">*</i></label>
              <input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Account.code2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> SL CODE <i class="required">*</i></label>
              <input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Account.sl_code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ACCOUNT TITLE <i class="required">*</i></label>
              <input type="text" class="form-control" data-validation-engine="validate[required]" ng-model="data.Account.name">
            </div>
          </div>
        </div>
      </form>
      <hr>
      <div class="row">
        <div class="col-md-3 pull-right">
          <button class="btn btn-primary btn-sm btn-block save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
  #account-type-id {
    display: block !important;
    height: 0px;
    visibility: hidden;
    border: none;
  }
</style>
<script>
$('#form').validationEngine('attach');
</script>
