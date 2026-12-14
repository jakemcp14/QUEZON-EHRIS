<?php if (hasAccess('salary schedule/edit', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SALARY SCHEDULE </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>JOB GRADE<i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.PlantillaSalarySchedule.step" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>DATE<i class="required">*</i></label>
                <input type="text-center" class="form-control datepicker" id="date" ng-model="data.PlantillaSalarySchedule.schedule" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>OFFICE<i class="required">*</i></label>
                <select ng-model="data.PlantillaSalarySchedule.office_id" class="form-control" ng-options="opt.id as opt.value for opt in offices">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>CATEGORY</label>
                <select ng-model="data.PlantillaSalarySchedule.category_id" class="form-control">
                  <option value="1"> MHO&VET </option>
                  <option value="2"> OFFICES </option>
                </select>
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
              <table class="table table-bordered text-center">
                <tr>
                  <td colspan="4"><strong>STEPS</strong></td>
                </tr>
                <tr>
                  <th>STEP 1</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level1" data-validation-engine="validate[required]">
                  </td>
                  <th>STEP 2</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level2" data-validation-engine="validate[required]">
                  </td>
                </tr>
                <tr>
                  <th>STEP 3</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level3" data-validation-engine="validate[required]">
                  </td>
                  <th>STEP 4</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level4" data-validation-engine="validate[required]">
                  </td>
                </tr>
                <tr>
                  <th>STEP 5</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level5" data-validation-engine="validate[required]">
                  </td>
                  <th>STEP 6</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level6" data-validation-engine="validate[required]">
                  </td>
                </tr>
                <tr>
                  <th>STEP 7</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level7" data-validation-engine="validate[required]">
                  </td>
                  <th>STEP 8</th>
                  <td>
                    <input type="text-center" class="form-control" decimal ng-model="data.PlantillaSalarySchedule.level8" data-validation-engine="validate[required]">
                  </td>
                </tr>
              </table>
            </div>
            <div class="clearfix"></div>
            <hr>
          </div>
        </form>
        <div class="clearfix"></div>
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