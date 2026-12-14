<?php if (hasAccess('disbursement voucher/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DV and OS </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#dv" role="tab" data-toggle="tab">DV</a></li>
            <li><a data-target="#os" role="tab" data-toggle="tab">OS</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="dv">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                <?php if (hasAccess('disbursement voucher/add', $currentUser)): ?>
                  <a href="#/disbursement-voucher/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD ENTRY </a>
                <?php endif ?>
                <?php if (hasAccess('disbursement voucher/print', $currentUser)): ?>
                  <a ng-click="printIndex()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                <?php endif ?>
                <?php if (hasAccess('disbursement voucher/print', $currentUser)): ?>
                  <a ng-click="printIndexCheck()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT CHECK </a>
                <?php endif ?>
                <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH </button>
                <a ng-click="reload()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-refresh"></i> RELOAD</a>
              </div>
              <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searchy(searchTxt)">
                <sup style="font-size:10px;color:gray">Press enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-hover table-entries vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w30px">#</th>
                      <th class="text-center w150px"> PAYROLL CODE </th>
                      <th class="text-center w90px"> TYPE </th>
                      <th class="text-center w90px"> DV. NO </th>
                      <th class="text-center w90px"> DATE </th>
                      <th class="text-center w90px"> AMOUNT </th>
                      <th colspan="3" class="text-center"> EXPLANATION </th>
                      <th class="w120px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="entry in entries" style="border-bottom: 4px #B3B3B3 solid">
                      <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1  }}</td>
                      <td class="text-center">{{ entry.pay_code }}</td>
                      <td class="text-center">{{ entry.type_of_remmitance }}</td>
                      <td class="text-left uppercase">{{ entry.code }}</td>
                      <td class="text-center uppercase">{{ entry.date }}</td>
                      <td class="text-right uppercase">{{ entry.amount | number:2 }}</td>
                      <th class="uppercase italic text-left" colspan="3">{{ entry.explanation }}</th>
                      <td class="text-center">
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('disbursement voucher/view', $currentUser)): ?>
                            <a class="btn btn-success no-border-radius" href="#/disbursement-voucher/view/{{ entry.id }}"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('disbursement voucher/edit', $currentUser)): ?>
                            <a class="btn btn-primary no-border-radius" href="#/disbursement-voucher/edit/{{entry.id}}"><i class="fa fa-pencil"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('disbursement voucher/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove($index,entry)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="entries == ''">
                      <td colspan="10" class="text-center">No data available..</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, date: dateToday,startDate : startDate , endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, date: dateToday,startDate : startDate , endDate : endDate })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                    <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, date: dateToday,startDate : startDate , endDate : endDate })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, date: dateToday,startDate : startDate , endDate : endDate })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, date: dateToday,startDate : startDate , endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginator.pageCount > 0">
                  <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                </div>
              </div>
            </div>

            <div class="tab-pane" id="os">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                <?php if (hasAccess('disbursement voucher/add', $currentUser)): ?>
                  <a href="#/disbursement-voucher/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD ENTRY </a>
                <?php endif ?>
                <!-- <?php if (hasAccess('disbursement voucher/print', $currentUser)): ?>
                  <a ng-click="printIndexOS()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                <?php endif ?> -->
                <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH </button>
                <a ng-click="reload()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-refresh"></i> RELOAD</a>
              </div>
              <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searchy(searchTxt)">
                <sup style="font-size:10px;color:gray">Press enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-hover table-entries vcenter">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w30px">#</th>
                      <th class="text-center w150px"> PAYROLL CODE </th>
                      <th class="text-center w90px"> TYPE </th>
                      <th class="text-center w90px"> OS. NO </th>
                      <th class="text-center w90px"> DATE </th>
                      <th class="text-center w90px"> AMOUNT </th>
                      <th colspan="3" class="text-center"> EXPLANATION </th>
                      <th class="w120px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td colspan="10" class="text-center">No data available..</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <style>
    .table-entries>tbody:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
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
                <option value="date">DATE</option>
                <option value="today">TODAY</option>
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <option value="custom-range">CUSTOM RANGE</option>
              </select>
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

<!-- view accounting entry sub -->
<div class="modal fade" id="view-entry-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">VIEW ENTRY</h4>
        <!-- <button type="button" class="btn btn-danger"> PRINT</button> -->
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-condensed table-hover table-entries vcenter">
              <thead>
                <tr>
                  <th class="text-center w150px">LEDGER</th>
                  <th class="text-center w90px">CODE</th>
                  <th class="text-center w90px">DATE</th>
                  <th colspan="4" class="text-center">EXPLANATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-center uppercase">{{ data_entry.book }}</th>
                  <th class="text-center uppercase">{{ data_entry.dv_no }}</th>
                  <th class="text-center uppercase">{{ data_entry.date }}</th>
                  <th class="uppercase italic text-center" colspan="4">{{ data_entry.explanation }}</th>
                </tr>
                <tr>
                  <th class="text-center" colspan="5"></th>
                  <th class="text-right w120px">DEBIT</th>
                  <th class="text-right w120px">CREDIT</th>
                </tr>
                <tr ng-repeat="sub in data_entry.subs.data">
                  <td class="text-right uppercase" ng-hide="sub.debit == 0 && sub.credit == 0" colspan="5">{{ sub.name }}</td>
                  <td class="text-right" ng-hide="sub.debit == 0 && sub.credit == 0">{{ sub.debit != 0?  (sub.debit | number:2)  : '' }}</td>
                  <td class="text-right" ng-hide="sub.debit == 0 && sub.credit == 0">{{ sub.credit != 0? (sub.credit | number:2) : '' }}</td>
                </tr>
                <tr>
                  <th class="text-right uppercase" colspan="5">TOTAL</th>
                  <th class="text-right">{{ data_entry.subs.debit  | number:2 }}</th>
                  <th class="text-right">{{ data_entry.subs.credit | number:2 }}</th>
                </tr>
              </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>