<?php if (hasAccess('type of incentive/add', $currentUser)): ?>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT TYPE OF INCENTIVE </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">

            <div class="col-md-12">
              <div class="form-group">
                <label> TYPE OF INCENTIVE <i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.TypeOfIncentive.name" data-validation-engine="validate[required]">
              </div>
            </div>

          </div>  
        </form>
        <hr>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>


          

