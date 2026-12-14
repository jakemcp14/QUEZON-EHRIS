<?php if (hasAccess('user logs/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> LOGS</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-keyup="load({ search: searchTxt })">
        </div>
      </div>

      <div class="col-md-8 btn-group btn-group-sm btn-group-min">
        <?php if (hasAccess('user logs/print', $currentUser)): ?>
         <button class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
         <?php endif ?>
         <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
      </div>

      <div class="clearfix"></div>
      <hr>

      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="text-center'"> DATE & TIME </th>
              <th class="text-center"> FULL NAME </th>
              <th class="text-center"> ACTION </th>
              <th class="text-center"> REFERENCE NO </th>
              <th class="text-center"> DESCRIPTION </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in logs">
              <td>{{ ((paginator.page - 1) * 10) + $index + 1 }}</td>
              <td class="uppercase text-center">{{ data.created_tmp }}</td>
              <td class="text-center uppercase">{{ data.user }}</td>
              <td class="text-center uppercase">{{ data.action }}</td>
              <td class="text-center">{{data.code}}</td>
              <td class="text-center uppercase">{{ data.description }}</td>
            </tr>
            <tr ng-if="logs == ''">
              <td colspan="6">No data available...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

      <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, year : year })"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, year : year })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, year : year })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, year : year })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, year : year })"><sub>&raquo;&raquo;</sub> </a>
        </li>
      </ul>
  
      <div class="clearfix"></div>
          
      <div class="pull-right" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>

  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/advance-search/sale-search-modal'); ?>

<div class="modal fade" id="view-entry-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">VIEW ENTRY</h4>

        <!-- <button type="button" class="btn btn-danger"> PRINT</button> -->
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-condensed table-hover table-entries vcenter">
              <thead>
                <tr>
                  <th class="text-center w150px">LEDGER</th>
                  <th class="text-center w90px">CODE</th>
                  <th class="text-center w90px">DATE</th>
                  <th colspan="4" class="text-center">EXPLANATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-center uppercase">{{ data_entry.book }}</th>
                  <th class="text-center uppercase">{{ data_entry.code }}</th>
                  <th class="text-center uppercase">{{ data_entry.date }}</th>
                  <th class="uppercase italic text-center" colspan="4">{{ data_entry.explanation }}</th>
                </tr>
                <tr>
                  <th class="text-center" colspan="5"></th>
                  <th class="text-right w120px">DEBIT</th>
                  <th class="text-right w120px">CREDIT</th>
                </tr>
                <tr ng-repeat="sub in data_entry.subs.data">
                  <td class="text-right uppercase" ng-hide = "sub.debit == 0 && sub.credit == 0" colspan="5">{{ sub.name }}</td>
                  <td class="text-right" ng-hide = "sub.debit == 0 && sub.credit == 0">{{ sub.debit != 0?  (sub.debit | number:2)  : '' }}</td>
                  <td class="text-right" ng-hide = "sub.debit == 0 && sub.credit == 0">{{ sub.credit != 0? (sub.credit | number:2) : '' }}</td>
                </tr>
                <tr>
                  <th class="text-right uppercase" colspan="5">TOTAL</th>
                  <th class="text-right">{{ data_entry.subs.debit  | number:2 }}</th>
                  <th class="text-right">{{ data_entry.subs.credit | number:2 }}</th>
                </tr>
              </tbody>
            </table>
            
        </div>
      </div>
    </div>
  </div>
</div>