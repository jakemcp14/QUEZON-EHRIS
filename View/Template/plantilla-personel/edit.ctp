<?php if (hasAccess('office/edit', $currentUser)): ?>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">

          <div class="col-md-12">
              <div class="form-group">
                <label> OFFICE <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.PlantillaPersonel.officeId" ng-change="getOffice(data.PlantillaPersonel.officeId)" ng-options="opt.id as opt.value for opt in office" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>
          </div> 

          <div class="clearfix"></div><hr>
          <div class="row">    
            <div class="col-md-2 pull-left">
              <a class="btn btn-warning btn-sm btn-block" ng-click="addPlantillaPersonelSub()"> ADD </a>
            </div>
            <div class="clearfix"></div><hr>
            <div class = "col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="" style="width: 5%">#</th>
                  <th class=""> ITEM NUMBER </th>
                  <th class=""> POSITION TITLE </th>
                  <th class=""> SALARY GRADE </th>
                  <th class=""> STEP </th>
                  <th class=""> NAME OF INCUMBENT </th>
                  <th class=""> DATE </th>
                  <th class="" style="width: 8%"></th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.PlantillaPersonelSub">
                    <td class="" style="width: 5%">{{ $index + 1 }}</td>
                    <td class=" uppercase text-center" >{{ datas.item_num }}</td>
                    <td class=" uppercase text-center">{{ datas.position_name }}</td>
                    <td class=" uppercase text-center" >{{ datas.salary_schedule_step }}</td>
                    <td class=" uppercase text-center">{{ datas.step }}</td>
                    <td class=" uppercase text-center" >{{ datas.employee_name }}</td>
                    <td class=" uppercase text-center" >{{ datas.date }}</td>
                    <td class="" style="width: 8%">
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger" ng-click="removePlantillaPersonelSub($index)"><i class="fa fa-trash"></i></a>
                      <a href="javascript:void(0)" class="btn btn-sm btn-success" ng-click="editPlantillaPersonelSub($index, datas)"><i class="fa fa-edit"></i></a>
                    </td>
                  </tr>
                  <tr ng-if="data.PlantillaPersonelSub == ''">
                    <td colspan="6" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        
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

$('#formModal').validationEngine('attach');

$('#editformModal').validationEngine('attach');

</script>

<!-- add plantillapersonelsub modal -->

<div class="modal fade" id="add-plantillapersonelsub-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="formModal">

          <div class="col-md-6">
            <div class="form-group">
              <label> ITEM NUMBER <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlantillaItemId" ng-change="getItem(adata.PlantillaItemId)" ng-options="opt.id as opt.value for opt in item_number" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlantillaPositionId" ng-change="getPosition(adata.PlantillaPositionId)" ng-options="opt.id as opt.value for opt in post_title" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> SALARY GRADE <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlantillaSalaryScheduleId" ng-change="getSalary(adata.PlantillaSalaryScheduleId)" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

         <div class="col-md-6">
          <div class="form-group">
            <label> STEP<i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="adata.step">
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> NAME OF INCUMBENT <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="adata.employeesId" ng-change="getEmployee(adata.employeesId)" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
              <option></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="adata.date">
          </div>
        </div>

        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="savePlantillaPersonelSub(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<!-- edit plantillapersonelsub modal -->

<div class="modal fade" id="edit-plantillapersonelsub-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT </h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">

          <div class="col-md-6">
            <div class="form-group">
              <label> ITEM NUMBER <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlantillaItemId" ng-change="getItem(adata.PlantillaItemId)" ng-options="opt.id as opt.value for opt in item_number" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlanttillaPositionId" ng-change="getPosition(adata.PlanttillaPositionId)" ng-options="opt.id as opt.value for opt in post_title" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> SALARY GRADE <i class="required">*</i></label>
              <select class="form-control uppercase" ng-model="adata.PlantillaSalaryScheduleId" ng-change="getSalary(adata.PlantillaSalaryScheduleId)" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>

         <div class="col-md-6">
          <div class="form-group">
            <label> STEP<i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="adata.step">
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> NAME OF INCUMBENT <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="adata.employeesId" ng-change="getEmployee(adata.employeesId)" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
              <option></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="adata.date">
          </div>
        </div>

        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updatePlantillaPersonelSub(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>