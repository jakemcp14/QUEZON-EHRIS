<?php if (hasAccess('l & d activity proposals/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> ADD L & D ACTIVITY PROPOSAL </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingRecomendation.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingRecomendation.date" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D TITLE <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingRecomendation.TrainingTitleId" ng-options="opt.id as opt.value for opt in training_title" ng-change = "getTitle(data.TrainingRecomendation.TrainingTitleId)" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> ACTIVITY TYPE </label>
            <select class="form-control" ng-model="data.TrainingRecomendation.activity_type">
              <option value=""></option>
              <option value="OFFICE TIME">OFFICE TIME</option>
              <option value="OFFICIAL BUSINESS">OFFICIAL BUSINESS</option>
              <option value="OFFICIAL LEAVE">OFFICIAL LEAVE</option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> NO. OF PERSON/S </label>
            <input type="text" class="form-control uppercase" numbers-only ng-model="data.TrainingRecomendation.no_person"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SESSION TYPE </label>
            <select class="form-control" ng-model="data.TrainingRecomendation.session_type">
              <option value=""></option>
              <option value="IN-HOUSE">IN-HOUSE</option>
              <option value="EXTERNAL">EXTERNAL</option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PROPOSED IN DIVISION/SECTION </label>
            <select class="form-control" ng-model="data.TrainingRecomendation.propose_in">
              <option value=""></option>
              <option value="YES">YES</option>
              <option value="NO">NO</option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> NO. OF ATTENDEES </label>
            <input type="text" class="form-control uppercase" numbers-only ng-model="data.TrainingRecomendation.no_attendees"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> L & D VENUE </label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingRecomendation.venue">
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PROPOSED DATE (FROM) </label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingRecomendation.date_from"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PROPOSED DATE (TO) </label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingRecomendation.date_to"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PROPOSED TIME </label>
            <input type="text" class="form-control" ng-model="data.TrainingRecomendation.activity_time"/>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SME / RESOURCE SPEAKER/S <i class="required">*</i></label>
            <select class="form-control" ng-model="data.TrainingRecomendation.ResourceId" ng-options="opt.id as opt.value for opt in resource" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PROPOSED BUDGET </label>
            <input type="text" class="form-control" decimal ng-model="data.TrainingRecomendation.budget"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> FUND SOURCE </label>
            <input type="text" class="form-control" ng-model="data.TrainingRecomendation.fund_source"/>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> RATIONALE/OBJECTIVE </label>
            <textarea type="text" class="form-control" ng-model="data.TrainingRecomendation.rationale"/></textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> METHODOLOGY </label>
            <textarea type="text" class="form-control" ng-model="data.TrainingRecomendation.methodology"/></textarea>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> COST PER PARTICIPANT </label>
            <input type="text" class="form-control" decimal ng-model="data.TrainingRecomendation.cost"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> TOTAL BUDGET </label>
            <input type="text" class="form-control" decimal ng-model="data.TrainingRecomendation.total_budget"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DURATION </label>
            <input type="text" class="form-control" ng-model="data.TrainingRecomendation.duration"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> COMPETENCY </label>
            <select class="form-control" ng-model="data.TrainingRecomendation.competency_id" ng-options="opt.id as opt.competency for opt in competencies" ng-change="getCompetency(data.TrainingRecomendation.competency_id)">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> BUDGET SUMMARY </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="w30px"> # </th>
                  <th class="text-center"> DESCRIPTION </th>
                  <th class="text-center"> DETAILS/COMPUTATION </th>
                  <th class="text-center"> AMOUNT </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingRecomendationSubBudget">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ sub.description }}</td>
                  <td class="text-left uppercase">{{ sub.details }}</td>
                  <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRecord($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingRecomendationSubBudget != ''">
                  <th colspan="3" class="text-right">TOTAL</th>
                  <th class="text-right">{{ data.TrainingRecomendation.total | number : 2 }}</th>
                  <th></th>
                </tr>
                <tr ng-show="data.TrainingRecomendationSubBudget == ''">
                  <td colspan="5" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <div class="form-group"><br>
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px">#</th>
                <th> PROGRAM ADMINISTRATOR </th>
                <td class="w30px"></td>
              </tr>
              <tr ng-repeat="tAdmin in data.TrainingRecomendationSubAdministrator">
                <td>{{ tAdmin.index }}</td>
                <td class="uppercase">{{ tAdmin.admin_name }}</td>
                <td>
                  <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="deleteAdmin($index,tAdmin)"><i class="fa fa-trash"></i></button>
                </td>
              </tr>
              <tr ng-show="data.TrainingRecomendationSubAdministrator == ''">
                <td colspan="3" class="text-center">No available data.</td>
              </tr>
            </table>
            <div class="row">
              <div class="col-md-3">
                <button type="button" class="btn btn-success btn-xs btn-sm" data-toggle="modal" ng-click="addAdmin()"> ADD PROGRAM ADMINISTRATOR </button>
             </div> 
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group"><br>
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px">#</th>
                <th> PROGRAM SECRETARIAT </th>
                <td class="w30px"></td>
              </tr>
              <tr ng-repeat="tSecretary in data.TrainingRecomendationSubSecretariat">
                <td>{{ tSecretary.index }}</td>
                <td class="uppercase">{{ tSecretary.secretary_name }}</td>
                <td>
                  <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="deleteSecretary($index,tSecretary)"><i class="fa fa-trash"></i></button>
                </td>
              </tr>
              <tr ng-show="data.TrainingRecomendationSubSecretariat == ''">
                <td colspan="3" class="text-center">No available data.</td>
              </tr>
            </table>
            <div class="row">
              <div class="col-md-3">
                <button type="button" class="btn btn-success btn-xs btn-sm" data-toggle="modal" ng-click="addSecretary()"> ADD PROGRAM SECRETARIAT </button>
             </div> 
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> ACTIVITY ITINERARY </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addActivity()"><i class="fa fa-plus"></i>&nbsp;ADD ITINERARY</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="w30px"> # </th>
                  <th class="text-center"> DAY </th>
                  <th class="text-center"> TOPIC(S)/ACTIVITY(IES) </th>
                  <th class="text-center"> RESOURCE SPEAKER/<br>FACILITATOR/SUBJECT MATTER<br>EXPERT </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingRecomendationSubActivity">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.topics }}</td>
                  <td class="text-left uppercase">{{ sub.speaker }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editActivity($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeActivity($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingRecomendationSubActivity == ''">
                  <td colspan="5" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> L & D REQUIREMENTS </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRequirement()"><i class="fa fa-plus"></i>&nbsp;ADD REQUIREMENT</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered">
            <tr class="bg-info">
              <th class="w30px"> # </th>
              <th class="text-center"> REQUIREMENT FOR TRAINING </th>
              <th class="text-center"> QUALIFICATION OF EMPLOYEE </th>
              <th class="text-center"> ATTACHMENT </th>
              <td class="text-center w90px"></td>
            </tr>
            <tr ng-repeat="sub in data.TrainingRecomendationRequirement">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-left uppercase">{{ sub.requirement }}</td>
              <td class="text-left uppercase">{{ sub.qualification }}</td>
              <td class="text-left uppercase">{{ sub.attachment }}</td>
              <td class="text-center">
                <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRequirement($index,sub)"><i class="fa fa-edit"></i></button>
                <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRequirement($index,sub)"><i class="fa fa-trash"></i></button>
              </td>
            </tr>
            <tr ng-show="data.TrainingRecomendationRequirement == ''">
              <td colspan="5" class="text-center">No available data</td>
            </tr>
          </table>
        </div> 
      </div> 
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div> 
    <div class="clearfix"></div><hr> 
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="add-activity-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD ACTIVITY </h4>
      </div>
      <div class="modal-body">
        <form id = "add-activity-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DAY <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="activity.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOPIC(S)/ACTIVITY(IES) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="activity.topics" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RESOURCE SPEAKER/FACILITATOR/SUBJECT MATTER EXPERT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="activity.speaker" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveActivity(activity)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-activity-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT ACTIVITY </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-activity-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DAY <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="activity.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOPIC(S)/ACTIVITY(IES) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="activity.topics" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RESOURCE SPEAKER/FACILITATOR/SUBJECT MATTER EXPERT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="activity.speaker" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateActivity(activity)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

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
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.description" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DETAILS/COMPUTATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.details" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="record.amount" data-validation-engine="validate[required]"/>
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
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.description" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DETAILS/COMPUTATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.details" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="record.amount" data-validation-engine="validate[required]"/>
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

<div class="modal fade" id="add-admin-modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD PROGRAM ADMINISTRATOR </h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th class="w30px"></th>
              <th> NAME </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="tAdmin in tAdmin" ng-if = "tAdmin.selecteds != 1">
              <td><input icheck type="checkbox" ng-model="tAdmin.selected">
              </td>
              <td class="text-left uppercase">{{ tAdmin.admin_name }}</td>
            </tr>
          </tbody>
        </table><br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" data-dismiss="modal"  ng-click="saveAdmin()">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="add-secretary-modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD PROGRAM SECRETARIAT </h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th class="w30px"></th>
              <th> NAME </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="tSecretary in tSecretary" ng-if = "tSecretary.selecteds != 1">
              <td><input icheck type="checkbox" ng-model="tSecretary.selected">
              </td>
              <td class="text-left uppercase">{{ tSecretary.secretary_name }}</td>
            </tr>
          </tbody>
        </table><br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" data-dismiss="modal"  ng-click="saveSecretary()">ADD</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="add-requirement-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD L & D REQUIREMENTS </h4>
      </div>
      <div class="modal-body">
        <form id = "add-requirement-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REQUIREMENT FOR TRAINING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.requirement" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> QUALIFICATION OF EMPLOYEE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.qualification" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ATTACHMENT <i class="required">*</i></label>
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
        <h4 class="modal-title"> EDIT L & D REQUIREMENTS </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-requirement-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REQUIREMENT FOR TRAINING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.requirement" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> QUALIFICATION OF EMPLOYEE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="requirement.qualification" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ATTACHMENT <i class="required">*</i></label>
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

<style type="text/css">
  .modal-body {
    max-height: 80vh; overflow-y: auto;
  }
</style>