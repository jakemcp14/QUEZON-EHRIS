<?php if (hasAccess('loan management/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> LOANS MANAGEMENT</div>
    <div class="panel-body">

      <!-- Dynamic Tab Navigation -->
      <ul class="nav nav-tabs" role="tablist">
        <li ng-repeat="loantype in loantypes"
          ng-class="{active: $index === 0}">
          <a data-target="#{{getTabId(loantype.value)}}"
            role="tab"
            data-toggle="tab"
            ng-click="onTabChange(loantype)">
            {{loantype.value}}
          </a>
        </li>
      </ul>

      <div class="tab-content">
        <div ng-repeat="loantype in loantypes"
          id="{{getTabId(loantype.value)}}"
          class="tab-pane"
          ng-class="{active: $index === 0}">

          <hr>

          <!-- Action Buttons + Search -->
          <div class="row">
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a ng-if="$index === 0"
                href="#/loan/add"
                class="btn btn-primary btn-sm btn-min modal-form">
                <i class="fa fa-plus"></i> ADD
              </a>
              <a href="javascript:void(0)"
                class="btn btn-success btn-sm btn-min"
                ng-click="advance_search()">
                <i class="fa fa-search"></i> ADVANCE SEARCH
              </a>
              <?php if (hasAccess('loan management/print', $currentUser)): ?>
                <button type="button"
                  class="btn btn-danger btn-sm btn-min"
                  ng-click="printLoan(loantype)">
                  <i class="fa fa-print"></i> PRINT
                </button>
              <?php endif ?>
              <button type="button"
                class="btn btn-warning btn-sm btn-min"
                ng-click="reload()">
                <i class="fa fa-refresh"></i> RELOAD
              </button>
              <?php if (hasAccess('loan management/import', $currentUser)): ?>
                <button type="button"
                  class="btn btn-success btn-sm btn-min"
                  ng-click="import()">
                  <i class="fa fa-file-excel-o"></i> IMPORT
                </button>
              <?php endif ?>
            </div>

            <div class="col-md-4 col-sm-12 col-xs-12">
              <input type="text"
                class="form-control search"
                placeholder="SEARCH HERE"
                ng-model="strSearch"
                ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
          </div>

          <hr>

          <!-- Table -->
          <div class="row">
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr>
                    <th class="text-right" colspan="6">GRAND TOTAL</th>
                    <th class="text-right">{{ loans[getTabId(loantype.value)].total.deduction | number : 2 }}</th>
                    <th class="text-right">{{ loans[getTabId(loantype.value)].total.amount | number : 2 }}</th>
                    <th class="text-right">{{ loans[getTabId(loantype.value)].total.balance | number : 2 }}</th>
                    <th class="w90px"></th>
                  </tr>
                  <tr class="bg-info">
                    <th class="text-center w30px"> # </th>
                    <th class="text-center"> REFERENCE # </th>
                    <th class="text-center"> EMPLOYEE NUMBER </th>
                    <th class="text-center"> EMPLOYEE NAME </th>
                    <th class="text-center"> LOAN TYPE </th>
                    <th class="text-center"> DATE GRANTED </th>
                    <th class="text-center"> DEDUCTION </th>
                    <th class="text-center"> LOAN AMOUNT </th>
                    <th class="text-center"> BALANCE </th>
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in loans[getTabId(loantype.value)].data">
                    <td class="text-center">{{ (loans[getTabId(loantype.value)].paginator.page - 1) * loans[getTabId(loantype.value)].paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.code }}</td>
                    <td class="text-center">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.type }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="text-right">{{ data.deduction | number:2 }}</td>
                    <td class="text-right">{{ data.amount | number:2 }}</td>
                    <td class="text-right">{{ data.balance | number:2 }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('loan management/view', $currentUser)): ?>
                          <a href="#/loan/view/{{ data.id }}" class="btn btn-success" title="VIEW">
                            <i class="fa fa-eye"></i>
                          </a>
                        <?php endif ?>
                        <?php if (hasAccess('loan management/edit', $currentUser)): ?>
                          <a href="#/loan/edit/{{ data.id }}" class="btn btn-primary" title="EDIT">
                            <i class="fa fa-edit"></i>
                          </a>
                        <?php endif ?>
                        <?php if (hasAccess('loan management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE">
                            <i class="fa fa-trash"></i>
                          </a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="!loans[getTabId(loantype.value)].data.length">
                    <td colspan="10">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Pagination -->
          <div class="row">
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)"
                    ng-click="loadLoanData(loantype.value, { page: 1, search: strSearch, date: dateToday, startDate: startDate, endDate: endDate, loan_type_id: loantype.id })">
                    <sub>&laquo;&laquo;</sub>
                  </a>
                </li>
                <li class="prevPage {{ !loans[getTabId(loantype.value)].paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)"
                    ng-click="loadLoanData(loantype.value, { page: loans[getTabId(loantype.value)].paginator.page - 1, search: strSearch, date: dateToday, startDate: startDate, endDate: endDate, loan_type_id: loantype.id })">
                    &laquo;
                  </a>
                </li>
                <li ng-repeat="page in loans[getTabId(loantype.value)].pages"
                  class="pagination-page {{ loans[getTabId(loantype.value)].paginator.page == page.number ? 'active':''}}">
                  <a href="javascript:void(0)"
                    class="text-center"
                    ng-click="loadLoanData(loantype.value, { page: page.number, search: strSearch, date: dateToday, startDate: startDate, endDate: endDate, loan_type_id: loantype.id })">
                    {{ page.number }}
                  </a>
                </li>
                <li class="nextPage {{ !loans[getTabId(loantype.value)].paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)"
                    ng-click="loadLoanData(loantype.value, { page: loans[getTabId(loantype.value)].paginator.page + 1, search: strSearch, date: dateToday, startDate: startDate, endDate: endDate, loan_type_id: loantype.id })">
                    &raquo;
                  </a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)"
                    ng-click="loadLoanData(loantype.value, { page: loans[getTabId(loantype.value)].paginator.pageCount, search: strSearch, date: dateToday, startDate: startDate, endDate: endDate, loan_type_id: loantype.id })">
                    <sub>&raquo;&raquo;</sub>
                  </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="loans[getTabId(loantype.value)].paginator.pageCount > 0">
                <sup class="text-primary">
                  Page {{ loans[getTabId(loantype.value)].paginator.pageCount > 0 ? loans[getTabId(loantype.value)].paginator.page : 0 }}
                  out of {{ loans[getTabId(loantype.value)].paginator.pageCount }}
                </sup>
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
                <option value="custom-range">CUSTOM RANGE</option>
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
        <div class="col-md-12">
          <div class="form-group">
            <label>LOAN TYPE</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-user"></i></span>
              <select class="form-control input-sm uppercase" ng-model="search.loan_type_id" ng-options="opt.id as opt.value for opt in loantypes" data-validation-engine="validate[required]">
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
    </div>
  </div>
</div>