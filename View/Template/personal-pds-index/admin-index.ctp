<?php if (hasAccess('pds approval/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PDS UPDATE APPROVAL</div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li ng-repeat="tab in statusTabs" ng-class="{active: $first}">
              <a data-target="#{{ tab.key }}" role="tab" data-toggle="tab"> {{ tab.label }} </a>
            </li>
          </ul>

          <div class="tab-content">
            <div class="tab-pane" ng-class="{active: $first}" id="{{ tab.key }}" ng-repeat="tab in statusTabs">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('pds approval/print', $currentUser)): ?>
                  <button ng-click="print(tab)" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
              </div>
              <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="$parent.strSearch" ng-enter="searching($parent.strSearch)">
                <sup style="font-size:10px;color:gray">Press Enter to search</sup>
              </div>
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered center">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-center w30px">#</th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE REQUESTED </th>
                      <th class="text-center"> STATUS </th>
                      <th class="w90px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in lists[tab.key]">
                      <td class="text-center">{{ (paginators[tab.key].page - 1) * paginators[tab.key].limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.emp_num }}</td>
                      <td class="text-left uppercase">{{ data.name }}</td>
                      <td class="text-left uppercase">{{ data.office_name }}</td>
                      <td class="text-left uppercase">{{ data.position_name }}</td>
                      <td class="text-center">{{ data.date }}</td>
                      <td class="w90px text-center">
                        <span ng-if="data.status == 4" class="label label-success"> CONFIRMED </span>
                        <span ng-if="data.status == 3" class="label label-danger"> CANCELLED </span>
                        <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                        <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>
                        <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                      </td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('pds approval/approve', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-if="tab.status == 0" ng-click="approve(data)" class="btn btn-success" title="APPROVE"><i class="fa fa-check"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('pds approval/view', $currentUser)): ?>
                            <a href="#/pds-approvals/view/{{ data.id }}" class="btn btn-primary" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <?php if (hasAccess('pds approval/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-if="tab.status == 0" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                          <?php endif ?>
                        </div>
                      </td>
                    </tr>
                    <tr ng-if="!lists[tab.key].length">
                      <td colspan="8">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page"><a href="javascript:void(0)" ng-click="goTo(tab, 1)"><sub>&laquo;&laquo;</sub></a></li>
                  <li class="prevPage {{ !paginators[tab.key].prevPage ? 'disabled' : '' }}">
                    <a href="javascript:void(0)" ng-click="goTo(tab, paginators[tab.key].page - 1)">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pageLists[tab.key]" class="pagination-page {{ paginators[tab.key].page == page.number ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="text-center" ng-click="goTo(tab, page.number)">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginators[tab.key].nextPage ? 'disabled' : '' }}">
                    <a href="javascript:void(0)" ng-click="goTo(tab, paginators[tab.key].page + 1)">&raquo;</a>
                  </li>
                  <li class="pagination-page"><a href="javascript:void(0)" ng-click="goTo(tab, paginators[tab.key].pageCount)"><sub>&raquo;&raquo;</sub></a></li>
                </ul>
                <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginators[tab.key].pageCount > 0">
                  <sup class="text-primary">Page {{ paginators[tab.key].page }} out of {{ paginators[tab.key].pageCount }}</sup>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    .nav-pills {
      background-color: #f5f5f5;
      padding: 10px;
      border-radius: 4px;
    }

    .nav-pills>li>a {
      border-radius: 4px;
    }
  </style>
<?php endif ?>