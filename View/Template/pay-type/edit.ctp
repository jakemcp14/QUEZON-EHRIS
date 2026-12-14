<?php if (hasAccess('pay types/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PAY TYPE </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12" >
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PayType.name" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="MONTHLY SALARY">MONTHLY SALARY</option>
                <option value="OVERTIME">OVERTIME</option>
                <option value="ALLOWANCE">ALLOWANCE</option>
                <option value="MONETIZATION">MONETIZATION</option>
                <option value="INCENTIVE">INCENTIVE</option>
                <option value="STEP INCREMENT">STEP INCREMENT</option>
                <option value="PROMOTION">PROMOTION</option>
                <option value="BONUS">BONUS</option>
              </select>
            </div>
          </div>
          <div class="col-md-12" ng-show = "data.PayType.name == 'ALLOWANCE'">
            <div class="form-group">
              <label> TYPE OF ALLOWANCE <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PayType.type_id" ng-options="opt.id as opt.value for opt in allowances" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12" ng-show = "data.PayType.name == 'INCENTIVE'">
            <div class="form-group">
              <label> TYPE OF INCENTIVE <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PayType.type_id" ng-options="opt.id as opt.value for opt in incentives" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12" ng-show = "data.PayType.name == 'BONUS'">
            <div class="form-group">
              <label> TYPE OF BONUS <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PayType.type_id" ng-options="opt.id as opt.value for opt in bonus" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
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


          

