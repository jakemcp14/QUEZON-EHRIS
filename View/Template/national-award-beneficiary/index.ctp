<?php if (hasAccess('national award beneficiary/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> AWARDEES </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#national" role="tab" data-toggle="tab"> NATIONAL AWARD </a></li>
          <li><a data-target="#agency" role="tab" data-toggle="tab"> AGENCY LEVEL AWARD </a></li>
          <li><a data-target="#incentive" role="tab" data-toggle="tab"> INCENTIVE </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="national">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('national award beneficiary/add', $currentUser)): ?>
              <a href="#/national-award-beneficiary/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('national award beneficiary/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printNational()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="w10px">#</th>
                    <th class="text-center w100px"> REFERENCE </th>
                    <th class="text-center"> OFFICE/DIVISION </th>
                    <th class="text-center"> TYPE OF AWARD </th>
                    <th class="text-center"> NOMINATED BY </th>
                    <th class="text-center" style="width: 150px"> DATE FILED </th>
                    <th class="text-center" style="width: 150px"> STATUS </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in nationals">
                    <td class="text-center">{{ (paginatorNational.page - 1) * paginatorNational.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-left">{{ data.office }}</td>
                    <td class="text-left">{{ data.type }}</td>
                    <td class="text-left">{{ data.nominated_by }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>  
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('national award beneficiary/view', $currentUser)): ?>
                        <a href="#/national-award-beneficiary/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('national award beneficiary/edit', $currentUser)): ?> 
                        <a href="#/national-award-beneficiary/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('national award beneficiary/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="removeNational(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="nationals == ''">
                    <td colspan="8" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getNational({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorNational.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getNational({ page: paginatorNational.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesNational" class="pagination-page {{ paginatorNational.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getNational({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorNational.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getNational({ page: paginatorNational.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getNational({ page: paginatorNational.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorNational.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorNational.pageCount > 0 ? paginatorNational.page : 0 }} out of {{ paginatorNational.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="agency">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('agency level award beneficiary/add', $currentUser)): ?>
              <a href="#/agency-level-award-beneficiary/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('agency level award beneficiary/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printAgency()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="w10px">#</th>
                    <th class="text-center w100px"> REFERENCE </th>
                    <th class="text-center"> OFFICE/DIVISION </th>
                    <th class="text-center"> TYPE OF AWARD </th>
                    <th class="text-center"> NOMINATED BY </th>
                    <th class="text-center" style="width: 150px"> DATE FILED </th>
                    <th class="text-center" style="width: 150px"> STATUS </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in agencies">
                    <td class="text-center">{{ (paginatorAgency.page - 1) * paginatorAgency.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-left">{{ data.office }}</td>
                    <td class="text-left">{{ data.type }}</td>
                    <td class="text-left">{{ data.nominated_by }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>  
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('agency level award beneficiary/view', $currentUser)): ?>
                        <a href="#/agency-level-award-beneficiary/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('agency level award beneficiary/edit', $currentUser)): ?> 
                        <a href="#/agency-level-award-beneficiary/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('agency level award beneficiary/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="removeAgency(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="agencies == ''">
                    <td colspan="8" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getAgency({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorAgency.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getAgency({ page: paginatorAgency.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesAgency" class="pagination-page {{ paginatorAgency.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getAgency({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorAgency.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getAgency({ page: paginatorAgency.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getAgency({ page: paginatorAgency.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorAgency.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorAgency.pageCount > 0 ? paginatorAgency.page : 0 }} out of {{ paginatorAgency.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="incentive">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('incentives beneficiary/add', $currentUser)): ?>
              <a href="#/incentive-beneficiary/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('incentives beneficiary/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printIncentive()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="w10px">#</th>
                    <th class="text-center w100px"> REFERENCE </th>
                    <th class="text-center"> OFFICE/DIVISION </th>
                    <th class="text-center"> TYPE OF AWARD </th>
                    <th class="text-center"> NOMINATED BY </th>
                    <th class="text-center" style="width: 150px"> DATE FILED </th>
                    <th class="text-center" style="width: 150px"> STATUS </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in incentives">
                    <td class="text-center">{{ (paginatorIncentive.page - 1) * paginatorIncentive.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-left">{{ data.office }}</td>
                    <td class="text-left">{{ data.type }}</td>
                    <td class="text-left">{{ data.nominated_by }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>  
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('incentives beneficiary/view', $currentUser)): ?>
                        <a href="#/incentive-beneficiary/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('incentives beneficiary/edit', $currentUser)): ?> 
                        <a href="#/incentive-beneficiary/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('incentives beneficiary/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="removeIncentive(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="incentives == ''">
                    <td colspan="8" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getIncentive({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorIncentive.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getIncentive({ page: paginatorIncentive.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesIncentive" class="pagination-page {{ paginatorIncentive.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getIncentive({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorIncentive.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getIncentive({ page: paginatorIncentive.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getIncentive({ page: paginatorIncentive.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorIncentive.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorIncentive.pageCount > 0 ? paginatorIncentive.page : 0 }} out of {{ paginatorIncentive.pageCount }}</sup>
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
<style>
  #action {
    min-width:100px;
    max-width:100px
  }
</style>