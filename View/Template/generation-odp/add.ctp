<?php if (hasAccess('generation of odp/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW OFFICE DEVELOPMENT PLAN (ODP) </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.OrganizationPlan.code">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PURPOSE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.OrganizationPlan.purpose" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MISSION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.OrganizationPlan.mission" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> VISSION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.OrganizationPlan.vission" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> UNIQUE VALUE PREPOSITION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.OrganizationPlan.preposition" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ENVIRONMENTAL CONDITIONS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.OrganizationPlan.conditions" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addStrategy()"><i class="fa fa-plus"></i>&nbsp; ADD STRATEGY </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> STRATEGIC PRIORITIES </th>
                  <th style="width: 100px" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OrganizationPlanStrategy">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategy($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategy($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OrganizationPlanStrategy == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addDevelopment()"><i class="fa fa-plus"></i>&nbsp; ADD DEVELOPMENT </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DEVELOPMENT PRIORITIES </th>
                  <th style="width: 100px" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OrganizationPlanDevelopment">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.development }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editDevelopment($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeDevelopment($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OrganizationPlanDevelopment == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.OrganizationPlan.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.OrganizationPlan.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD STRATEGIC PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveStrategy(strategy)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT STRATEGIC PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit-strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateStrategy(strategy)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-development-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD DEVELOPMENT PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="development-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.development" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title"> EDIT DEVELOPMENT PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit-development-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DEVELOPMENT <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="development.development" data-validation-engine="validate[required]"></textarea>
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