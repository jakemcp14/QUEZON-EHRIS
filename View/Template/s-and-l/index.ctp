<?php if (hasAccess('s and l/index', $currentUser)): ?>
    <div class="panel panel-primary">
        <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> S AND L  ALLOWANCE (coterminous?)</div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a data-target="#MHO" role="tab" data-toggle="tab">FOR MHO, MSWDO and VET OFFICE ONLY</a></li>
                        <li><a data-target="#Allowance" role="tab" data-toggle="tab">S&L ALLOWANCE COMPUTATION</a></li>
                    </ul>
                    <div class="tab-content">
                        <!-- 1ST LEVEL POSITIONS Tab -->
                        <div class="tab-pane active" id="MHO">
                            <div class="clearfix"></div>
                            <hr>
                            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                                <?php if (hasAccess('s and l/add', $currentUser)): ?>
                                    <a href="#/s-and-l/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                                <?php endif ?>
                                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                                <?php if (hasAccess('s and l/print', $currentUser)): ?>
                                    <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                                <?php endif ?>
                                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
                                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
                            </div>
                            <div class="clearfix"></div>
                            <hr>
                            <div class="col-md-12" style="width:100%; overflow-y:auto;">
                                <table class="table table-bordered center">
                                    <thead>
                                        <tr>
                                            <th class="text-center" rowspan="2">#</th>
                                            <th class="text-center" rowspan="2">ITEM <br>NUMBER</th>
                                            <th class="text-center" id="position" rowspan="2">POSITION TITLE and<br>JOB GRADE</th>
                                            <th class="text-center" colspan="2">ANNUAL SALARY</th>
                                            <th class="text-center" rowspan="2">S<br>T<br>E<br>P</th>
                                            <th class="text-center" colspan="2">AREA</th>
                                            <th class="text-center" rowspan="2">L<br>E<br>V<br>E<br>L</th>
                                            <th class="text-center" rowspan="2">P/P/A<br>ATTRIBUTION</th>
                                            <th class="text-center" id="name" rowspan="2">NAME OF INCUMBENT</th>
                                            <th class="text-center" rowspan="2">S<br>E<br>X</th>
                                            <th class="text-center" rowspan="2"> DATE <br> OF <br> BIRTH </th>
                                            <th class="text-center" rowspan="2">TIN<br>NUMBER</th>
                                            <th class="text-center" rowspan="2">DATE OF<br>ORIGINAL<br>APPOINTMENT</th>
                                            <th class="text-center" rowspan="2">DATE OF<br>LAST<br>PROMOTION</th>
                                            <th class="text-center" rowspan="2">S<br>T<br>A<br>T<br>U<br>S</th>
                                            <th class="text-center" rowspan="2">CIVIL<br>SERVICE<br>ELIGIBILITY</th>
                                            <th id="action" rowspan="2"></th>
                                        </tr>
                                        <tr>
                                            <th>AUTHORIZED</th>
                                            <th>ACTUAL</th>
                                            <th>C<br>O<br>D<br>E</th>
                                            <th>T<br>Y<br>P<br>E</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="data in datas">
                                            <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                                            <td class="uppercase text-left">{{ data.item_number }}</td>
                                            <td class="uppercase text-left">{{ data.position_salaryGrade }}</td>
                                            <td class="uppercase text-right">{{ data.authorized | number : 2 }}</td>
                                            <td class="uppercase text-right">{{ data.actual | number : 2 }}</td>
                                            <td class="uppercase text-center">{{ data.step }}</td>
                                            <td class="uppercase text-center">{{ data.code }}</td>
                                            <td class="uppercase text-right">{{ data.type }}</td>
                                            <td class="uppercase text-center">{{ data.level }}</td>
                                            <td class="uppercase text-left">{{ data.attribution }}</td>
                                            <td class="uppercase text-left">{{ data.employee_name }}</td>
                                            <td class="uppercase text-center">{{ data.gender }}</td>
                                            <td class="uppercase text-center">{{ data.birth_date }}</td>
                                            <td class="uppercase text-center">{{ data.tin }}</td>
                                            <td class="uppercase text-center">{{ data.date_appointment }}</td>
                                            <td class="uppercase text-center">{{ data.date_promotion }}</td>
                                            <td class="uppercase text-center">{{ data.status }}</td>
                                            <td class="uppercase text-left">{{ data.eligibility }}</td>
                                            <td>
                                                <div class="btn-group btn-group-xs">
                                                    <?php if (hasAccess('permanent/view', $currentUser)): ?>
                                                        <a href="#/permanent/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                                                    <?php endif ?>
                                                    <?php if (hasAccess('permanent/edit', $currentUser)): ?>
                                                        <a href="#/permanent/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                                                    <?php endif ?>
                                                    <?php if (hasAccess('permanent/delete', $currentUser)): ?>
                                                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                                                    <?php endif ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-show="datas== null || datas==''">
                                            <td colspan="19" class="text-center">No available data</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <ul class="pagination pull-right">
                                    <li class="pagination-page">
                                        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&laquo;&laquo;</sub></a>
                                    </li>
                                    <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&laquo;</a>
                                    </li>
                                    <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                                        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">{{ page.number }}</a>
                                    </li>
                                    <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&raquo;</a>
                                    </li>
                                    <li class="pagination-page">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
                                    </li>
                                </ul>
                                <div class="clearfix"></div>
                                <div class="pull-right" ng-show="paginator.pageCount > 0">
                                    <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                                </div>
                            </div>
                        </div>

                        <!-- 2ND LEVEL POSITIONS Tab -->
                        <div class="tab-pane" id="Allowance">
                            <div class="clearfix"></div>
                            <hr>
                            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                                <?php if (hasAccess('permanent/add', $currentUser)): ?>
                                    <a href="#/permanent/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                                <?php endif ?>
                                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                                <!-- 
 <?php if (hasAccess('permanent/print', $currentUser)): ?>
                                    <button ng-click="printSecondLevel()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                                <?php endif ?> -->
                                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
                                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
                            </div>
                            <div class="clearfix"></div>
                            <hr>
                            <div class="col-md-12" style="width:100%; overflow-y:auto;">
                                <table class="table table-bordered center">
                                    <thead>
                                        <tr>
                                            <th class="text-center" rowspan="2">#</th>
                                            <th class="text-center" rowspan="2">ITEM <br>NUMBER</th>
                                            <th class="text-center" id="position" rowspan="2">POSITION TITLE and<br>JOB GRADE</th>
                                            <th class="text-center" colspan="2">ANNUAL SALARY</th>
                                            <th class="text-center" rowspan="2">S<br>T<br>E<br>P</th>
                                            <th class="text-center" colspan="2">AREA</th>
                                            <th class="text-center" rowspan="2">L<br>E<br>V<br>E<br>L</th>
                                            <th class="text-center" rowspan="2">P/P/A<br>ATTRIBUTION</th>
                                            <th class="text-center" id="name" rowspan="2">NAME OF INCUMBENT</th>
                                            <th class="text-center" rowspan="2">S<br>E<br>X</th>
                                            <th class="text-center" rowspan="2"> DATE <br> OF <br> BIRTH </th>
                                            <th class="text-center" rowspan="2">TIN<br>NUMBER</th>
                                            <th class="text-center" rowspan="2">DATE OF<br>ORIGINAL<br>APPOINTMENT</th>
                                            <th class="text-center" rowspan="2">DATE OF<br>LAST<br>PROMOTION</th>
                                            <th class="text-center" rowspan="2">S<br>T<br>A<br>T<br>U<br>S</th>
                                            <th class="text-center" rowspan="2">CIVIL<br>SERVICE<br>ELIGIBILITY</th>
                                            <th id="action" rowspan="2"></th>
                                        </tr>
                                        <tr>
                                            <th>AUTHORIZED</th>
                                            <th>ACTUAL</th>
                                            <th>C<br>O<br>D<br>E</th>
                                            <th>T<br>Y<br>P<br>E</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="19" class="text-center">No available data</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <ul class="pagination pull-right">
                                    <li class="pagination-page">
                                        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&laquo;&laquo;</sub></a>
                                    </li>
                                    <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&laquo;</a>
                                    </li>
                                    <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                                        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">{{ page.number }}</a>
                                    </li>
                                    <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&raquo;</a>
                                    </li>
                                    <li class="pagination-page">
                                        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
                                    </li>
                                </ul>
                                <div class="clearfix"></div>
                                <div class="pull-right" ng-show="paginator.pageCount > 0">
                                    <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>
        </div>
    </div>
