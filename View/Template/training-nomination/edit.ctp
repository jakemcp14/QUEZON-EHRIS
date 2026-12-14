<?php if (hasAccess('l & d nomination/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> ADD L & D NOMINATION </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingNomination.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> OFFICE/DIVISION <i class="required">*</i></label>
            <select class="form-control" ng-model="data.TrainingNomination.officeId" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingNomination.date" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtNominee" ng-enter="searchNominee({ search: searchTxtNominee })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> NOMINATED BY <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.TrainingNomination.nominated_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.TrainingNomination.nominated_by }}</td>
                <td style="{{ data.TrainingNomination.nominated_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.TrainingNomination.nominated_by == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.TrainingNomination.nominated_by = null; data.TrainingNomination.nominated_by_id = null;" ng-init="data.TrainingNomination.nominated_by_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D ACTIVITY <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingNomination.training_recommendation_id" ng-options="opt.id as opt.value for opt in training_recommendations" ng-change =  "getRecommendation(data.TrainingNomination.training_recommendation_id)" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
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
        <h3 class="table-top-title"> L & D REQUIREMENTS </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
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
          </div>
        </div> 
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> L & D NOMINEES </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addEmployee()"><i class="fa fa-plus"></i>&nbsp;ADD NOMINEE</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="w30px"> NO. </th>
                  <th class="text-center"> COMPLETE NAME </th>
                  <th class="text-center"> POSITION/DESIGNATION </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingNominationSub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ sub.employee_name }}</td>
                  <td class="text-left uppercase">{{ sub.position }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editEmployee($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeEmployee($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingNominationSub == ''">
                  <td colspan="4" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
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
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION/DESIGNATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]"/>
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
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION/DESIGNATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]"/>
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
              <label> QUALITIFICATION OF EMPLOYEE <i class="required">*</i></label>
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
              <label> QUALITIFICATION OF EMPLOYEE <i class="required">*</i></label>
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

<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<div class="modal fade" id="searched-employee1-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedNominated(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtNominee})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtNominee })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtNominee })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtNominee })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtNominee })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="nominatedByData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>