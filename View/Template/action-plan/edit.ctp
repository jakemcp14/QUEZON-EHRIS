<?php if (hasAccess('l & d action plan/edit', $currentUser)): ?>
    <div class="panel panel-primary">
        <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> EDIT L & D LEARNING ACTION PLAN </div>
        <div class="panel-body">
            <form id="form">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label> REFERENCE <i class="required">*</i></label>
                            <input type="text" disabled class="form-control uppercase" ng-model="data.ActionPlan.code" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtNominee" ng-enter="searchNominee({ search: searchTxtNominee })">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label> NOMINATED BY <i class="required">*</i></label>
                            <table class="table table-bordered">
                                <tr>
                                    <td style="{{ data.ActionPlan.employee_id == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ActionPlan.employee_name }}</td>
                                    <td style="{{ data.ActionPlan.employee_id == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.TrainingNomination.employee_id == undefined">
                                        <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.ActionPlan.employee_id = null; data.ActionPlan.employee_id = null;" ng-init="data.ActionPlan.employee_id = null"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>DATE FILED <i class="required">*</i></label>
                            <input type="text" class="form-control datepicker" ng-model="data.ActionPlan.date_attended" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <hr>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>INTERVENTION ATTENDED</label>
                            <input type="text" class="form-control uppercase" ng-model="data.ActionPlan.intervention_attended" />
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>FROM</label>
                            <input type="text" class="form-control datepicker" ng-model="data.ActionPlan.date_from" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>TO </label>
                            <input type="text" class="form-control datepicker" ng-model="data.ActionPlan.date_to" />
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label>DESCRIPTION</label>
                            <textarea class="form-control uppercase" ng-model="data.ActionPlan.description"></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label>TYPE OF INTERVENTION</label>
                             <select class="form-control" ng-model="data.ActionPlan.type_of_intervention">
                            <option value="">-- Select Type --</option>
                            <option value="Technical">Technical</option>
                            <option value="HRM">HRM</option>
                            <option value="Foundational">Foundational</option>
                            <option value="Supervisory">Supervisory</option>
                        </select>
                        </div>
                       

                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label>HOURS</label>
                            <input type="text" class="form-control" ng-model="data.ActionPlan.hours" />
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                            <label>OBJECTIVE</label>
                            <textarea class="form-control uppercase" ng-model="data.ActionPlan.objective"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                            <label>SPECIFIC STEPS NEEDED TO ACHIEVE OBJECTIVE/S</label>
                            <textarea class="form-control uppercase" ng-model="data.ActionPlan.specific_steps"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>RESOURCES NEEDED</label>
                            <textarea class="form-control uppercase" ng-model="data.ActionPlan.resources_needed"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>EVIDENCE/PROOF THAT OBJECTIVE IS ACHIEVED</label>
                            <textarea class="form-control uppercase" ng-model="data.ActionPlan.evidence"></textarea>
                        </div>
                    </div>

                </div>
            </form>
            <div class="clearfix"></div>
            <hr>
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
                <form id="add-employee-form">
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
                            <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]" />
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
                    <div class="col-md-6" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> CONTACT NO. <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="record.contact_no" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="col-md-6" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> EMAIL ADDRESS <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="record.email" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> FOOD RESTRICTION/COMMENTS </label>
                            <input type="text" class="form-control" ng-model="record.food" data-validation-engine="validate[required]" />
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
                <form id="edit-employee-form">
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
                            <input type="text" class="form-control" ng-model="record.position" data-validation-engine="validate[required]" />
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
                    <div class="col-md-6" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> CONTACT NO. <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="record.contact_no" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="col-md-6" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> EMAIL ADDRESS <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="record.email" data-validation-engine="validate[required]" />
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12" ng-show="record.attending == 'YES'">
                        <div class="form-group">
                            <label> FOOD RESTRICTION/COMMENTS </label>
                            <input type="text" class="form-control" ng-model="record.food" data-validation-engine="validate[required]" />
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
                                            <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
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