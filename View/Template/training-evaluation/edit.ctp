<?php if (hasAccess('l & d evaluation report/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> EDIT L & D EVALUATION REPORT </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingEvaluation.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingEvaluation.date" data-validation-engine="validate[required]"/>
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
                <td style="{{ data.TrainingEvaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.TrainingEvaluation.employee_name }}</td>
                <td style="{{ data.TrainingEvaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.TrainingEvaluation.employee_name == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.TrainingEvaluation.employee_name = null; data.TrainingEvaluation.employee_id = null;" ng-init="data.TrainingEvaluation.employee_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D ACTIVITY TITLE  <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingEvaluation.training_recommendation_id" ng-options="opt.id as opt.value for opt in training_recommendations" ng-change = "getTraining(data.TrainingEvaluation.training_recommendation_id)" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> ACTIVITY ITINERARY </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD ITINERARY</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="w30px"> # </th>
                  <th class="text-center" style="width: 200px"> DATE/S </th>
                  <th class="text-center"> VENUE </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingEvaluationSub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.venue }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRecord($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingEvaluationSub == ''">
                  <td colspan="4" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D ACTIVITY OBJECTIVES / OUTCOMES <i class="required">*</i></label>
            <textarea type="text" class="form-control uppercase" ng-model="data.TrainingEvaluation.objective" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D ACTIVITY LEARNING HIGHLIGHTS <i class="required">*</i></label>
            <textarea type="text" class="form-control uppercase" ng-model="data.TrainingEvaluation.learning" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label> LEARNING ACTION PLAN & COMMITMENT <i class="required">*</i></label>
            <textarea type="text" class="form-control uppercase" ng-model="data.TrainingEvaluation.plan" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
      </div>
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div> 
    <div class="clearfix"></div><hr> 
  </div>
</div>
<?php endif ?> 

<?php echo $this->element('modals/employee/searched-employee-modal') ?>


<div class="modal fade" id="add-record-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id = "add-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> VENUE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.venue" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> VENUE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.venue" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>