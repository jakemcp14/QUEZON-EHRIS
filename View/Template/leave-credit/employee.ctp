<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE'S LEAVE CARD </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> 
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD</button>
        </div>
      </div>        
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <div class="row" ng-show ="data.LeaveCreditComputation.length > 0">
          <div class="col-md-12" style="width:100%; overflow-y:auto;">
            <ul class="nav nav-tabs" role="tablist">
              <li ng-repeat="sub in data.LeaveCreditComputation" ng-class="{active: currentYear == sub.year}">
                <a href="javascript:void(0)" role="tab" ng-click="setYear(sub)">{{ sub.year }}</a>
              </li>
            </ul>
            <div class="tab-content">
              <div class="tab-pane active" role="tabpanel" id="{{ currentYear }}">
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped table-hover">
                    <thead>
                      <tr>
                        <th style="width: 15px;" rowspan="2">#</th>
                        <th class="text-center" rowspan="2"> PERIOD </th>
                        <th class="text-center" rowspan="2"> PARTICULARS </th>
                        <th class="text-center" colspan="4"> VACATION LEAVE </th>
                        <th class="text-center" colspan="4"> SICK LEAVE </th>
                        <th class="text-center" rowspan="2"> DATE & ACTION<br>TAKEN ON APPLICATION<br>FOR LEAVE </th>
                        <th class="text-center" rowspan="2"> ACTION </th>
                      </tr>
                      <tr>
                        <th class="text-center">EARNED</th>
                        <th class="text-center">ABS/UND<br>WP</th>
                        <th class="text-center">BALANCE</th>
                        <th class="text-center">ABS/UND<br>WOP</th>
                        <th class="text-center">EARNED</th>
                        <th class="text-center">ABS/UND<br>WP</th>
                        <th class="text-center">BALANCE</th>
                        <th class="text-center">ABS/UND<br>WOP</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-if="computations.length > 0">
                        <th class="text-center" colspan="2">{{ lcyear.year }}</th>
                        <th class="text-left">BALANCE BROUGHT FORWARD</th>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <th class="text-center" ng-show="!editingBF">{{ lcyear.bf_vl_balance | number : 3 }}</th>
                        <th class="text-center" ng-show="editingBF"><input type="number" class="form-control input-sm text-center" ng-model="bf_vl" step="0.001" style="display: inline-block; width: 80px;"></th>
                        <td class="text-center"></td>
                        <th class="text-center"></th>
                        <td class="text-center"></td>
                        <th class="text-center" ng-show="!editingBF">{{ lcyear.bf_sl_balance | number : 3 }}</th>
                        <th class="text-center" ng-show="editingBF"><input type="number" class="form-control input-sm text-center" ng-model="bf_sl" step="0.001" style="display: inline-block; width: 80px;"></th>
                        <td class="text-left">
                          <div ng-show="!editingBF">
                            <button class="btn btn-xs btn-default" ng-click="startEditBF()"><i class="fa fa-pencil"></i> Edit BF</button>
                          </div>
                          <div ng-show="editingBF">
                            <button class="btn btn-xs btn-primary" ng-click="saveBF()"><i class="fa fa-check"></i> Save</button>
                            <button class="btn btn-xs btn-default" ng-click="cancelBF()"><i class="fa fa-times"></i> Cancel</button>
                          </div>
                        </td>
                      </tr>
                      <tr ng-repeat="computation in computations">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-left">{{ computation.period }}</td>
                        <td class="text-left">{{ computation.particulars }}</td>
                        <td class="text-center">{{ computation.vl_earned | number : 3 }}</td>
                        <td class="text-center">{{ computation.vl_wp | number : 3 }}</td>
                        <td class="text-center">{{ computation.vl_balance | number : 3 }}</td>
                        <td class="text-center">{{ computation.vl_wop | number : 3 }}</td>
                        <td class="text-center">{{ computation.sl_earned | number : 3 }}</td>
                        <td class="text-center">{{ computation.sl_wp | number : 3 }}</td>
                        <td class="text-center">{{ computation.sl_balance | number : 3 }}</td>
                        <td class="text-center">{{ computation.sl_wop | number : 3 }}</td>
                        <td class="text-left">{{ computation.action }}</td>
                        <td class="text-center"></td>
                      </tr>
                      <tr ng-if="computations.length > 0">
                        <th class="text-center"></th>
                        <th class="text-center"></th>
                        <th class="text-left">BALANCE CARRIED FORWARD</th>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <th class="text-center">{{ lcyear.bc_vl_balance | number : 3 }}</th>
                        <td class="text-center"></td>
                        <th class="text-center"></th>
                        <td class="text-center"></td>
                        <th class="text-center">{{ lcyear.bc_sl_balance | number : 3 }}</th>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                      </tr>
                      <tr ng-if="!computations.length">
                        <td class="text-center" colspan="13">No data available.</td>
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
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
  </div>
</div>