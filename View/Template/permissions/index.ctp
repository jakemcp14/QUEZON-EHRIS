<?php if (hasAccess('permission management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PERMISSION MANAGEMENT</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
        <?php if (hasAccess('permission management/add', $currentUser)): ?>
        <a href="#/permissions/add" class="btn btn-primary btn-sm btn-block modal-form"><i class="fa fa-plus"></i> NEW PERMISSION</a>
        <?php endif ?> 
      </div>
      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
        </div>
        <sup style="font-color:gray">Press Enter to search</sup> 
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <td class="w30px">#</td>
              <th class="text-center">MODULE</th>
              <th class="text-center">ACTION</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="permission in datas">
              <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="uppercase text-center">{{ permission.module }}</td>
              <td class="uppercase text-center">{{ permission.action }}</td>
              <td class="text-center">
                <div class="btn-group btn-group-xs">  
                  <?php if (hasAccess('permission management/edit', $currentUser)): ?>
                  <a href="#/permissions/edit/{{ permission.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <?php endif ?> 
                  <?php if (hasAccess('permission management/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" class="btn btn-danger no-border-radius" ng-click="remove(permission)"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <tr ng-if="datas == ''">
              <td colspan="6" class="text-center">No data available</td>
            </tr>
          </tbody>           
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>

    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>
<?php endif ?>