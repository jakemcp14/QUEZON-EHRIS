<?php if (hasAccess('position/add', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW POSITION </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> POSITION TITLE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.PlantillaPosition.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> ITEM NUMBER <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPosition.item_number_id" ng-options="opt.id as opt.value for opt in items" data-validation-engine="validate[required]" ng-change="getItem(data.PlantillaPosition.item_number_id)">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> JOB GRADE <i class="required">*</i></label>
                <select class="form-control" ng-change="getSalary()" ng-model="data.PlantillaPosition.salary_grade_id" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> STEPS <i class="required">*</i></label>
                <select class="form-control" ng-change="getSalary()" ng-model="data.PlantillaPosition.step" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">STEP 1</option>
                  <option value="2">STEP 2</option>
                  <option value="3">STEP 3</option>
                  <option value="4">STEP 4</option>
                  <option value="5">STEP 5</option>
                  <option value="6">STEP 6</option>
                  <option value="7">STEP 7</option>
                  <option value="8">STEP 8</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> OFFICE </label>
                <select class="form-control" ng-model="data.PlantillaPosition.office_id" ng-options="opt.id as opt.value for opt in office" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> PLACE OF ASSIGNMENTS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.PlantillaPosition.place_assignment" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> UNIT </label>
                <select class="form-control" ng-model="data.PlantillaPosition.unit">
                  <option value=""></option>
                  <option value="Province">Province</option>
                  <option value="City">City</option>
                  <option value="Municipality">Municipality</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> CLASS </label>
                <select class="form-control" ng-model="data.PlantillaPosition.class">
                  <option value=""></option>
                  <option value="1st Class">1st Class</option>
                  <option value="2nd Class">2nd Class</option>
                  <option value="3rd Class">3rd Class</option>
                  <option value="4th Class">4th Class</option>
                  <option value="5th Class">5th Class</option>
                  <option value="6th Class">6th Class</option>
                  <option value="Special">Special</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> ORGANIZATION </label>
                <!-- <input type="text" class="form-control uppercase" ng-model="data.PlantillaPosition.lgu" ng-init = "data.PlantillaPosition.lgu = 'LBP Insurance Brokerage, Inc.'" data-validation-engine="validate[required]"> -->
                <input type="text" class="form-control uppercase" ng-model="data.PlantillaPosition.lgu">
              </div>
            </div>

            <div class="clearfix"></div>
            <hr>
            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
              <table class="table table-bordered text-center">
                <tr>
                  <th colspan="2">QUALIFICATION STANDARS</th>
                </tr>
                <tr>
                  <th class="text-left" style="width: 20%"> EDUCATIONAL BACKGROUND </th>
                  <td>
                    <div class="form-group">
                      <textarea type="text" class="form-control" ng-model="data.PlantillaPosition.education"></textarea>
                    </div>
                  </td>
                </tr>
                <tr>
                  <th class="text-left"> PROFESSIONAL EXPERIENCE </th>
                  <td>
                    <div class="form-group">
                      <textarea type="text" class="form-control" ng-model="data.PlantillaPosition.experience"></textarea>
                    </div>
                  </td>
                </tr>
                <tr>
                  <th class="text-left"> SKILLS REQUIRED </th>
                  <td>
                    <div class="form-group">
                      <textarea type="text" class="form-control" ng-model="data.PlantillaPosition.training"></textarea>
                    </div>
                  </td>
                </tr>
                <tr>
                  <th class="text-left"> KNOWLEDGE REQUIRED </th>
                  <td>
                    <div class="form-group">
                      <textarea type="text" class="form-control" ng-model="data.PlantillaPosition.competency"></textarea>
                    </div>
                  </td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> DATE ADDED <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.PlantillaPosition.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> REMARKS <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.PlantillaPosition.remarks" data-validation-engine="validate[required]"></textarea>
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