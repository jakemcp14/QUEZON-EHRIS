<?php if (hasAccess('salary schedule/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> JOB GRADE </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#offices" role="tab" data-toggle="tab">OFFICES</a></li>
            <li><a data-target="#mho-vet" role="tab" data-toggle="tab">MHO & VET</a></li>
          </ul>

          <div class="tab-content">
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin: 10px;">
              <?php if (hasAccess('salary schedule/add', $currentUser)): ?>
                <a href="#/plantilla-salary-schedule/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <?php if (hasAccess('salary schedule/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                <input type="text" class="form-control search yearpicker" placeholder="YEAR" ng-model="searchTxt" ng-change="searchy(searchTxt)">
              </div>
              <sup style="font-size:10px;color:gray">Press enter to search</sup>
            </div>

            <div class="tab-pane fade in active" id="offices">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <table class="table table-bordered center">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center" style="width: 30px">#</th>
                      <th class="text-center"> SALARY GRADE </th>
                      <th class="text-center"> DATE</th>
                      <th class="text-center"> STEP 1</th>
                      <th class="text-center"> STEP 2 </th>
                      <th class="text-center"> STEP 3 </th>
                      <th class="text-center"> STEP 4 </th>
                      <th class="text-center"> STEP 5 </th>
                      <th class="text-center"> STEP 6 </th>
                      <th class="text-center"> STEP 7 </th>
                      <th class="text-center"> STEP 8 </th>
                      <th class="text-center w90px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in plantillasalaryschedule | filter:{category_id:'2'}">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center uppercase">{{ data.step }}</td>
                      <td class="text-center uppercase">{{ data.schedule | date : 'y/M/d' }}</td>
                      <td class="text-center uppercase">{{ data.level1 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level2 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level3 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level4 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level5 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level6 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level7 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level8 | number : 2 }}</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('salary schedule/view', $currentUser)): ?>
                            <a href="#/plantilla-salary-schedule/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('salary schedule/edit', $currentUser)): ?>
                            <a href="#/plantilla-salary-schedule/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('salary schedule/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-show="(plantillasalaryschedule | filter:{category_id:'2'}).length == 0">
                      <td colspan="12" class="text-center">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt})">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
            </div>

            <div class="tab-pane fade" id="mho-vet">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <table class="table table-bordered center">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center" style="width: 30px">#</th>
                      <th class="text-center"> SALARY GRADE </th>
                      <th class="text-center"> DATE</th>
                      <th class="text-center"> STEP 1</th>
                      <th class="text-center"> STEP 2 </th>
                      <th class="text-center"> STEP 3 </th>
                      <th class="text-center"> STEP 4 </th>
                      <th class="text-center"> STEP 5 </th>
                      <th class="text-center"> STEP 6 </th>
                      <th class="text-center"> STEP 7 </th>
                      <th class="text-center"> STEP 8 </th>
                      <th class="text-center w90px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in plantillasalaryschedule | filter:{category_id:'1'}">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center uppercase">{{ data.step }}</td>
                      <td class="text-center uppercase">{{ data.schedule | date : 'y/M/d' }}</td>
                      <td class="text-center uppercase">{{ data.level1 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level2 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level3 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level4 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level5 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level6 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level7 | number : 2 }}</td>
                      <td class="text-center uppercase">{{ data.level8 | number : 2 }}</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('salary schedule/view', $currentUser)): ?>
                            <a href="#/plantilla-salary-schedule/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('salary schedule/edit', $currentUser)): ?>
                            <a href="#/plantilla-salary-schedule/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('salary schedule/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-show="(plantillasalaryschedule | filter:{category_id:'1'}).length == 0">
                      <td colspan="12" class="text-center">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt})">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate, year:searchTxt })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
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