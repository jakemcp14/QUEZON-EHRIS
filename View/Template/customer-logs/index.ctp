
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CUSTOMER LOGS</div>
    <div class="panel-body">
      <div class="row">


        <div class="col-md-3">
          <a href="#/customer-log/add" class="pull-right btn btn-primary btn-block btn-sm modal-form"><i class="fa fa-plus"></i> NEW LOG</a>
        </div>
        <div class="col-md-2">
          <button type="button" class="btn btn-danger btn-block btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
        </div>


        <!-- <div class="col-md-3  col-md-offset-2" >
          <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
            <input type="text" class="form-control datepicker input-sm uppercase" ng-model="strSearch" ng-change="search(strSearch)">
          </div>
        </div> -->
        <div class="col-md-4 pull-right">
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="load({ search: searchTxt })">
          <sup style="font-size:10px;color:gray">Press Enter to search</sup>
        </div>

        <div class="clearfix"></div>
        <hr>

        <div class="col-md-12">
          <table class="table table-bordered center">
            <thead>
              <tr>
                <th class="w30px"></th>
                <th class="w150px">DATE/TIME</th>
                <th class="w150px">DEPARTMENT</th>
                <th>GUEST NAME</th>
                <th class="">CONCERN</th>
                <th class="w60px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="log in customerLogs">
                <td>{{  (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                <td class="uppercase">{{ log.created | dateFormat: 'MM/dd/yyyy' }} {{ log.time }}</td>
                <td class="uppercase">{{ log.department }}</td>
                <td class="uppercase">{{ log.name }}</td>
                <td class="uppercase">{{ log.concern }}</td>
                <td>
                  <div class="btn-group btn-group-xs">
                    <a href="#/customer-log/edit/{{ log.id }}" class="btn btn-primary modal-form no-border-radius"><i class="fa fa-pencil"></i></a>
                    <a href="javascript:void(0)" ng-click="remove(log)" class="btn btn-danger no-border-radius"><i class="fa fa-trash"></i></a>
                  </div>
                </td>
              </tr>
              <tr ng-if="customerLogs == ''">
                <td colspan="6">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    <!--     <div class="clearfix"></div>
        <hr> -->
      <ul class="pagination pull-right pagination-sm">
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to first page" ng-click="load({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to previous page" ng-click="load({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to next page" ng-click="load({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to last page" ng-click="load({ page: paginator.pageCount, search: searchTxt })"><sub>&raquo;&raquo;</sub></a>
        </li>
      </ul>
  
      <div class="clearfix"></div>
          
      <div class="pull-right" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>

    </div>
  </div>
</div>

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
                        <!-- <option value="loan-types">LOAN TYPES</option> -->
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
              
              <div ng-show="search.filterBy == 'loan-types'">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>LOAN TYPES</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                        <select class="uppercase form-control" data-validation-engine="validate[required]" ng-model="search.loanType" ng-options="opt.id as opt.value for opt in loanTypes">
                            <option value=""></option>
                        </select>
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
</div><!-- modal -->
<!-- 01-IN01 - END -->