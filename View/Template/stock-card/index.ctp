<?php if (hasAccess('stock card/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> STOCK CARD LIST </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li ng-repeat="data in category" class="{{$index == 0 ? 'active' : ''}}">
            <a data-target ="#{{ currentCategory }}" role="tab" data-toggle="tab" ng-click="SelectCategory($index,data)">{{ data.value }}</a>
          </li>
          <div class="tab-content">
            <div class="tab-pane active" role="tabpanel" id="{{ currentCategory }}">
              <div class="clearfix"></div><hr>

              <div class="col-md-8 btn-group">
                <?php if (hasAccess('property - stock card/print', $currentUser)): ?>
                   <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD</button>
              </div>  

              <div class="col-md-4 pull-right">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-search"></i></span>
                  <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
                </div>
                <sup>Please press Enter to search</sup>
              </div>  

              <div class="clearfix"></div><hr>
              <div class="col-md-12">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class = "bg-info">
                      <th class="w30px text-center">#</th>
                      <th class="text-center">ITEM NO.</th> 
                      <th class="text-center">ITEM NAME</th> 
                      <th class="text-center">DESCRIPTION</th>  
                      <th class="text-center">UNIT</th>     
                      <th class="text-center">RECEIVED</th> 
                      <th class="text-center">ISSUED</th>   
                      <th class="text-center">BALANCE</th>   
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datas">
                      <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
                      <th class="uppercase text-center">
                        <?php if (hasAccess('stock card/view', $currentUser)): ?>
                          <a href="#/stock-card/view/{{data.id}}">{{ data.item_no }}</a>
                        <?php endif ?>
                      </th>
                      <td class="uppercase text-left">{{ data.item_name }}</td>
                      <td class="uppercase text-left">{{ data.description }}</td>
                      <td class="uppercase text-left">{{ data.um }}</td>
                      <td class="uppercase text-center">{{ data.received }}</td>
                      <td class="uppercase text-center">{{ data.issued }}</td>
                      <td class="uppercase text-center">{{ data.balance }}</td>
                    </tr>
                    <tr ng-if="datas == ''">
                      <td colspan="8" class="text-center">No data available</td>
                    </tr> 
                  </tbody>         
                </table>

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
                    <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt  })">&raquo;</a>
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
          </div>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php endif ?> 