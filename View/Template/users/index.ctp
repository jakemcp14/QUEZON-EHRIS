<?php if (hasAccess('user management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> USER MANAGEMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#user" role="tab" data-toggle="tab"> USER </a></li>
          <li><a data-target ="#employee" role="tab" data-toggle="tab"> EMPLOYEE </a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="user">
            <div class="clearfix"></div><hr>

            <div class="col-md-6">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('user management/add', $currentUser)): ?>
                <a href="#/user/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD NEW </a>
                <?php endif ?> 
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchingUser(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr>
                  <th class='w10px p-3 mb-2 bg-primary text-white'>#&nbsp&nbsp&nbsp</th>
                  <th class=" p-3 mb-2 bg-primary text-white">USERNAME</th>
                  <th class=" p-3 mb-2 bg-primary text-white">NAME</th>
                  <th class=" p-3 mb-2 bg-primary text-white">STATUS</th>
                  <th class=" p-3 mb-2 bg-primary text-white">ROLE</th>
                  <!-- <th>BRANCH</th> -->
                  <th class=" p-3 mb-2 bg-primary text-white" id="action"></th>
                  </tr>
                </thead>
                  <tbody>
                  <tr ng-repeat="data in datas">

                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
                    <td>{{ data.username }}</td>
                    <td class="uppercase">{{ data.name }}</td>
                    <td>{{ data.active? 'ACTIVE':'NOT ACTIVE' }}</td>
                    <td class="uppercase">{{ data.role }}</td>
                    <!-- <td class="uppercase">{{ data.branch }}</td> -->
                    <td>
                      <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('user management/view', $currentUser)): ?>
                      <a href="#/user/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('user management/edit', $currentUser)): ?>
                      <a href="#/user/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                      <?php endif ?> 
                      <?php if (hasAccess('user management/delete', $currentUser)): ?>
                      <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>                           
                      <?php endif ?>
                      </div>
                    </td>

                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
                <ul class="pagination pull-right">
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="user({ page: 1, search: strSearch })"><sub>&laquo;&laquo;</sub></a>
                  </li>
                  <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="user({ page: paginator.page - 1, search: strSearch })">&laquo;</a>
                  </li>
                  <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                    <a href="javascript:void(0)" class="text-center" ng-click="user({ page: page.number, search: strSearch })">{{ page.number }}</a>
                  </li>
                  <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                    <a href="javascript:void(0)" ng-click="user({ page: paginator.page + 1, search: strSearch })">&raquo;</a>
                  </li>
                  <li class="pagination-page">
                    <a href="javascript:void(0)" ng-click="user({ page: paginator.pageCount, search: strSearch })"><sub>&raquo;&raquo;</sub> </a>
                  </li>
                </ul>
              <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginator.pageCount > 0">
                  <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                </div>
            </div>

          </div>

          <div class="tab-pane" id="employee">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchingEmployee(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr>
                  <th class='w10px p-3 mb-2 bg-primary text-white'>#&nbsp&nbsp&nbsp</th>
                  <th class=" p-3 mb-2 bg-primary text-white">USERNAME</th>
                  <th class=" p-3 mb-2 bg-primary text-white">NAME</th>
                  <th class=" p-3 mb-2 bg-primary text-white">STATUS</th>
                  <th class=" p-3 mb-2 bg-primary text-white">ROLE</th>
                  <!-- <th>BRANCH</th> -->
                  <th class=" p-3 mb-2 bg-primary text-white" id="action"></th>
                  </tr>
                </thead>
                  <tbody>
                  <tr ng-repeat="data in data">

                    <td class="text-center">{{ (paginatorEmployee.page - 1) * paginatorEmployee.limit +  $index + 1 }}</td>
                    <td>{{ data.username }}</td>
                    <td class="uppercase">{{ data.name }}</td>
                    <td>{{ data.active? 'ACTIVE':'NOT ACTIVE' }}</td>
                    <td class="uppercase">{{ data.role }}</td>
                    <!-- <td class="uppercase">{{ data.branch }}</td> -->
                    <td>
                      <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('users/view', $currentUser)): ?>
                      <a href="#/user/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('users/edit', $currentUser)): ?>
                      <a href="#/user/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                      <?php endif ?> 
                      <?php if (hasAccess('users/delete', $currentUser)): ?> 
                      <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>                           
                      <?php endif ?>
                      </div>
                    </td>

                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="employee({ page: 1, search: strSearch })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorEmployee.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="employee({ page: paginatorEmployee.page - 1, search: strSearch })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesEmployee" class="pagination-page {{ paginatorEmployee.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="employee({ page: page.number, search: strSearch })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorEmployee.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="employee({ page: paginatorEmployee.page + 1, search: strSearch })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="employee({ page: paginatorEmployee.pageCount, search: strSearch })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
                <div class="pull-right" ng-show="paginatorEmployee.pageCount > 0">
                  <sup class="text-primary">Page {{ paginatorEmployee.pageCount > 0 ? paginatorEmployee.page : 0 }} out of {{ paginatorEmployee.pageCount }}</sup>
                </div>
            </div>

          </div>
          <?php endif ?>
<style>
  #action {
    min-width:100px;
    max-width:100px
  }
</style>