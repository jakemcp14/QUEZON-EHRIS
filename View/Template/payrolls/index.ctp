<?php if(hasAccess('human resource - payrolls/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PAYROLL - DEDUCTION <i class="uppercase">( {{periodMonth}} - {{period}} )</i></div>
  <div class="panel-body">
    
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
      
          <a href="#/human-resource/payrolls/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> CREATE PAYROLL</a>
       
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
          <button ng-click="payslip()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PAYSLIP</button>
          <button ng-click="save_payroll()" ng-if="advanceSearch" class="btn btn-success btn-sm btn-min"><i class="fa fa-save"></i> SAVE PAYROLL</button>
        </div>
      </div>            

<!--       <div class="col-md-4 pull-right">
                <div class="form-group">          
            <label class="uppercase">PROJECT</label>
            <select selectize id="select-id" ng-change='get_id(data.projectId)' ng-model="data.projectId" ng-options="opt.id as opt.value for opt in projects" data-validation-engine="validate[required]"></select>
          </div>
      </div>
 -->
      <!-- <div class="col-md-3">
        <div class="form-group">
          <select ng-options="opt.id as opt.value for opt in projects" class="form-control uppercase input-sm text-center" id="selectProject" ng-model="project_id" data-validation-engine="validate[required]" ng-change="selectProject(project_id)" ng-init="project_id=''">
            <option value="">SELECT PROJECT</option>
          </select>
        </div>
      </div> -->

      <!-- <div class="col-md-3">
        <div class="form-group">
          <select class="form-control uppercase input-sm text-center" id="selectEmployee" ng-model="selectEmployee" data-validation-engine="validate[required]">
            <option value="">SELECT EMPLOYEE TYPE</option>
            <option value="staff">STAFF</option>
            <option value="manpower">MANPOWER</option>
          </select>
        </div>
      </div> -->

      <!-- <div class="col-md-3">
        <div class="form-group">
          <select class="form-control uppercase input-sm text-center" id="selectPeriod" ng-model="selectPeriod" data-validation-engine="validate[required]" ng-change="selectPeriods()" ng-init="selectPeriod=''">
            <option value="">SELECT PAYROLL PERIOD</option>
            <option value="first">1st SEMI-MONTHLY</option>
            <option value="second">2nd SEMI-MONTHLY</option>
          </select>
        </div>
      </div> -->

      <!--<div class="col-md-3 col-md-offset-6" ng-hide="selectPeriod==''">-->
      <!--  <button class="btn btn-danger btn-block btn-min btn-sm" ng-click="print(selectPeriod)"><i class="fa fa-print"></i> PRINT</button>-->
      <!--</div>-->
    </div>     
      
      <div class="clearfix"></div>
      <hr>

    <div class="row">

      <div class="col-md-12">
        <!--<div id="table-wrapper">-->
        <!-- overflow-x:scroll; overflow-y:scroll; max-width:100%; max-height:500px; -->
          <div >        
            <table id="tbfx" class="vcenter table table-bordered table-condensed table-hover table-striped center">
              <thead>
                <!-- <tr>
                  <th colspan="18">{{project}}</th>
                </tr> -->
                <tr>
                  <!-- <th class="w30px thpad"></th> -->
                  <th style="width:200px !important" valign="middle">EMPLOYEE NAME</th>
                  <th class="" style="min-width:200px !important">POSITION</th>
                  <th class="">RATE/DAY</th>
                  <th class="">RATE/HOUR</th>
                  <th class="">REGULAR<br> HOURS</th>  
                  <th class="">OVERTIME</th>  
                  <th class="">TOTAL # <br>OF HRS.</th>              
                  <th class="">GROSS AMOUNT</th>
                  <th class="" ng-if="type == 'staff'">LOAN</th>
                  <th class="">MEALS</th>
                  <th class="">VALE</th>
                  <th class="" ng-if="type == 'staff'">CASH ADVANCE</th>
                  <th class="">PPE</th>
                  <th class="">S-TOTAL</th>
                  <th class="" ng-if="type == 'staff'">PHILHEALTH</th>
                  <th class="" ng-if="type == 'staff'">PAG-IBIG</th>
                  <th class="" ng-if="type == 'staff'">SSS</th>
                  <th class="" ng-if="type == 'staff'">W/HOLDING TAX</th>
                  <th class="">NET INCOME</th>
                  <th class=""></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in datas">
                  <!-- <td>{{ $index + 1 }}</td> -->
                  <td class="text-left text-capitalize"style="width:200px !important">{{ $index +1}}.&emsp;{{ data.full_name }}</td>
                  <td class="text-left text-capitalize" style="min-width:200px !important">{{ data.position }}</td>
                  <td>{{ data.rate | number: 2 }}</td>
                  <td>{{ data.rate_per_hour | number: 2 }}</td>
                  <td>{{ data.hours | number: 2 }}</td>
                  <td>{{ data.over_time | number: 2 }}</td>                  
                  <td>{{ data.totalHours | number: 2 }}</td>
                  <td>{{ data.basic | number: 2 }}</td>
                  <td ng-if="type == 'staff'">{{ data.loan | number: 2 }}</td>
                  <td><input type="text" amount class="form-control input-sm" ng-model="data.meal" /></td>
                  <td><input type="text" amount class="form-control input-sm" ng-model="data.vale" /></td>
                  <td ng-if="type == 'staff'"><input type="text" amount class="form-control input-sm" ng-model="data.cashAdvance" /></td>
                  <td><input type="text" amount class="form-control input-sm" ng-model="data.total_ppe" /></td>
                  <td>{{ data.advances | number: 2 }}</td>
                  <td ng-if="type == 'staff'">{{ data.philhealth | number: 2 }}</td>
                  <td ng-if="type == 'staff'">{{ data.pag_ibig | number: 2 }}</td>
                  <td ng-if="type == 'staff'">{{ data.sss | number: 2 }}</td>
                  <td ng-if="type == 'staff'">{{ data.tax }}</td>
                  <td>{{ data.net_income | number: 2 }}</td>
                  <td class="w120px text-center">
                    <div class="btn-group btn-group-xs">
                      <!--<?php //if (hasAccess('accounting-entries/print', $currentUser)): ?>-->
                      <a class="btn btn-primary no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
                      <!--<?php //endif ?>-->
                    </div>                    
                  </td>
                </tr>
                <tr  ng-if="type == 'manpower'">
                  <th class="text-right" colspan="7">GRAND TOTAL</th>
                  <th class=""><i>{{ totalBasic | number:2 }}</i></th>
                  <th class=""><i>{{ totalMeal | number:2 }}</i></th>
                  <th class=""><i>{{ totalVale | number:2 }}</i></th>
                  <th class=""><i>{{ totalCashAdvance | number:2 }}</i></th>
                  <th class=""><i>{{ totalPPE | number:2 }}</i></th>
                  <th class=""><i>{{ totalAdvances | number:2 }}</i></th>
                  <th class=""><i>{{ totalNetIncome | number:2 }}</i></th>
                  <th class="w30px"></th>
                </tr>
              </tbody>
            </table>
        </div>
        <!--</div>-->
      </div>
      
    </div>
  </div>
</div>
<?php endif ?>
<style>

/*TBALE FIXED HEADER*/
#tbfx{
  position: relative;
  width: 900px;
  /*background-color: #aaa;*/
  overflow: hidden;
  border-collapse: collapse;
}


/*thead*/
#tbfx thead {
  position: relative;
  display: block; /*seperates the header from the body allowing it to be positioned*/
  width: 900px;
  overflow: visible;
}

