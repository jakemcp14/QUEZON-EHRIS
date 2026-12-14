<?php if (hasAccess('factor management/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW FACTOR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> FACTOR NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Factor.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FACTOR DESCRIPTION <i class="required">*</i></label>
              <textarea class="form-control" ng-model="data.Factor.description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> OPTIONAL BONUS FACTOR <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Factor.optional_factor" data-validation-engine="validate[required]" ng-init="data.Factor.optional_factor = 0">
                <option value=""></option>
                <option value="0">NO</option>
                <option value="1">YES</option>
              </select>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save();">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 