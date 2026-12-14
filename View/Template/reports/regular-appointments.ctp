<?php if (hasAccess('regular plantilla/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PLANTILLA PERSONNELS </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#main" role="tab" data-toggle="tab">PLANTILLA PERSONNEL</a></li>
            <li><a data-target="#form2" role="tab" data-toggle="tab">CS FORM No. 2</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="main">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('regular plantilla/print', $currentUser)): ?>
                    <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                  <?php endif ?>
                  <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                </div>
              </div>
              <div class="col-md-4 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered center">
                  <thead>
                    <tr>
                      <th class="column-num" rowspan="2">Item No.</th>
                      <th class="column-item" rowspan="2">Position Title</th>
                      <th colspan="2" class="header-group">Annual Salary</th>
                      <th class="narrow-column" rowspan="2">SG</th>
                      <th class="narrow-column" rowspan="2">S<br>T<br>E<br>P</th>
                      <th colspan="5" class="header-group">AREA</th>
                      <th class="narrow-column" rowspan="2">LEVEL</th>
                      <th colspan="4" class="header-group">Name of Incumbent</th>
                      <th class="narrow-column" rowspan="2">Date of Birth<br>(mm/dd/yyyy)</th>
                      <th class="narrow-column" rowspan="2">Date of Original<br>Appointment<br>(mm/dd/yyyy)</th>
                      <th class="narrow-column" rowspan="2">Date of Last<br>Promotion</th>
                      <th class="narrow-column" rowspan="2">STATUS</th>
                    </tr>
                    <tr>
                      <th class="narrow-column">Authorized</th>
                      <th class="narrow-column">Actual</th>
                      <th class="narrow-column">C<br>O<br>D<br>E</th>
                      <th class="narrow-column">T<br>Y<br>P<br>E</th>
                      <th class="narrow-column">P<br>E<br>L</th>
                      <th class="narrow-column">T<br>Y<br>P<br>E</th>
                      <th class="narrow-column">L<br>E<br>V<br>E<br>L</th>
                      <th class="column-name">Last Name</th>
                      <th class="column-name">First Name</th>
                      <th class="narrow-column">M.I.</th>
                      <th class="narrow-column">Suffix</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- OUTER LOOP: Plantilla Positions -->
                    <tr ng-repeat-start="position in regulars" class="position-header">
                      <td colspan="20" class="uppercase text-left"><strong>{{ position.position_title }}</strong></td>
                    </tr>

                    <!-- INNER LOOP: Employees in this position -->
                    <tr ng-repeat="employee in position.employees" ng-repeat-end>
                      <td class="text-left">{{ position.item_number }}</td>
                      <td class="uppercase text-left">{{ position.position_title }}</td>
                      <td class="text-right">{{ position.authorized | number : 2 }}</td>
                      <td class="text-right">{{ position.actual | number : 2 }}</td>
                      <td class="text-center">{{ position.salary_grade }}</td>
                      <td class="text-center">{{ position.step }}</td>
                      <td class="text-center">{{ position.area_code }}</td>
                      <td class="text-center">{{ position.area_type }}</td>
                      <td class="text-center">{{ position.area_pel }}</td>
                      <td class="text-center">{{ position.area_type2 }}</td>
                      <td class="text-center">{{ position.area_level }}</td>
                      <td class="text-center">{{ position.level }}</td>
                      <td class="uppercase text-left">{{ employee.lastName }}</td>
                      <td class="uppercase text-left">{{ employee.firstName }}</td>
                      <td class="uppercase text-center">{{ employee.middle_initial }}</td>
                      <td class="uppercase text-center">{{ employee.suffix }}</td>
                      <td class="text-center">{{ employee.birth_date }}</td>
                      <td class="text-center">{{ employee.date_appointment }}</td>
                      <td class="text-center">{{ employee.date_promotion }}</td>
                      <td class="uppercase text-center">{{ employee.status }}</td>
                    </tr>

                    <!-- No data message -->
                    <tr ng-show="regulars == null || regulars == ''">
                      <td colspan="20" class="text-center">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>

            </div>
            <div class="tab-pane" id="form2">

              <div class="clearfix"></div>
              <hr>
              <div class="col-md-8">
                <div class="btn-group btn-group-sm btn-min">
                  <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                  <?php if (hasAccess('regular plantilla/print', $currentUser)): ?>
                    <button ng-click="printForm2()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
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
                <table class="table table-bordered center">
                  <thead>
                    <tr>
                      <th class="column-num" rowspan="2">Item No.</th>
                      <th class="column-item" rowspan="2">Position Title</th>
                      <th colspan="2" class="header-group">Annual Salary</th>
                      <th class="narrow-column" rowspan="2">SG</th>
                      <th class="narrow-column" rowspan="2">S<br>T<br>E<br>P</th>
                      <th colspan="5" class="header-group">AREA</th>
                      <th class="narrow-column" rowspan="2">LEVEL</th>
                      <th colspan="4" class="header-group">Name of Incumbent</th>
                      <th class="narrow-column" rowspan="2">Date of Birth<br>(mm/dd/yyyy)</th>
                      <th class="narrow-column" rowspan="2">Date of Original<br>Appointment<br>(mm/dd/yyyy)</th>
                      <th class="narrow-column" rowspan="2">Date of Last<br>Promotion</th>
                      <th class="narrow-column" rowspan="2">STATUS</th>
                    </tr>
                    <tr>
                      <th class="narrow-column">Authorized</th>
                      <th class="narrow-column">Actual</th>
                      <th class="narrow-column">C<br>O<br>D<br>E</th>
                      <th class="narrow-column">T<br>Y<br>P<br>E</th>
                      <th class="narrow-column">P<br>E<br>L</th>
                      <th class="narrow-column">T<br>Y<br>P<br>E</th>
                      <th class="narrow-column">L<br>E<br>V<br>E<br>L</th>
                      <th class="column-name">Last Name</th>
                      <th class="column-name">First Name</th>
                      <th class="narrow-column">M.I.</th>
                      <th class="narrow-column">Suffix</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- OUTER LOOP: Plantilla Positions -->
                    <tr ng-repeat-start="position in regulars" class="position-header">
                      <td colspan="20" class="uppercase text-left"><strong>{{ position.position_title }}</strong></td>
                    </tr>

                    <!-- INNER LOOP: Employees in this position -->
                    <tr ng-repeat="employee in position.employees" ng-repeat-end>
                      <td class="text-left">{{ position.item_number }}</td>
                      <td class="uppercase text-left">{{ position.position_title }}</td>
                      <td class="text-right">{{ position.authorized | number : 2 }}</td>
                      <td class="text-right">{{ position.actual | number : 2 }}</td>
                      <td class="text-center">{{ position.salary_grade }}</td>
                      <td class="text-center">{{ position.step }}</td>
                      <td class="text-center">{{ position.area_code }}</td>
                      <td class="text-center">{{ position.area_type }}</td>
                      <td class="text-center">{{ position.area_pel }}</td>
                      <td class="text-center">{{ position.area_type2 }}</td>
                      <td class="text-center">{{ position.area_level }}</td>
                      <td class="text-center">{{ position.level }}</td>
                      <td class="uppercase text-left">{{ employee.lastName }}</td>
                      <td class="uppercase text-left">{{ employee.firstName }}</td>
                      <td class="uppercase text-center">{{ employee.middle_initial }}</td>
                      <td class="uppercase text-center">{{ employee.suffix }}</td>
                      <td class="text-center">{{ employee.birth_date }}</td>
                      <td class="text-center">{{ employee.date_appointment }}</td>
                      <td class="text-center">{{ employee.date_promotion }}</td>
                      <td class="uppercase text-center">{{ employee.status }}</td>
                    </tr>

                    <!-- No data message -->
                    <tr ng-show="regulars == null || regulars == ''">
                      <td colspan="20" class="text-center">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !form2paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: form2paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
                </li>
                <li ng-repeat="page in form2pages" class="pagination-page {{ form2paginator.page == page.number ? 'active':''}}">
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !form2paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: form2paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: form2paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="form2paginator.pageCount > 0">
                <sup class="text-primary">Page {{ form2paginator.pageCount > 0 ? form2paginator.page : 0 }} out of {{ form2paginator.pageCount }}</sup>
              </div>

            </div>
          </div>
        </div>
      </div>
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

  #office {
    min-width: 200px;
    max-width: 200px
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
        <div class="col-md-12">
          <div class="form-group">
            <label>OFFICE</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.office" ng-options="opt.id as opt.value for opt in offices">
                <option value=""></option>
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