#tbfx thead th {
  background-color: #5cb85c !important;
  /*padding: 10px 0px 10px 0px !important;*/
  min-width: 120px;
  height: 48px;
  /*border: 1px solid #222;*/
}

#tbfx thead th:nth-child(1) {/*first cell in the header*/
  position: relative;
  display: block; /*seperates the first cell in the header from the header*/
  background-color: #5cb85c !important
}


/*tbody*/
#tbfx tbody {
  position: relative;
  display: block; /*seperates the tbody from the header*/
  width: 900px;
  height: 500px;
  overflow: scroll;
 
}
/*.text-capitalize {text-transform: capitalize;}*/
#tbfx tbody td {
  /*background-color: #bbc;*/
  min-width: 120px;
   
  /*border: 1px solid #222;*/
}

#tbfx tbody tr td:nth-child(1) {  /*the first cell in each tr*/
  position: relative;
  display: block; /*seperates the first column from the tbody*/
  height: 40px;
  /*background-color: #99a;*/
  background-color: #5cb85c !important;
}

/**/
 .content-loader tr th {
    white-space: nowrap;
  }
/*  .content-loader tr th {
    white-space: nowrap;
  }*/
.search-table-outter { overflow-x: scroll; overflow-y: scroll; }
/*th, td { min-width: 100%; }*/
</style>

