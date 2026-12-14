<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> COMPARATIVE REPORT </div>
    <div class="panel-body">

<br>
<hr>  
<div class="row">
  <div class="col-md-12">
    <div class="col-md-3">
      <button title="EXPORT" class="btn btn-warning btn-block btn-min btn-sm" ng-click="export()"><i class="fa fa-print"></i> EXPORT</button>
    </div>
    <div class="col-md-3">
      <button title="PRINT" class="btn btn-danger btn-block btn-min btn-sm" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
    </div>
    <div class="col-md-3 pull-right">
        <input type="text" class="form-control yearfilter" ng-model="data.year" ng-change = "filter(data.year)">
        <sup style="font-size:10px;color:gray">Filter Year</sup>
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
      <table class="table table-bordered table-striped table-hover"> 
          <thead>
            <tr>
              <th colspan="11" class="text-center"><b style="color: red">{{ prev_year }}</b></th>
            </tr>
            <tr style="background-color: #f4f48d">
              <th class="text-center" rowspan="2" style="background-color: yellowgreen !important">MONTH</th>
              <th class="text-center">{{ total_last.first > 0 ?(total_last.first | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.second > 0 ?(total_last.second | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.third > 0 ?(total_last.third | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.forth > 0 ?(total_last.forth | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.fifth > 0 ?(total_last.fifth | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.sixth > 0 ?(total_last.sixth | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.seventh > 0 ?(total_last.seventh | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.eight > 0 ?(total_last.eight | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.nine > 0 ?(total_last.nine | number : 2) : '0.00' }}</th>
              <th class="text-center">{{ total_last.ten > 0 ?(total_last.ten | number : 2) : '0.00' }}</th>
            </tr>
            <tr>
              <th class="text-center">BUSINESS TAX</th>
              <th class="text-center">MAYOR'S<br>PERMIT</th>
              <th class="text-center">OCCUPATION<br>FEE</th>
              <th class="text-center">WEIGHT & <br> MEASURE</th>
              <th class="text-center">HEALTH FEE</th>
              <th class="text-center">ZONING/LOCATION</th>
              <th class="text-center">GARBAGE FEE</th>
              <th class="text-center">FINES & <br> PENALTIES</th>
              <th class="text-center">OTHER FEES</th>
              <th class="text-center">TOTAL</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-left" style="background-color: yellowgreen">{{ data.month }}</td>
              <td class="text-center">{{ data.totalTax > 0 ?(data.totalTax | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalMfee > 0 ?(data.totalMfee | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalOccupation > 0 ?(data.totalOccupation | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalWeight > 0 ?(data.totalWeight | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalParking > 0 ?(data.totalParking | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalZoning > 0 ?(data.totalZoning | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalGarbage > 0 ?(data.totalGarbage | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalPen > 0 ?(data.totalPen | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.totalOther > 0 ?(data.totalOther | number : 2) : '0.00' }}</td>
              <td class="text-center">{{ data.total > 0 ?(data.total | number : 2) : '0.00' }}</td>
            </tr>

          </tbody>
          <tfoot>
            <tr style="background-color: #f4f48d">
              <th class="text-left">Total</th>
              <th class="text-center">{{ total.firstTotal | number : 2 }}</th>
              <th class="text-center">{{ total.secondTotal | number : 2 }}</th>
              <th class="text-center">{{ total.thirdTotal | number : 2 }}</th>
              <th class="text-center">{{ total.forthTotal | number : 2 }}</th>
              <th class="text-center">{{ total.fifthTotal | number : 2 }}</th>
              <th class="text-center">{{ total.sixthTotal | number : 2 }}</th>
              <th class="text-center">{{ total.seventhTotal | number : 2 }}</th>
              <th class="text-center">{{ total.eightTotal | number : 2 }}</th>
              <th class="text-center">{{ total.nineTotal | number : 2 }}</th>
              <th class="text-center">{{ total.tenTotal | number : 2 }}</th>
            </tr>
          </tfoot>
      </table>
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
