<?php if (hasAccess('pay register/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SALARIES & TAX WITHHELD  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-8">
          <div class="btn-group btn-group-sm btn-min">
            <?php if (hasAccess('step increment monitoring/print', $currentUser)): ?>
              <!-- <button ng-click="export()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-file-excel-o"></i> EXPORT </button> -->
            <?php endif ?> 
            <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH </a>
            <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
          </div>
        </div>
        <div class="col-md-4 pull-right">
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
          <sup style="font-size:10px;color:gray">Press Enter to search</sup>
        </div>          
        <div class="clearfix"></div><hr>
        <div>
        <!-- style="overflow-x:scroll"; -->
          <div class="table-responsive">
            <!-- class="col-md-12"  -->
            <table class="table table-bordered text-center">
              <thead class="sticky-header">
                <tr>
                  <th class="text-center" rowspan="2"></th>
                  <th class="text-center" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> NAME OF EMPLOYEES</th>
                  <th class="text-center" rowspan="2">  </th>
                  <th class="text-center" ng-repeat="month in months" colspan="2"> {{ month.month }} </th>
                  <th class="text-center" colspan="2"> TAX WITHHELD </th>
                  <th class="text-center" rowspan="2"> tax w/held <br> Monetized VL </th>
                  <th class="text-center" rowspan="2"> RETRO </th>
                  <th class="text-center" rowspan="2"> CPCS </th>
                  <th class="text-center" rowspan="2"> Honoraria <br> last  pay </th>
                  <th class="text-center" rowspan="2"> SALARIES & <br> TAX W/HELD <br> JAN-NOV </th>
                  <th class="text-center" colspan="2"> DEC </th>
                  <th class="text-center" rowspan="2"> PBB </th>
                  <th class="text-center" rowspan="2"> SALARIES & <br> TAX W/HELD <br> DEC. {{ year.previousYear }} </th>
                  <th class="text-center" rowspan="2"> SALARIES & <br> TAX W/HELD <br> AS OF 12.31.20 </th>
                  <th class="text-center" rowspan="2"> INCOME <br> PREVIOUS <br> EMPLOYER </th>
                  <th class="text-center" rowspan="2"> TOTAL SALARIES  <br> & TAX W/HELD <br> FOR THE YR {{ year.currentYear }} </th>
                  <th class="text-center" colspan="11"> TAXABLE BENEFITS </th>
                  <th class="text-center" colspan="8"> NON - TAXABLE BENEFITS </th>
                  <th class="text-center" rowspan="2"> TOTAL TAXABLE <br> SAL. & BEN. </th>
                  <th class="text-center" rowspan="2"> PERSONAL <br> EXEMPTION </th>
                  <th class="text-center" rowspan="2"> NET <br> TAXABLE </th>
                  <th class="text-center" rowspan="2"> TAX DUE <br> for {{ year.currentYear }} </th>
                  <th class="text-center" rowspan="2"> TAX STILL <br> DUE/(REFUND) </th>
                  <th class="text-center" rowspan="2"> 12 cut offs <br>TAX </th>
                  <th class="text-center" rowspan="2"> Withholding Tax Basis </th>
                  <th class="text-center" rowspan="2"> Taxable Rate Base </th>
                  <th class="text-center" rowspan="2"></th>
                </tr>
                <tr>
                  <th class="text-center" ng-repeat="period in periods"> {{ period.period }} </th>
                  <th class="text-center"> Loyalty Award </th>
                  <th class="text-center"> 13th & 14th </th>
                  <th class="text-center"> 01-15 </th>
                  <th class="text-center"> 16-31 </th>
                  <th class="text-center" style="color: red"> LOYALTY/ <br> TOKENS </th>
                  <th class="text-center" style="color: red"> PBB </th>
                  <th class="text-center" style="color: red"> 13TH MO. </th>
                  <th class="text-center" style="color: red"> 14TH MO. </th>
                  <th class="text-center" style="color: red"> HAZARD <br> PAY </th>
                  <th class="text-center" style="color: red"> PEI </th>
                  <th class="text-center" style="color: red"> SRI </th>
                  <th class="text-center" style="color: red"> Honoraria </th>
                  <th class="text-center" style="color: red"> CASH <br> GIFT </th>
                  <th class="text-center" style="color: red"> MONETIZED <br> VL/SL </th>
                  <th class="text-center" style="color: red"> TOTAL TXBLE <br> BENEFITS </th>
                  <th class="text-center" style="color: dodgerblue"> NON-TAXABLE <br> CEILING </th>
                  <th class="text-center" style="color: dodgerblue"> NET TAXABLE <br> BENEFITS </th>
                  <th class="text-center" style="color: dodgerblue"> MON. VL <br> 10VL & < </th>
                  <th class="text-center" style="color: dodgerblue"> UNIF. <br> ALLOW. </th>
                  <th class="text-center" style="color: dodgerblue"> LOY. AWARD </th>
                  <th class="text-center" style="color: dodgerblue"> ANNIVERSSARY </th>
                  <th class="text-center" style="color: mediumseagreen"> PERA </th>
                  <th class="text-center" style="color: dodgerblue"> TOTAL NON- <br> TAXBLE BENEFITS </th>
                </tr>
              </thead>
              <tbody ng-repeat="data in datas">
                <td class="names">
                  <div class="btn-group btn-group-xs">
                    <span>
                      <button type="submit" ng-hide="data.editmode" ng-click="data.editmode = true" class="btn btn-primary  btn-xs no-border-radius" title="EDIT VALUE"><i class="fa fa-pencil"></i></button>
                    </span>
                    <span> 
                      <button type="submit" ng-show="data.editmode" ng-click="data.editmode = false;updateValue(data,$index)" title="SAVE VALUE" class="btn btn-success no-border-radius btn-xs"><i class="fa fa-save"></i></button>
                    </span>
                  </div>
                </td>
                <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                <td class="text-left" colspan="63"><span class="names">{{ data.name }}</span></td>
                <td>
                  <div class="btn-group btn-group-xs">
                    <span>
                      <button type="submit" ng-hide="data.editmode" ng-click="data.editmode = true" class="btn btn-primary  btn-xs no-border-radius" title="EDIT VALUE"><i class="fa fa-pencil"></i></button>
                    </span>
                    <span> 
                      <button type="submit" ng-show="data.editmode" ng-click="data.editmode = false;updateValue(data,$index)" title="SAVE VALUE" class="btn btn-success no-border-radius btn-xs"><i class="fa fa-save"></i></button>
                    </span>
                  </div>
                </td>
                <tr ng-repeat="sub in data.sub">
                  <td colspan="3"></td>
                  <td class="text-left">{{ sub.SalaryTaxSub.type }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jan_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jan_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jan_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jan_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.feb_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.feb_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.feb_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.feb_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.mar_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.mar_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.mar_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.mar_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.apr_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.apr_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.apr_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.apr_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.may_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.may_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.may_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.may_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jun_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jun_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jun_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jun_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jul_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jul_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.jul_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.jul_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.aug_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.aug_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.aug_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.aug_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.sep_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.sep_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.sep_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.sep_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.oct_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.oct_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.oct_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.oct_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.nov_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.nov_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.nov_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.nov_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.loyalty_award | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.loyalty_award">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.month_13th_14th | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.month_13th_14th">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.monetized_vl | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.monetized_vl">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.retro | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.retro">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.cpcs | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.cpcs">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.honoraria | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.honoraria">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax_held_jan_nov | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.dec_first | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.dec_first">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.dec_second | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.dec_second">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.pbb | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.pbb">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax_held_dec | number : 2 }}</td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax_held_as_of | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.income_previous_employer | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.income_previous_employer">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax_held_for_year | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.loyalty_token | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.loyalty_token">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.pbb_2 | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.pbb_2">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.month_13th | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.month_13th">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.month_14th | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.month_14th">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.hazard_pay | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.hazard_pay">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.pei | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.pei">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.sri | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.sri">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.honoraria_2 | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.honoraria_2">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.cash_gift | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.cash_gift">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.monetized_vl_sl | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.monetized_vl_sl">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.total_taxable_benefits | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.non_taxable_ceiling | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.non_taxable_ceiling">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.net_taxable_benefits | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.monetized_vl_sl_2 | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.monetized_vl_sl_2">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.uniform_allowance | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.uniform_allowance">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.loyalty_award_2 | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.loyalty_award_2">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.anniverssary | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.anniverssary">
                  </td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.pera | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.pera">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.total_non_taxable_benefits | number : 2 }}</td>
                  <td class="text-right">{{ sub.SalaryTaxSub.total_taxable_salary_benefits | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.personal_exemption | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.personal_exemption">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.net_taxable | number : 2 }}</td>
                  <td class="text-right" ng-hide = "data.editmode">{{ sub.SalaryTaxSub.tax_due | number : 2 }}</td>
                  <td class="text-right" ng-show="data.editmode">
                    <input type="text" class="text-right" decimal = "true" ng-model="sub.SalaryTaxSub.tax_due">
                  </td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax_still_due | number : 2 }}</td>
                  <td class="text-right">{{ sub.SalaryTaxSub.tax | number : 2 }}</td>

                  <!-- withholding tax basis -->
                  <td class="text-right">{{ sub.SalaryTaxSub.withholding_tax_basis | number : 2 }}</td>

                  <!-- taxable rate base -->
                  <td class="text-right">{{ sub.SalaryTaxSub.taxable_rate_base | number : 2 }}</td>

                  <td></td>

                </tr>
                <tr ng-show="datas == ''">
                  <td colspan="65" class="text-center">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>  
      </div>
      <div class="col-md-12">
        <ul class="pagination pull-right">
          <li class="pagination-page">
            <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
          </li>
          <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
            <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
          </li>
          <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
            <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch })">{{ page.number }}</a>
          </li>
          <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
            <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
          </li>
          <li class="pagination-page">
            <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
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
<?php endif ?> 
<style type="text/css">

table {
  border-collapse: separate;
  border-spacing: 0;
}

.table-responsive{
  overflow-x: auto;
  max-height: 700px;
}

table tbody td .names {
  position: sticky;
  left: 0;
  z-index: 2;
}

  .sticky-header {
    position: sticky;
    top: 0;
    background-color:white;
    z-index: 3;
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
      <!--   <div class="col-md-12">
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
        
thead th {
            background-color: white; /* Ensure the header has a background */
            position: sticky; /* Use sticky positioning */
            position: -webkit-sticky; /* Use sticky positioning */
            top: 0; /* Stick to the top of the container */
            z-index: 10;  Higher z-index for sticky state */
        }


-->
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
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices">
              <option value=""></option>
            </select>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>EMPLOYEE STATUS</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.employee_type_id" ng-options="opt.id as opt.value for opt in status">
              <option value=""></option>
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
