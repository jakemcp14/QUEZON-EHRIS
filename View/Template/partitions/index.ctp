<?php if (hasAccess('list of filled/unfilled positions/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> LIST OF OFFICE/DIVISION/SECTION/SERVICE/UNIT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#office" role="tab" data-toggle="tab"> OFFICE </a></li>
          <li><a data-target ="#division" role="tab" data-toggle="tab"> DIVISION </a></li>
          <li><a data-target ="#section" role="tab" data-toggle="tab"> SECTION </a></li>
          <li><a data-target ="#service" role="tab" data-toggle="tab"> SERVICE </a></li>
          <li><a data-target ="#unit" role="tab" data-toggle="tab"> UNIT </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="office">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('office/add', $currentUser)): ?>
                <a href="#/plantilla-office/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('office/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printOffice()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="text-center w10px" style="width: 10px"> # </th>
                    <th class="text-center"> OFFICE </th>
                    <th class="text-center"> ENDORSED BY </th>
                    <th class="text-center"> APPROVER </th>
                    <!-- <th class="text-center"> CONFIRMEE </th> -->
                    <th class="text-center" style="width: 10%;">DATE</th>
                    <th class="text-center" style="width: 100px;"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in plantillaoffice">
                    <td class="text-center">{{ (paginatorOffice.page - 1 ) * paginatorOffice.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.certify }}</td>
                    <td class="text-left uppercase">{{ data.approver }}</td>
                    <!-- <td class="text-left uppercase">{{ data.confirmee }}</td> -->
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('office/view', $currentUser)): ?>
                        <a href="#/plantilla-office/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('office/edit', $currentUser)): ?>
                        <a href="#/plantilla-office/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('office/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeOffice(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td> 
                  </tr>
                  <tr ng-show="plantillaoffice == ''">
                    <td colspan="7">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadOffice({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorOffice.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadOffice({ page: paginatorOffice.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesOffice" class="pagination-page {{ paginatorOffice.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadOffice({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorOffice.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadOffice({ page: paginatorOffice.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadOffice({ page: paginatorOffice.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate})"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorOffice.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorOffice.pageCount > 0 ? paginatorOffice.page : 0 }} out of {{ paginatorOffice.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="division">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('division/add', $currentUser)): ?>
              <a href="#/plantilla-division/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?> 
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('division/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printDivision()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>DIVISION</th>
                    <th style="width: 5%;">DATE</th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in plantilladivision">
                    <td class="text-center">{{ (paginatorDivision.page - 1 ) * paginatorDivision.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('division/view', $currentUser)): ?>
                        <a href="#/plantilla-division/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('division/edit', $currentUser)): ?>
                        <a href="#/plantilla-division/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('division/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeDivision(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?> 
                      </div>
                    </td> 
                   </tr>
                    <tr ng-show="plantilladivision == null || plantilladivision == ''">
                      <td colspan="3">No available data</td>
                    </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadDivision({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorDivision.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadDivision({ page: paginatorDivision.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesDivision" class="pagination-page {{ paginatorDivision.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadDivision({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorDivision.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadDivision({ page: paginatorDivision.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadDivision({ page: paginatorDivision.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorDivision.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorDivision.pageCount > 0 ? paginatorDivision.page : 0 }} out of {{ paginatorDivision.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="section">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('section/add', $currentUser)): ?>
              <a href="#/plantilla-section/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('section/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printSection()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>SECTION</th>
                    <th style="width: 5%;">DATE</th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in plantillasection">
                    <td class="text-center">{{ (paginatorSection.page - 1 ) * paginatorSection.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('section/view', $currentUser)): ?>
                        <a href="#/plantilla-section/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('section/edit', $currentUser)): ?> 
                        <a href="#/plantilla-section/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('section/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeSection(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td> 
                  </tr>
                  <tr ng-show="plantillasection == null || plantillasection == ''">
                    <td colspan="3">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadSection({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorSection.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadSection({ page: paginatorSection.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesSection" class="pagination-page {{ paginatorSection.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadSection({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorSection.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadSection({ page: paginatorSection.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadSection({ page: paginatorSection.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorSection.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorSection.pageCount > 0 ? paginatorSection.page : 0 }} out of {{ paginatorSection.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="service">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('service/add', $currentUser)): ?>
              <a href="#/plantilla-service/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('service/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printService()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>OFFICE</th>
                    <th style="width: 10%;">DATE</th>
                    <th style="width: 100px;"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in plantillaservice">
                    <td class="text-center">{{ (paginatorService.page - 1 ) * paginatorService.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('service/view', $currentUser)): ?>
                        <a href="#/plantilla-service/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('service/edit', $currentUser)): ?>
                        <a href="#/plantilla-service/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('service/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeService(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td> 
                  </tr>
                  <tr ng-show="plantillaservice == ''">
                    <td colspan="3">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadService({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorService.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadService({ page: paginatorService.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesService" class="pagination-page {{ paginatorService.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadService({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorService.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadService({ page: paginatorService.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadService({ page: paginatorService.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate})"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorService.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorService.pageCount > 0 ? paginatorService.page : 0 }} out of {{ paginatorService.pageCount }}</sup>
            </div>
          </div>
          <div class="tab-pane" id="unit">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('unit/add', $currentUser)): ?>
              <a href="#/plantilla-unit/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('unit/print', $currentUser)): ?>
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printUnit()"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>OFFICE</th>
                    <th style="width: 10%;">DATE</th>
                    <th style="width: 100px;"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in plantillaunit">
                    <td class="text-center">{{ (paginatorUnit.page - 1 ) * paginatorUnit.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('unit/view', $currentUser)): ?>
                        <a href="#/plantilla-unit/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('unit/edit', $currentUser)): ?>
                        <a href="#/plantilla-unit/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('unit/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeUnit(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td> 
                  </tr>
                  <tr ng-show="plantillaunit == ''">
                    <td colspan="3">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadUnit({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorUnit.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadUnit({ page: paginatorUnit.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesUnit" class="pagination-page {{ paginatorUnit.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadUnit({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorUnit.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadUnit({ page: paginatorUnit.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadUnit({ page: paginatorUnit.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate})"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorUnit.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorUnit.pageCount > 0 ? paginatorUnit.page : 0 }} out of {{ paginatorUnit.pageCount }}</sup>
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
        <div class="col-md-12">
          <div class="form-group">
            <label>OFFICE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
              </select>
              </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>POSITION</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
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