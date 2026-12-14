<?php if (hasAccess('trainers/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT TRAINER/PROVIDER </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Trainer.name" data-validation-engine="validate[required]">
            </div>
          </div>
      </form>
     </div>  
    <div class="modal-footer">
      <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="update()">SAVE</button>
    </div>
  </div>
</div>
<?php endif ?>