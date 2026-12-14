<?php if (hasAccess('opcr ipcr request/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> OPCR AND IPCR REQUEST </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <!-- <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#pending" role="tab" data-toggle="tab">PENDING</a></li>
          <li><a data-target ="#endorsed" role="tab" data-toggle="tab">ENDORSED</a></li>
          <li><a data-target ="#approved" role="tab" data-toggle="tab">APPROVED</a></li>
          <li><a data-target ="#disapproved" role="tab" data-toggle="tab">DISAPPROVED</a></li>
          <li><a data-target ="#cancelled" role="tab" data-toggle="tab">CANCELLED</a></li> -->
          </ul>

          <div class="tab-content">
            <div class="tab-pane active" id="pending">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <?php if (hasAccess('opcr ipcr request/add', $currentUser)): ?>
                    <a href="#/admin-opcr-ipcr-request/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                  <?php endif ?>
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('opcr ipcr request/print', $currentUser)): ?>
                    <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>

              <div class="clearfix"></div>
              <hr>
              <div class="col-md-3">
                <div class="form-group">
                  <label> FILTER BY TYPE </label>
                  <select ng-model="data.type_id" class="form-control" ng-change="typeIdRequest(data.type_id)">
                    <option value="0">All</option>
                    <option value="1">OPCR</option>
                    <option value="2">IPCR</option>
                  </select>
                </div>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover center vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w10px" style="width: 10px">#</th>
                      <th class="text-center" style="width: 200px"> CONTROL NO. </th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> TYPE </th>
                      <th class="text-center"> DATE REQUESTED </th>
                      <!-- <th class="text-center"> STATUS </th> -->
                      <th id="action"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datas">
                      <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.control_no }}</td>
                      <td class="text-center">{{ data.employee_number }}</td>
                      <td class="text-left uppercase">{{ data.employee_name }}</td>
                      <td class="text-left uppercase">{{ data.office }}</td>
                      <td class="text-left uppercase">{{ data.position }}</td>
                      <td class="text-left uppercase">{{ data.type_id }}</td>

                      <td class="text-center uppercase">{{ data.date_requested }}</td>
                      <!-- <td class="w90px text-center">
                      <span ng-if="data.status == 4" class="label label-danger"> CANCELLED </span>
                      <span ng-if="data.status == 3" class="label label-danger"> DISAPPROVED </span>
                      <span ng-if="data.status == 2" class="label label-info"> APPROVED </span>
                      <span ng-if="data.status == 1" class="label label-success"> ENDORSED </span>
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                    </td> -->
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('opcr ipcr request/view', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/edit/{{ data.id }}" ng-disabled="data.status != 0" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" ng-disabled="data.status != 0" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="datas == null || datas ==''">
                      <td colspan="9" class="text-center">No data available</td>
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
                  <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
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
            <div class="tab-pane" id="endorsed">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('opcr ipcr request/print', $currentUser)): ?>
                    <button ng-click="printEndorsed()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover center vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w10px" style="width: 10px">#</th>
                      <th class="text-center" style="width: 200px"> REF NO. </th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE FILED </th>
                      <th class="text-center"> STATUS </th>
                      <th id="action"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datasEndorsed">
                      <td class="text-center">{{ (paginatorEndorsed.page - 1) * paginatorEndorsed.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.control_no }}</td>
                      <td class="text-center">{{ data.employee_number }}</td>
                      <td class="text-left uppercase">{{ data.employee_name }}</td>
                      <td class="text-left uppercase">{{ data.office }}</td>
                      <td class="text-left uppercase">{{ data.position }}</td>
                      <td class="text-left uppercase">{{ data.date_requested }}</td>
                      <td class="w90px text-center">
                        <span ng-if="data.status == 4" class="label label-danger"> CANCELLED </span>
                        <span ng-if="data.status == 3" class="label label-danger"> DISAPPROVED </span>
                        <span ng-if="data.status == 2" class="label label-info"> APPROVED </span>
                        <span ng-if="data.status == 1" class="label label-success"> ENDORSED </span>
                        <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('opcr ipcr request/view', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/edit/{{ data.id }}" ng-disabled="data.status != 0" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" ng-disabled="data.status != 0" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="datasEndorsed == null || datasEndorsed ==''">
                      <td colspan="9" class="text-center">No data available</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="endorsed({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginatorEndorsed.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="endorsed({ page: paginatorEndorsed.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pagesEndorsed" class="pagination-page {{ paginatorEndorsed.page == page.number ? 'active':''}}">
                    <a href="javascript:void(0)" class="text-center" ng-click="endorsed({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginatorEndorsed.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="endorsed({ page: paginatorEndorsed.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="endorsed({ page: paginatorEndorsed.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginatorEndorsed.pageCount > 0">
                  <sup class="text-primary">Page {{ paginatorEndorsed.pageCount > 0 ? paginatorEndorsed.page : 0 }} out of {{ paginatorEndorsed.pageCount }}</sup>
                </div>
              </div>

            </div>

            <div class="tab-pane" id="approved">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('opcr ipcr request/print', $currentUser)): ?>
                    <button ng-click="printApproved()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover center vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w10px" style="width: 10px">#</th>
                      <th class="text-center" style="width: 200px"> REF NO. </th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE FILED </th>
                      <th class="text-center"> STATUS </th>
                      <th id="action"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datasApproved">
                      <td class="text-center">{{ (paginatorApproved.page - 1) * paginatorApproved.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.control_no }}</td>
                      <td class="text-center">{{ data.employee_number }}</td>
                      <td class="text-left uppercase">{{ data.employee_name }}</td>
                      <td class="text-left uppercase">{{ data.office }}</td>
                      <td class="text-left uppercase">{{ data.position }}</td>
                      <td class="text-left uppercase">{{ data.date_requested }}</td>
                      <td class="w90px text-center">
                        <span ng-if="data.status == 4" class="label label-danger"> CANCELLED </span>
                        <span ng-if="data.status == 3" class="label label-danger"> DISAPPROVED </span>
                        <span ng-if="data.status == 2" class="label label-info"> APPROVED </span>
                        <span ng-if="data.status == 1" class="label label-success"> ENDORSED </span>
                        <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('opcr ipcr request/view', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/edit/{{ data.id }}" ng-disabled="data.status != 0" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" ng-disabled="data.status != 0" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="datasApproved == null || datasApproved ==''">
                      <td colspan="9" class="text-center">No data available</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="approved({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginatorApproved.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pagesApproved" class="pagination-page {{ paginatorApproved.page == page.number ? 'active':''}}">
                    <a href="javascript:void(0)" class="text-center" ng-click="approved({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginatorApproved.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginatorApproved.pageCount > 0">
                  <sup class="text-primary">Page {{ paginatorApproved.pageCount > 0 ? paginatorApproved.page : 0 }} out of {{ paginatorApproved.pageCount }}</sup>
                </div>
              </div>

            </div>

            <div class="tab-pane" id="disapproved">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('opcr ipcr request/print', $currentUser)): ?>
                    <button ng-click="printDisapproved()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover center vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w10px" style="width: 10px">#</th>
                      <th class="text-center" style="width: 200px"> REF NO. </th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE FILED </th>
                      <th class="text-center"> STATUS </th>
                      <th id="action"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datasDisapproved">
                      <td class="text-center">{{ (paginatorDisapproved.page - 1) * paginatorDisapproved.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.control_no }}</td>
                      <td class="text-center">{{ data.employee_number }}</td>
                      <td class="text-left uppercase">{{ data.employee_name }}</td>
                      <td class="text-left uppercase">{{ data.office }}</td>
                      <td class="text-left uppercase">{{ data.position }}</td>
                      <td class="text-left uppercase">{{ data.date_requested }}</td>
                      <td class="w90px text-center">
                        <span ng-if="data.status == 4" class="label label-danger"> CANCELLED </span>
                        <span ng-if="data.status == 3" class="label label-danger"> DISAPPROVED </span>
                        <span ng-if="data.status == 2" class="label label-info"> APPROVED </span>
                        <span ng-if="data.status == 1" class="label label-success"> ENDORSED </span>
                        <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('opcr ipcr request/view', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/edit/{{ data.id }}" ng-disabled="data.status != 0" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" ng-disabled="data.status != 0" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="datasDisapproved == null || datasDisapproved ==''">
                      <td colspan="9" class="text-center">No data available</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="disapproved({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginatorDisapproved.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pagesDisapproved" class="pagination-page {{ paginatorDisapproved.page == page.number ? 'active':''}}">
                    <a href="javascript:void(0)" class="text-center" ng-click="disapproved({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginatorDisapproved.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginatorDisapproved.pageCount > 0">
                  <sup class="text-primary">Page {{ paginatorDisapproved.pageCount > 0 ? paginatorDisapproved.page : 0 }} out of {{ paginatorDisapproved.pageCount }}</sup>
                </div>
              </div>

            </div>

            <div class="tab-pane" id="cancelled">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('opcr ipcr request/print', $currentUser)): ?>
                    <button ng-click="printCancelled()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover center vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w10px" style="width: 10px">#</th>
                      <th class="text-center" style="width: 200px"> REF NO. </th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE FILED </th>
                      <th class="text-center"> STATUS </th>
                      <th id="action"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datasCancelled">
                      <td class="text-center">{{ (paginatorCancelled.page - 1) * paginatorCancelled.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.control_no }}</td>
                      <td class="text-center">{{ data.employee_number }}</td>
                      <td class="text-left uppercase">{{ data.employee_name }}</td>
                      <td class="text-left uppercase">{{ data.office }}</td>
                      <td class="text-left uppercase">{{ data.position }}</td>
                      <td class="text-left uppercase">{{ data.date_requested }}</td>
                      <td class="w90px text-center">
                        <span ng-if="data.status == 4" class="label label-danger"> CANCELLED </span>
                        <span ng-if="data.status == 3" class="label label-danger"> DISAPPROVED </span>
                        <span ng-if="data.status == 2" class="label label-info"> APPROVED </span>
                        <span ng-if="data.status == 1" class="label label-success"> ENDORSED </span>
                        <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('opcr ipcr request/view', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
                            <a href="#/admin-opcr-ipcr-request/edit/{{ data.id }}" ng-disabled="data.status != 0" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('opcr ipcr request/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" ng-disabled="data.status != 0" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="datasCancelled == null || datasCancelled ==''">
                      <td colspan="9" class="text-center">No data available</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="cancelled({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginatorCancelled.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="cancelled({ page: paginatorCancelled.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pagesCancelled" class="pagination-page {{ paginatorCancelled.page == page.number ? 'active':''}}">
                    <a href="javascript:void(0)" class="text-center" ng-click="cancelled({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginatorCancelled.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="cancelled({ page: paginatorCancelled.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="cancelled({ page: paginatorCancelled.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginatorCancelled.pageCount > 0">
                  <sup class="text-primary">Page {{ paginatorCancelled.pageCount > 0 ? paginatorCancelled.page : 0 }} out of {{ paginatorCancelled.pageCount }}</sup>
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

<div class="modal fade" id="advance-search-modal-approved">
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
                <input type="text" class="form-control monthpicker2 input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilterApproved(search)"> SEARCH</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="advance-search-modal-disapproved">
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
                <input type="text" class="form-control monthpicker3 input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilterDisapproved(search)"> SEARCH</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="advance-search-modal-cancelled">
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
                <input type="text" class="form-control monthpicker3 input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilterCancelled(search)"> SEARCH</button>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
  #action {
    min-width: 100px;
    max-width: 100px
  }
</style>