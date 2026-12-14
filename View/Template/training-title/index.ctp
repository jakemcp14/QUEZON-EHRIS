<?php if (hasAccess('l & d titles/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> L & D TRAINING </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#titles" role="tab" data-toggle="tab"> L & D TRAINING </a></li>
          <li><a data-target="#resource" role="tab" data-toggle="tab"> L & D ORGANIZER/SPONSOR </a></li>
          <li><a data-target="#proposal" role="tab" data-toggle="tab"> L & D ACTIVITY PROPOSALS </a></li>
          <li><a data-target="#activity" role="tab" data-toggle="tab"> L & D ACTIVITY PLAN </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="titles">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('l & d titles/add', $currentUser)): ?>
              <a href="#/training-title/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('l & d titles/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printTitle()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="" style="width: 3%;">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> L & D TRAINING </th>
                    <th class="text-center"> L & D TYPE </th>
                    <th class="text-center"> L & D SUB TYPE </th>
                    <th class="text-center" style="width: 10%;"> DATE FILED </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in titles">
                    <td class="text-center">{{ (paginatorTitle.page - 1) * paginatorTitle.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.code }}</td>
                    <td class="text-left">{{ data.training_title }}</td>
                    <td class="text-left">{{ data.training_type }}</td>
                    <td class="text-left">{{ data.training_sub_type }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('l & d titles/view', $currentUser)): ?>
                        <a href="#/training-title/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('l & d titles/edit', $currentUser)): ?>
                        <a href="#/training-title/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('l & d titles/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="titles == ''">
                    <td colspan="7" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getTitle({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorTitle.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getTitle({ page: paginatorTitle.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesTitle" class="pagination-page {{ paginatorTitle.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getTitle({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorTitle.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getTitle({ page: paginatorTitle.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getTitle({ page: paginatorTitle.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorTitle.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorTitle.pageCount > 0 ? paginatorTitle.page : 0 }} out of {{ paginatorTitle.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="resource">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('resource persons/add', $currentUser)): ?>
              <a href="#/resource-people/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('resource persons/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printResource()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="" style="width: 3%;">#</th>
                    <th class="text-center"> REFERENCE </th>
                    <th class="text-center"> ORGANIZER/SPONSOR </th>
                    <th class="text-center"> POSITION </th>
                    <th class="text-center"> COMPANY </th>
                    <th class="text-center" style="width: 10%;"> DATE FILED </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in resource_person">
                    <td class="text-center">{{ (paginatorResource.page - 1) * paginatorResource.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.code }}</td>
                    <td class="text-left">{{ data.resource_person_name }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-left">{{ data.company }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('resource persons/view', $currentUser)): ?>
                        <a href="#/resource-people/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('resource persons/edit', $currentUser)): ?> 
                        <a href="#/resource-people/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('resource persons/delete', $currentUser)): ?> 
                        <a href="javascript:void(0)" ng-click="removeSponsor(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="resource_person== ''">
                    <td colspan="7" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getResource({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorResource.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getResource({ page: paginatorResource.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesResource" class="pagination-page {{ paginatorResource.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getResource({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorResource.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getResource({ page: paginatorResource.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getResource({ page: paginatorResource.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorResource.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorResource.pageCount > 0 ? paginatorResource.page : 0 }} out of {{ paginatorResource.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="proposal">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('l & d recommendations/add', $currentUser)): ?>
              <a href="#/training-recomendation/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('l & d recommendations/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printProposal()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="text-center"> L & D TITLE </th>
                    <th class="text-center"> L & D PERIOD </th>
                    <th class="text-center"> L & D VENUE </th>
                    <th class="text-center"> RESOURCE PERSON </th>
                    <th class="text-center"> L & D TYPE </th>
                    <th class="text-center"> L & D SUB TYPE </th>
                    <th id="action"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in proposals">
                    <td class="text-center">{{ (paginatorProposal.page - 1) * paginatorProposal.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-left">{{ data.training_title }}</td>
                    <td class="text-center">{{ data.period }}</td>
                    <td class="text-left">{{ data.venue }}</td>
                    <td class="text-left">{{ data.resource_person }}</td>
                    <td class="text-left">{{ data.type }}</td>
                    <td class="text-left">{{ data.sub_type }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('l & d recommendations/view', $currentUser)): ?>
                        <a href="#/training-recomendation/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('l & d recommendations/edit', $currentUser)): ?>
                        <a href="#/training-recomendation/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>  
                        <?php if (hasAccess('l & d recommendations/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeProposal(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?> 
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="proposals == ''">
                    <td colspan="9" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorProposal.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginatorProposal.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesProposal" class="pagination-page {{ paginatorProposal.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorProposal.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginatorProposal.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: paginatorProposal.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorProposal.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorProposal.pageCount > 0 ? paginatorProposal.page : 0 }} out of {{ paginatorProposal.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="activity">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('l & d activity plan/add', $currentUser)): ?>
              <a href="#/training-activity/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('l & d activity plan/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printActivity()"><i class="fa fa-print"></i> PRINT </button>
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
                    <th class="text-center" style="width: 200px"> REFERENCE </th>
                    <th class="text-center"> L & D TITLE </th>
                    <th class="text-center" style="width: 200px"> L & D PERIOD </th>
                    <th class="text-center" style="width: 200px"> DATE FILED </th>
                    <th class="text-center w90px" style="width: 100px"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in activity">
                    <td class="text-center">{{ (paginatorActivity.page - 1) * paginatorActivity.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-left">{{ data.training_title }}</td>
                    <td class="text-center">{{ data.period }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('l & d activity plan/view', $currentUser)): ?>
                        <a href="#/training-activity/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('l & d activity plan/edit', $currentUser)): ?>
                        <a href="#/training-activity/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>  
                        <?php if (hasAccess('l & d activity plan/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeActivity(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?> 
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="activity == ''">
                    <td colspan="5" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getActivity({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorActivity.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginatorActivity.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginatorActivity.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getActivity({ page: page.number, search: strSearch })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorActivity.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginatorActivity.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginatorActivity.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorActivity.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorActivity.pageCount > 0 ? paginatorActivity.page : 0 }} out of {{ paginatorActivity.pageCount }}</sup>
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