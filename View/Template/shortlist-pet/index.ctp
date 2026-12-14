<?php if (hasAccess('shortlist pet/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SHORTLIST (PRE EMPLOYMENT TEST) OF APPLICANTS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#pending" role="tab" data-toggle="tab"> PENDING </a></li>
          <li><a data-target ="#passed" role="tab" data-toggle="tab"> PASSED </a></li>
          <li><a data-target ="#failed" role="tab" data-toggle="tab"> FAILED </a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="pending">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('shortlist pet/add', $currentUser)): ?>
              <a href="#/shortlist-pet/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('shortlist pet/print', $currentUser)): ?>
              <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="text-center w30px">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> P.E. NO </th>
                    <th class="text-center"> POSITION TITLE </th>
                    <th class="text-center"> PLANTILLA ITEM NO. </th>
                    <th class="text-center"> SALARY GRADE </th>
                    <th class="text-center"> APPLICANT NAME </th>
                    <th class="text-center"> PLACE OF ASSIGNMENT </th>
                    <th class="text-center"> DATE FILED </th>
                    <th class="text-center"> STATUS </th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-center">{{ data.pe_no }}</td>
                    <td class="text-left">{{ data.position_name }}</td>
                    <td class="text-center">{{ data.item_num }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.office_name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-success"> PASSED </span>
                      <span ng-if="data.status == 2" class="label label-danger"> FAILED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('shortlist pet/view', $currentUser)): ?>
                        <a href="#/shortlist-pet/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('shortlist pet/edit', $currentUser)): ?>
                        <a href="#/shortlist-pet/edit/{{ data.id }}" class="btn btn-primary" ng-disabled = "data.status != 0" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('shortlist pet/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" ng-disabled = "data.status != 0" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datas == null || datas == ''">
                    <td colspan="11">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="pending({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="pending({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="passed">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('shortlist pet/print', $currentUser)): ?>
              <button ng-click="print_pass()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reloadApproved()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="text-center w30px">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> P.E. NO </th>
                    <th class="text-center"> POSITION TITLE </th>
                    <th class="text-center"> PLANTILLA ITEM NO. </th>
                    <th class="text-center"> SALARY GRADE </th>
                    <th class="text-center"> APPLICANT NAME </th>
                    <th class="text-center"> PLACE OF ASSIGNMENT </th>
                    <th class="text-center"> DATE FILED </th>
                    <th class="text-center"> STATUS </th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datasPassed">
                    <td class="text-center">{{ (paginatorPassed.page - 1 ) * paginatorPassed.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-center">{{ data.pe_no }}</td>
                    <td class="text-left">{{ data.position_name }}</td>
                    <td class="text-center">{{ data.item_num }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.office_name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-success"> PASSED </span>
                      <span ng-if="data.status == 2" class="label label-danger"> FAILED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('shortlist pet/view', $currentUser)): ?>
                          <a href="#/shortlist-pet/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datasPassed == null || datasPassed == ''">
                    <td colspan="11">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="passed({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorPassed.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="passed({ page: paginatorPassed.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesPassed" class="pagination-page {{ paginatorPassed.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="passed({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorPassed.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="passed({ page: paginatorPassed.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="passed({ page: paginatorPassed.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginatorPassed.pageCount > 0">
                <sup class="text-primary">Page {{ paginatorPassed.pageCount > 0 ? paginatorPassed.page : 0 }} out of {{ paginatorPassed.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="failed">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('shortlist pet/print', $currentUser)): ?>
              <button ng-click="print_fail()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="text-center w30px">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> P.E. NO </th>
                    <th class="text-center"> POSITION TITLE </th>
                    <th class="text-center"> PLANTILLA ITEM NO. </th>
                    <th class="text-center"> SALARY GRADE </th>
                    <th class="text-center"> APPLICANT NAME </th>
                    <th class="text-center"> PLACE OF ASSIGNMENT </th>
                    <th class="text-center"> DATE FILED </th>
                    <th class="text-center"> STATUS </th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datasFailed">
                    <td class="text-center">{{ (paginatorFailed.page - 1 ) * paginatorFailed.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-center">{{ data.pe_no }}</td>
                    <td class="text-left">{{ data.position_name }}</td>
                    <td class="text-center">{{ data.item_num }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.office_name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-success"> PASSED </span>
                      <span ng-if="data.status == 2" class="label label-danger"> FAILED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('shortlist pet/view', $currentUser)): ?>
                          <a href="#/shortlist-pet/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datasFailed == null || datasFailed == ''">
                    <td colspan="11">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="failed({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorFailed.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="failed({ page: paginatorFailed.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesFailed" class="pagination-page {{ paginatorFailed.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="failed({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorFailed.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="failed({ page: paginatorFailed.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="failed({ page: paginatorFailed.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginatorFailed.pageCount > 0">
                <sup class="text-primary">Page {{ paginatorFailed.pageCount > 0 ? paginatorFailed.page : 0 }} out of {{ paginatorFailed.pageCount }}</sup>
              </div>
            </div>
          </div>
        </div>    
      </div> 
    </div>
  </div>
</div>
<?php endif ?>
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
                <option value="today">TODAY</option>
                <option value="date">DATE</option>
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <option value="custom-range">CUSTOM RANGE</option>>
              </select>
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
        <div ng-show="search.filterBy == 'custom-range'">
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
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilter(search)"> SEARCH</button>
        </div> 
      </div>
    </div>
  </div>
</div>