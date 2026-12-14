<?php if (hasAccess('type of allowance/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SUB CATEGORY </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CATEGORY <i class="required">*</i></label>
              <select class="form-control" data-validation-engine="validate[required]" ng-model="data.PostSubCategory.CategoryId" ng-options="opt.id as opt.CategoryName for opt in categories">
                <option value = ""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUB CATEGORY NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PostSubCategory.Subcategory" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUB CATEGORY DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PostSubCategory.SubCatDescription" data-validation-engine="validate[required]">
            </div>
          </div>
        </div>  
      </form>
      <hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>


          

