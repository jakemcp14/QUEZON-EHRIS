<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MONTHLY COLLECTION REPORT </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-3">
          <button title="PRINT" class="btn btn-danger btn-block btn-min btn-sm" ng-click="printReceipt()"><i class="fa fa-print"></i> PRINT RECEIPT</button>
        </div>
        <div class="col-md-3">
          <button title="PRINT" class="btn btn-success btn-block btn-min btn-sm" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
        </div>
        <div class="col-md-4 pull-right">
          <div class="form-group">
            <input type="text" class="form-control input-sm monthpicker" placeholder="Seach Month" ng-model="searchDate" ng-keyup="getData(searchDate)" ng-change="getData(searchDate)"> </div>
        </div>
        <div class="clearfix"></div><hr> 
        <table width="100%">
          <tr>
            <th style="width: 40%" class="text-right">
              <img src="<?php echo 'webroot/assets/img/porac.png'?>"style="width:70px; height:65px;">
            </th>
            <th class="text-center" style="width: 20%">
              <b>Republic of the Philippines</b><br><b>Province of Pampanga</b><br><b>Municipality of Porac</b>
            </th>
            <th style="width: 40%"></th>
          </tr>
        </table>

        <div class="clearfix"></div><hr>

        <div class="col-md-12">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;border-color: black">
           <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
            <thead >
              <tr style="background-color: #D3D3D3;">
                <th style="width: 30px">#</th>
                <th class="text-center" style="width: 200px">RECEIPT NO</th>
                <th class="text-center" style="width: 500px">NAME</th>
                <th class="text-center">PARTICULARS</th>
                <th class="text-center">DATE</th>
                <th class="text-center">AMOUNT</th>
              </tr>
              
            </thead>
            <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-left uppercase">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="text-center uppercase">{{ data.code }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-left uppercase">Building Permit</td>
              <td class="text-center uppercase">{{ data.date }}</td>
              <td class="text-right uppercase">{{ data.amount | number : 2 }}</td>

            </tr>
          </tbody>
          <tfoot>
            <tr ng-if = "datas == ''">
              <td class="text-center" colspan="6">No data available . . .</td>
            </tr>
            <tr ng-if = "datas != ''">
              <th class="text-left" colspan="5">TOTAL</th>
              <th class="text-right">{{ total | number : 2}}</th>
            </tr>
          </tfoot>
          </table>
        </div>
        </div>
      </div>
      <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, dateFrom : dateFrom, dateTo : dateTo, startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, dateFrom : dateFrom, dateTo : dateTo, startDate : startDate,endDate : endDate })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, dateFrom : dateFrom, dateTo : dateTo, startDate : startDate,endDate : endDate })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, dateFrom : dateFrom, dateTo : dateTo, startDate : startDate,endDate : endDate })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, dateFrom : dateFrom, dateTo : dateTo, startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
        </li>
      </ul>
  
      <div class="clearfix"></div>
          
      <div class="pull-right" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>
    </div>

   </div>
</div>

<style>
  .shares-table {
    font-size: 14px;
  }
    .content-loader tr td {
    white-space: nowrap;
  }
  .content-loader tr th {
    white-space: nowrap;
  }
</style>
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
                      
                      </select>
                    </div>
                  </div>
              </div>

              <div ng-show="search.filterBy == 'date'">
                <div class="col-md-6">
                  <div class="input-group">
                      <label>FROM</label>
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.dateFrom">
                  </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>TO</label>
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.dateTo">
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
            
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->