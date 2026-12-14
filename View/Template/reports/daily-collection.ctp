<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DAILY COLLECTION </div>
    <div class="panel-body">
<div class="col-md-3">
    <button title="PRINT" class="btn btn-danger btn-block btn-min btn-sm" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
  </div>
<div class="col-md-4 pull-right">
  <div class="form-group">
    <input type="text" class="form-control input-sm datepicker" ng-model="searchDate" ng-keyup="getData(searchDate)" ng-change="getData(searchDate)"> </div>
</div>
<div class="clearfix"></div><hr> 
  <table width="100%">
    <tr>
      <th style="width: 40%" class="text-right">
        <img src="<?php echo 'webroot/assets/img/porac.png'?>"style="width:70px; height:65px;">
      </th>
      <th class="text-center" style="width: 20%">
        <b>Republic of the Philippines</b><br><b>Province of Pampanga</b><br><b>Municipality of Porac</b><br><strong style="color: red">{{ myDate }}</strong>
      </th>
      <th style="width: 40%"></th>
    </tr>
  </table>

  <div class="clearfix"></div><hr>
<div class="row">
  <div class="col-md-12">

    <div class="col-md-12">
     <table class="table table-bordered table-hover  center table-entries vcenter">
          <thead>

            <tr>
              <th>#</th>
              <th class="text-left">A. COLLECTIONS <br>Official Receipt No.<br>(From To)</th>
              <th class="text-center">PAYOR</th>
              <th class="text-center">PARTICULARS</th>
              <th class="text-center">AMOUNT</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="uppercase">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="text-center uppercase">{{ data.or }}</td>
              <td class="text-left uppercase">{{ data.payor }}</td>
              <td>
                <div ng-repeat="subs in data.sub">{{ subs.Account.name }}
              </div>
              <td class="text-right uppercase">
                <div ng-repeat="subs in data.sub">{{ subs.CollectionSub.amount | number : 2 }}
              </td>
            </tr>

          </tbody>
          <tfoot>
            <tr>
              <th class="text-right" colspan="4">Total</th>
              <th class="text-right">{{ total | number : 2 }}</th>
            </tr>
          </tfoot>
      </table>
    </div>
       <ul class="pagination pagination-sm pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to first page"  ng-click="load({ page: 1 , date : searchDate })">&laquo;&laquo;</a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to previous page"  ng-click="load({ page: paginator.page - 1 , date : searchDate })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, date : searchDate })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to next page"  ng-click="load({ page: paginator.page + 1 , date : searchDate })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to last page"  ng-click="load({ page: paginator.pageCount , date : searchDate })">&raquo;&raquo; </a>
        </li>
      </ul>

      <div class="clearfix"></div>
          
      <div class="pull-right" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>
  </div>
</div>  
</div>
</div>

<style>
#float{
  float: left;
}  

</style>
