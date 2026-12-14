<?php if (hasAccess('evaluation/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EVALUATIONS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#evaluation" role="tab" data-toggle="tab"> EVALUATION </a></li>
          <li><a data-target ="#evaluation-jo" role="tab" data-toggle="tab"> EVALUATION - JOB ORDER </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="evaluation">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('evaluation/add', $currentUser)): ?>
              <a href="#/admin-evaluations/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('evaluation/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> EMPLOYEE NO. </th>
                    <th class="text-center"> EMPLOYEE NAME </th>
                    <th class="text-center"> RATER </th>
                    <th class="text-center"> POSITION </th>
                    <th class="text-center"> DATE ADDED </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in evaluationData">
                    <td>{{ (paginatorEvaluation.page - 1 ) * paginatorEvaluation.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.code }}</td>
                    <td class="text-center">{{ data.employeeNumber }}</td>
                    <td class="text-left">{{ data.employee_name }}</td>
                    <td class="text-left">{{ data.rater }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-center" style="width: 15%">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('evaluation/view', $currentUser)): ?>
                        <a href="#/admin-evaluations/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('evaluation/edit', $currentUser)): ?>
                        <a href="#/admin-evaluations/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('evaluation/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="evaluationData == ''">
                    <td colspan="8" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="evaluationFunction({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorEvaluation.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="evaluationFunction({ page: paginatorEvaluation.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesEvaluation" class="pagination-page {{ paginatorEvaluation.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="evaluationFunction({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorEvaluation.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="evaluationFunction({ page: paginatorEvaluation.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="evaluationFunction({ page: paginatorEvaluation.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorEvaluation.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorEvaluation.pageCount > 0 ? paginatorEvaluation.page : 0 }} out of {{ paginatorEvaluation.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="evaluation-jo">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('evaluation/add', $currentUser)): ?>
              <a href="#/evaluations-jo/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('evaluation/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printJo()"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> EMPLOYEE NO. </th>
                    <th class="text-center"> EMPLOYEE NAME </th>
                    <th class="text-center"> RATER </th>
                    <th class="text-center"> JOB TITLE </th>
                    <th class="text-center"> DATE STARTED </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in joData">
                    <td>{{ (paginatorJo.page - 1 ) * paginatorJo.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.code }}</td>
                    <td class="text-center">{{ data.employeeNumber }}</td>
                    <td class="text-left">{{ data.employee_name }}</td>
                    <td class="text-left">{{ data.rater }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-center" style="width: 15%">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('evaluation/view', $currentUser)): ?>
                        <a href="#/evaluations-jo/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('evaluation/edit', $currentUser)): ?>
                        <a href="#/evaluations-jo/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('evaluation/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="removeJo(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="joData == ''">
                    <td colspan="8" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="joFunction({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorJo.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="joFunction({ page: paginatorJo.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesJo" class="pagination-page {{ paginatorJo.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="joFunction({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorJo.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="joFunction({ page: paginatorJo.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="joFunction({ page: paginatorJo.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginatorJo.pageCount > 0">
                <sup class="text-primary">Page {{ paginatorJo.pageCount > 0 ? paginatorJo.page : 0 }} out of {{ paginatorJo.pageCount }}</sup>
              </div>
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
<style>
  #action {
    min-width:100px;
    max-width:100px
  }
</style>