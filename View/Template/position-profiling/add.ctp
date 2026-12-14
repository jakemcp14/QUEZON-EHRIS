<?php if (hasAccess('position profiling/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW POSITION PROFILING </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION </label>
              <select class="form-control" ng-model="data.PositionProfiling.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPosition(data.PositionProfiling.position_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PositionProfiling.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PositionProfiling.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" style="width: 3%"> # </th>
                  <th class="text-center" style="width: 80%"> COMPETENCY </th>
                  <th class="text-center" style="width: 17%"> VALUE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PositionProfilingSub">
                  <td>{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ sub.competency }}</td>
                  <td class="text-center uppercase">
                    <!-- <input type="text" class="form-control" ng-model="sub.level"> -->
                    <select class="form-control" ng-model="sub.level" autocomplete="false">
                      <option value=""></option>
                      <option value="Basic">Basic</option>
                      <option value="Intermediate">Intermediate</option>
                      <option value="Advance">Advance</option>
                      <option value="Superior">Superior</option>
                    </select>
                  </td>
                </tr>
                <tr ng-show="data.PositionProfilingSub == ''">
                  <td colspan="3" class="text-center">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>