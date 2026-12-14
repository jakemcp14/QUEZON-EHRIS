<?php if (hasAccess('competencies maintenance/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT COMPETENCY </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> COMPETENCY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.CompetenciesMaintenance.competency" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEFINITION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.CompetenciesMaintenance.definition" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="text-left" style="width: 15%"> LEVELS </th>
                  <th class="text-left" style="width: 20%"> BASIC </th>
                  <th class="text-left" style="width: 20%"> INTERMEDIATE </th>
                  <th class="text-left" style="width: 20%"> ADVANCED </th>
                  <th class="text-left" style="width: 20%"> SUPERIOR </th>
                  <th class="text-center" style="width: 5%"></th> 
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left"> CORE DESCRIPTION </th>
                  <td class="text-left">
                    <textarea type="text" class="form-control" ng-model="data.CompetenciesMaintenance.basic" data-validation-engine="validate[required]"></textarea>  
                  </td>
                  <td class="text-left">
                    <textarea type="text" class="form-control" ng-model="data.CompetenciesMaintenance.intermediate" data-validation-engine="validate[required]"></textarea>
                  </td>
                  <td class="text-left">
                    <textarea type="text" class="form-control" ng-model="data.CompetenciesMaintenance.advanced" data-validation-engine="validate[required]"></textarea>
                  </td>
                  <td class="text-left">
                    <textarea type="text" class="form-control" ng-model="data.CompetenciesMaintenance.superior" data-validation-engine="validate[required]"></textarea>
                  </td>
                </tr>
                <tr ng-repeat="sub in data.CompetenciesMaintenanceBehaviour">
                  <th class="text-left">{{ $index == 0 ? 'BEHAVIOUR' : '' }}</td>
                  <td class="text-left">{{ sub.basic }}</td>
                  <td class="text-left">{{ sub.intermediate }}</td>
                  <td class="text-left">{{ sub.advanced }}</td>
                  <td class="text-left">{{ sub.superior }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <a href="javascript:void(0)" ng-click="editBehaviour($index,sub)" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                      <a href="javascript:void(0)" ng-click="removeBehaviour($index)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                    </div>
                  </td>
                </tr>
                <tr ng-show="data.CompetenciesMaintenanceBehaviour == ''">
                  <td colspan="7" class="text-center">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-2 pull-left">
            <a class="btn btn-primary btn-sm btn-block" ng-click="addBehaviour()"> ADD RECORD </a>
          </div> 
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompetenciesMaintenance.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.CompetenciesMaintenance.remarks" data-validation-engine="validate[required]"></textarea>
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
              <label> BASIC </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior"></textarea>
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
              <label> BASIC </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior"></textarea>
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