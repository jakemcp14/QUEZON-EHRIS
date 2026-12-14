<!-- 01-BE05 START -->
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT CUSTOMER LOG</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.CustomerLog.name" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>DEPARTMENT<i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.CustomerLog.department" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label>CONCERN <i class="required">*</i></label>
            <textarea class="form-control" ng-model="data.CustomerLog.concern" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>

        <div class="clearfix"></div>
        <hr>
        

        <div class="col-md-3 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      

      </div>
    </form>
  </div>
</div>
<!-- 01-BE05 END -->

