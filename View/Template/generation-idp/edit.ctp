<?php if (hasAccess('generation of idp/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT INVIDUAL DEVELOPMENT PLAN </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.IndividualPlan.code">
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
                  <td style="{{ data.IndividualPlan.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.IndividualPlan.employee_name }}</td>
                  <td style="{{ data.IndividualPlan.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.IndividualPlan.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.IndividualPlan.employee_name = null; data.IndividualPlan.employee_id = null;" ng-init="data.IndividualPlan.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> POSITION </label>
              <select class="form-control" ng-model="data.IndividualPlan.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPosition(data.IndividualPlan.position_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.IndividualPlan.contact_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> EMAIL ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.IndividualPlan.email" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERVISOR FULL NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.IndividualPlan.sup_full_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> POSITION </label>
              <select class="form-control" autocomplete="off" ng-model="data.IndividualPlan.sup_position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPositionSup(data.IndividualPlan.sup_position_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.IndividualPlan.sup_contact_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> EMAIL ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.IndividualPlan.sup_email" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addGoal()"><i class="fa fa-plus"></i>&nbsp; ADD GOALS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> GOALS (Current Position) </th>
                  <th class="text-center"> GOALS (Career Goals - short term)</th>
                  <th class="text-center"> GOALS (Career Goals - long term)</th>
                  <th style="width: 100px" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.IndividualPlanGoal">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.goal_current }}</td>
                  <td class="text-left">{{ sub.goal_short }}</td>
                  <td class="text-left">{{ sub.goal_long }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editGoal($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeGoal($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.IndividualPlanGoal == ''">
                  <td class="text-center" colspan="5">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addDevelopment()"><i class="fa fa-plus"></i>&nbsp; ADD DEVELOPMENT PLANS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> OBJECTIVES </th>
                  <th class="text-center"> ACTIVITIES </th>
                  <th class="text-center"> PROPOSED DATES </th>
                  <th class="text-center"> ESTIMATED COSTS </th>
                  <th class="text-center"> DATE COMPLETED </th>
                  <th style="width: 100px" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.IndividualPlanObjective">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.objective }}</td>
                  <td class="text-left">{{ sub.activity }}</td>
                  <td class="text-center">{{ sub.proposed_date }}</td>
                  <td class="text-right">{{ sub.estimated_cost | number : 2 }}</td>
                  <td class="text-center">{{ sub.date_completed }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editDevelopment($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeDevelopment($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.IndividualPlanObjective == ''">
                  <td class="text-center" colspan="7">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.IndividualPlan.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.IndividualPlan.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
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

<div class="modal fade" id="add-goal-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD GOAL </h4>
      </div>
      <div class="modal-body">
        <form id="goal-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Current Position) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_current" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Career Goals - short term) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_short" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Career Goals - long term) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_long" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveGoal(goal)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-goal-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT GOAL </h4>
      </div>
      <div class="modal-body">
        <form id="edit-goal-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Current Position) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_current" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Career Goals - short term) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_short" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> GOALS (Career Goals - long term) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="goal.goal_long" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateGoal(goal)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-development-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD DEVELOPMENT PLANS </h4>
      </div>
      <div class="modal-body">
        <form id="development-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT OBJECTIVES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.objective" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT ACTIVITIES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.activity" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PROPOSED DATES <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="development.proposed_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ESTIMATED COSTS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="development.estimated_cost" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE COMPLETED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="development.date_completed" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveDevelopment(development)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-development-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT DEVELOPMENT PLANS </h4>
      </div>
      <div class="modal-body">
        <form id="edit-development-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT OBJECTIVES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.objective" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT ACTIVITIES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.activity" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PROPOSED DATES <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="development.proposed_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ESTIMATED COSTS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="development.estimated_cost" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE COMPLETED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="development.date_completed" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateDevelopment(development)">SAVE</button>
      </div>
    </div>
  </div>
</div>