<script type="text/javascript">
  $(document).ready(function() {
  $('tbody').scroll(function(e) { //detect a scroll event on the tbody
    /*
    Setting the thead left value to the negative valule of tbody.scrollLeft will make it track the movement
    of the tbody element. Setting an elements left value to that of the tbody.scrollLeft left makes it maintain       it's relative position at the left of the table.    
    */
    $('thead').css("left", -$("tbody").scrollLeft()); //fix the thead relative to the body scrolling
    $('thead th:nth-child(1)').css("left", $("tbody").scrollLeft()); //fix the first cell of the header
    $('tbody td:nth-child(1)').css("left", $("tbody").scrollLeft()); //fix the first column of tdbody
  });
});
</script>

<div class="modal fade" id="advance-search-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title">SEARCH SETTINGS</h4>
            </div>
            <div class="modal-body">
            
            <div class="col-md-6">
              <div class="form-group">
              <label>EMPLOYEE TYPE</label>
                <select class="form-control uppercase input-sm text-center" id="selectEmployee" ng-model="search.selectEmployee" data-validation-engine="validate[required]">
                  <option value="">SELECT EMPLOYEE TYPE</option>
                  <option value="staff">STAFF</option>
                  <option value="manpower">MANPOWER</option>
                </select>
              </div>
            </div>

            <div class="col-md-6" ng-show="search.selectEmployee == 'manpower'">
              <div class="form-group">
              <label>PROJECT</label>
                <select ng-options="opt.id as opt.value for opt in projects" class="form-control uppercase input-sm text-center" id="selectProject" ng-model="search.project_id" data-validation-engine="validate[required]">
                  <option value="">SELECT PROJECT</option>
                </select>
              </div>
            </div>
 
              <div ng-show="search.selectEmployee == 'staff'">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>MONTH</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" class="form-control monthpicker input-sm uppercase" ng-model="search.month">
                      </div>
                  </div>
                </div>
              </div>

              <div ng-show="search.selectEmployee == 'staff'">
                <div class="col-md-6">
                  <div class="form-group">
                  <label>PAYROLL PERIOD</label>
                    <select class="form-control uppercase input-sm text-center" id="selectPeriod" ng-model="search.selectPeriod" data-validation-engine="validate[required]">
                      <option value="">SELECT PAYROLL PERIOD</option>
                      <option value="first">1st SEMI-MONTHLY</option>
                      <option value="second">2nd SEMI-MONTHLY</option>
                    </select>
                  </div>
                </div>
              </div>

              <div ng-show="search.selectEmployee == 'manpower'">
                <div class="col-md-12">
                <label>DATE RANGE</label>
                  <div class="input-group input-daterange">
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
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
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->


