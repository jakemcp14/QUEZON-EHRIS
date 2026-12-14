<?php if (hasAccess('national award proposals/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT NATIONAL AWARD PROPOSALS </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" ng-model="data.NationalAward.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.NationalAward.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div  class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OPENING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.NationalAward.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CLOSING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.NationalAward.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE OF AWARD <i class="required">*</i></label>
              <select class="form-control" ng-model="data.NationalAward.award_id" ng-options="opt.id as opt.value for opt in award" data-validation-engine="validate[required]" ng-change="getType(data.NationalAward.award_id)">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.NationalAward.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> AWARD REQUIREMENTS </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRequirement()"><i class="fa fa-plus"></i>&nbsp;ADD REQUIREMENT</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px"> # </th>
                <th class="text-center"> CRITERIA </th>
                <th class="text-center"> DOCUMENT REQUIREMENT </th>
                <td class="text-center w90px"></td>
              </tr>
              <tr ng-repeat="sub in data.NationalAwardRequirement">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-left uppercase">{{ sub.criteria }}</td>
                <td class="text-left uppercase">{{ sub.attachment }}</td>
                <td class="text-center">
                  <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRequirement($index,sub)"><i class="fa fa-edit"></i></button>
                  <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRequirement($index,sub)"><i class="fa fa-trash"></i></button>
                </td>
              </tr>
              <tr ng-show="data.NationalAwardRequirement == ''">
                <td colspan="4" class="text-center">No available data</td>
              </tr>
            </table>
          </div> 
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> REWARDS </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addReward()"><i class="fa fa-plus"></i>&nbsp;ADD REWARD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px"> # </th>
                <th class="text-center"> REWARD </th>
                <td class="text-center w90px"></td>
              </tr>
              <tr ng-repeat="sub in data.NationalAwardReward">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-left uppercase">{{ sub.reward }}</td>
                <td class="text-center">
                  <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editReward($index,sub)"><i class="fa fa-edit"></i></button>
                  <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeReward($index,sub)"><i class="fa fa-trash"></i></button>
                </td>
              </tr>
              <tr ng-show="data.NationalAwardReward == ''">
                <td colspan="3" class="text-center">No available data</td>
              </tr>
            </table>
          </div> 
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save();">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 


<div class="modal fade" id="add-requirement-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD REQUIREMENTS </h4>
      </div>
      <div class="modal-body">
        <form id = "add-requirement-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> CRITERIA <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="requirement.criteria" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DOCUMENTARY REQUIREMENT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.attachment" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRequirement(requirement)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-requirement-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT REQUIREMENTS </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-requirement-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> CRITERIA <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="requirement.criteria" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DOCUMENTARY REQUIREMENT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.attachment" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRequirement(requirement)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="add-reward-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD REWARD </h4>
      </div>
      <div class="modal-body">
        <form id = "add-reward-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REWARD <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="reward.reward" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveReward(reward)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-reward-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT REQUIREMENTS </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-reward-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REWARD <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="reward.reward" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateReward(reward)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>