<?php endif ?>
<style>
    #position {
        min-width: 200px;
        max-width: 200px
    }

    #name {
        min-width: 200px;
        max-width: 200px
    }

    #action {
        min-width: 100px;
        max-width: 100px
    }
</style>

<div class="modal fade" id="advance-search-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title">ADVANCE SEARCH</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>FILTER BY</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
                            <select class="form-control input-sm" ng-model="search.filterBy">
                                <option value="date">DATE</option>
                                <option value="today">TODAY</option>
                                <option value="month">MONTH</option>
                                <option value="this-month">THIS MONTH</option>
                                <option value="custom">CUSTOM RANGE</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div ng-show="search.filterBy == 'custom'">
                    <div class="col-md-12">
                        <div class="input-group input-daterange">
                            <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
                        </div>
                    </div>
                </div>
                <div ng-show="search.filterBy == 'month'">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>MONTH</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" class="form-control monthpicker input-sm uppercase" ng-model="search.month">
                            </div>
                        </div>
                    </div>
                </div>
                <div ng-show="search.filterBy == 'date'">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>DATE</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.date">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>OFFICE</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <select class="form-control input-sm uppercase" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>POSITION</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <select class="form-control input-sm uppercase" ng-model="search.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group btn-group-sm pull-right btn-min">
                    <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilter(search)"> SEARCH</button>
                </div>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div>