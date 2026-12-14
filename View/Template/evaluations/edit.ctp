<?php if (hasAccess('evaluation/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EVALUATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.Evaluation.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Evaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Evaluation.employee_name }}</td>
                  <td style="{{ data.Evaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Evaluation.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Evaluation.employee_name = null; data.Evaluation.employee_id = null;" ng-init="data.Evaluation.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> RATER </label>
              <select class="form-control" ng-model="data.Evaluation.rater_id" ng-options="opt.id as opt.value for opt in raters" ng-change = "getRater(data.Evaluation.rater_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Evaluation.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION </label>
              <select class="form-control" ng-model="data.Evaluation.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPosition(data.Evaluation.position_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Evaluation.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" style="width: 3%"> # </th>
                  <th class="text-center" style="width: 15%"> LABEL </th>
                  <th class="text-center" style="width: 65%"> DESCRIPTION </th>
                  <th class="text-center" style="width: 17%"> VALUE </th>
                </tr>
              </thead>
              <tbody ng-repeat="sub in data.EvaluationSub">
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <th class="text-left uppercase"> Competency </th>
                  <td class="text-left uppercase">{{ sub.competency }}</td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <th class="text-left uppercase"> Definition </th>
                  <td class="text-left uppercase">{{ sub.definition }}</td>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <th class="text-left uppercase"> Level </th>
                  <td class="text-left uppercase">{{ sub.level }}</td>
                  <td></td>
                </tr>
                <tr ng-repeat="datax in sub.EvaluationSubBehaviour">
                  <td></td>
                  <th class="text-left uppercase"> {{ $index == 0 ? 'BEHAVIOUR' : '' }} </th>
                  <td class="text-left uppercase">{{ datax.behaviour }}</td>
                  <td class="text-center uppercase">
                    <input type="text" class="form-control" ng-model="datax.level">
                  </td>
                </tr>
              </tbody>
              <tr ng-if = "data.EvaluationSub == ''">
                <td colspan="4" class="text-center">No available data</td>
              </tr>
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