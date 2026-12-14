<?php if (hasAccess('l & d attendance/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> EDIT L & D ATTENDANCE </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingAttendance.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> TRAINING NOMINATION <i class="required">*</i></label>
            <select class="form-control" ng-model="data.TrainingAttendance.nomination_id" ng-change = "getNomination(data.TrainingAttendance.nomination_id)" ng-options="opt.id as opt.value for opt in nominations" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingAttendance.date" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2"> L & D ACTIVITY INFORMATION</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-left" style="width: 15%"> L & D ACTIVITY TITLE </th>
                <td class="text-left uppercase">{{ data.TrainingTitle.training_title }}</td>   
              </tr>
              <tr>
                <th class="text-left"> ACTIVITY DATE(S) AND TIME </th>
                <td class="text-left uppercase">{{ data.TrainingRecomendation.period }}</td>   
              </tr>
              <tr>
                <th class="text-left"> VENUE </th>
                <td class="text-left uppercase">{{ data.TrainingRecomendation.venue }}</td>   
              </tr>
              <tr>
                <th class="text-left"> SUBJECT MATTER EXPERT/RESOURCE PERSON(S) </th>
                <td class="text-left uppercase">{{ data.Resource.resource_person_name }} - {{ data.Resource.position }} - {{ data.Resource.company }}</td>   
              </tr>
              <tr>
                <th class="text-left"> L & D TYPE </th>
                <td class="text-left uppercase">{{ data.TrainingTitle.training_type }}</td>   
              </tr>
              <tr>
                <th class="text-left"> L & D SUB TYPE </th>
                <td class="text-left uppercase">{{ data.TrainingRecomendation.training_sub_type }}</td>   
              </tr>
            </tbody>
          </table>
        </div>
        <div class="col-md-6">
          <div class="form-group"><br>
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px">#</th>
                <th> PROGRAM ADMINISTRATOR </th>
              </tr>
              <tr ng-repeat="tAdmin in data.TrainingRecomendationSubAdministrator">
                <td>{{ $index + 1 }}</td>
                <td class="uppercase">{{ tAdmin.admin_name }}</td>
              </tr>
              <tr ng-show="data.TrainingRecomendationSubAdministrator == ''">
                <td colspan="2" class="text-center">No available data.</td>
              </tr>
            </table>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group"><br>
            <table class="table table-bordered">
              <tr class="bg-info">
                <th class="w30px">#</th>
                <th> PROGRAM SECRETARIAT </th>
              </tr>
              <tr ng-repeat="tSecretary in data.TrainingRecomendationSubSecretariat">
                <td>{{ $index + 1 }}</td>
                <td class="uppercase">{{ tSecretary.secretary_name }}</td>
              </tr>
              <tr ng-show="data.TrainingRecomendationSubSecretariat == ''">
                <td colspan="2" class="text-center">No available data.</td>
              </tr>
            </table>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered">
            <tr class="bg-info">
              <th class="w30px"> # </th>
              <th class="text-center"> REQUIREMENT FOR TRAINING </th>
              <th class="text-center"> QUALITIFICATION OF EMPLOYEE </th>
              <th class="text-center"> ATTACHMENT </th>
            </tr>
            <tr ng-repeat="sub in data.TrainingNominationRequirement">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-left uppercase">{{ sub.requirement }}</td>
              <td class="text-left uppercase">{{ sub.qualification }}</td>
              <td class="text-left uppercase">{{ sub.attachment }}</td>
            </tr>
            <tr ng-show="data.TrainingNominationRequirement == ''">
              <td colspan="4" class="text-center">No available data</td>
            </tr>
          </table>
        </div> 
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> L & D ATTENDEES </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered">
            <tr class="bg-info">
              <th class="w30px"> NO. </th>
              <th class="w30px">
                <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
              </th>
              <th class="text-center"> COMPLETE NAME </th>
              <th class="text-center"> POSITION/DESIGNATION </th>
              <th class="text-center"> UPLOADED REQUIREMENS </th>
              <th class="text-center" style="width: 200px"> STATUS </th>
            </tr>
            <tr ng-repeat="sub in data.TrainingAttendanceSub">
              <td class="text-center">{{ $index + 1 }}</td>
              <td>
                <input icheck type="checkbox" ng-model="sub.checked">
              </td>
              <td class="text-left uppercase">{{ sub.employee_name }}</td>
              <td class="text-left uppercase">{{ sub.position }}</td>
              <td class="text-left uppercase">
                <table class="table table-bordered">
                  <tbody>
                    <tr ng-repeat="subs in sub.images">
                      <td class="uppercase text-left"> <a href="{{ subs.imageSrc }}">{{ subs.name }}</a></td>
                    </tr>
                  </tbody>
                </table>
              </td>
              <td class="uppercase text-center">
                <span class="label label-warning" ng-if="sub.status == 0">PENDING</span>
                <span class="label label-success" ng-if="sub.status == 1">APPROVED</span>
                <span class="label label-danger" ng-if="sub.status == 2">DISAPPROVED</span>
              </td>
            </tr>
            <tr ng-show="data.TrainingAttendanceSub == ''">
              <td colspan="7" class="text-center">No available data</td>
            </tr>
          </table>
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
  </div>
</div>
<?php endif ?> 

<div class="modal fade" id="add-employee-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD L & D ATTENDEES </h4>
      </div>
      <div class="modal-body">
        <form id = "add-employee-form">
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
                  <td style="{{ record.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ record.employee_name }}</td>
                  <td style="{{ record.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="record.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="record.employee_name = null; record.employee_id = null;" ng-init="record.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION/DESIGNATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ATTENDING <i class="required">*</i></label>
              <select class="form-control" ng-model="record.attending" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="YES">YES</option>
                <option value="NO">NO</option>
              </select>
            </div>
          </div>
          <div class="col-md-6" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> CONTACT NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.contact_no" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> EMAIL ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.email" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-12" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> FOOD RESTRICTION/COMMENTS </label>
              <input type="text" class="form-control" ng-model="record.food" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveEmployee(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-employee-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT L & D ATTENDEES </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-employee-form">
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
                  <td style="{{ record.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ record.employee_name }}</td>
                  <td style="{{ record.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="record.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="record.employee_name = null; record.employee_id = null;" ng-init="record.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION/DESIGNATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ATTENDING <i class="required">*</i></label>
              <select class="form-control" ng-model="record.attending" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="YES">YES</option>
                <option value="NO">NO</option>
              </select>
            </div>
          </div>
          <div class="col-md-6" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> CONTACT NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.contact_no" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> EMAIL ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.email" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-12" ng-show = "record.attending == 'YES'">
            <div class="form-group">
              <label> FOOD RESTRICTION/COMMENTS </label>
              <input type="text" class="form-control" ng-model="record.food" data-validation-engine="validate[required]"/>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateEmployee(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>