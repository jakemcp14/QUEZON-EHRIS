<?php if (hasAccess('permission management/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW PERMISSION</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">

        <div class="col-md-6">
          <div class="form-group">
            <label>Module <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Permission.module" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Action <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Permission.action" data-validation-engine="validate[required]">
          </div>
        </div>
      </div>

      <div class="clearfix"></div>
      <hr>

      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('settings - permissions/add', $currentUser)): ?> 
            <button class="btn btn-primary btn-sm btn-min" ng-click="save()">SAVE</button>
          <?php endif ?>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endif ?>