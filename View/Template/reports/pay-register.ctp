<?php if (hasAccess('pay register/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PAY REGISTER  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-8">
          <div class="btn-group btn-group-sm btn-min">
            <?php if (hasAccess('step increment monitoring/print', $currentUser)): ?>
              <button ng-click="export()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-file-excel-o"></i> EXPORT </button>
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
        <div class="col-md-12" style="width:100%;height: 100vh; overflow-y:auto;">
          <table class="table table-bordered center">
            <thead>
              <tr class="bg-info">
                <th class="text-center"> # </th>
                <th class="text-center"> ID NO. </th>
                <th class="text-center"> Name </th>
                <th class="text-center"> BASIC<br>SALARY<br>(Old Salary)</th>
                <th class="text-center"> SALARY<br>Adjustment</th>
                <th class="text-center"> BASIC<br>SALARY</th>
                <th class="text-center"> With-holding<br>Tax </th>
                <th class="text-center"> PhilHealth </th>
                <th class="text-center"> GSIS Life<br>Prem. </th>
                <th class="text-center"> GSIS<br>Consolidated<br>Loan </th>
                <th class="text-center"> GSIS<br>Multipurpose<br>Loan </th>
                <th class="text-center"> GSIS<br>Educational<br>Loan </th>  
                <th class="text-center"> Emergency<br>Loan<br>(Calamity) </th>  
                <th class="text-center"> GSIS Policy<br>Loan </th>
                <th class="text-center"> GSIS UOLI<br>Premium </th>
                <th class="text-center"> GSIS UOLI<br>& OG Loan </th>
                <th class="text-center"> GSIS<br>Housing<br>Loan </th>  
                <th class="text-center"> GSIS<br>Computer<br>Loan </th>   
                <th class="text-center"> EE Share </th>
                <th class="text-center"> HDMF Total<br>Prem. </th>
                <th class="text-center"> HDMF<br>Multi-Purpose<br>Loan </th>  
                <th class="text-center"> HDMF<br>Housing<br>Loan </th>  
                <th class="text-center"> HDMF<br>Calamity<br>Loan </th> 
                <th class="text-center"> TNLEA<br>Monthly<br>Dues </th> 
                <th class="text-center"> TNLEA<br>STL+Penalty </th> 
                <th class="text-center"> TNLEA<br>Others </th>  
                <th class="text-center"> Refund/ <br>Overpayments </th> 
                <th class="text-center"> Undertime/<br>Absences </th> 
                <th class="text-center"> LANDBANK<br>Mobile Loan<br>Saver </th> 
                <th class="text-center"> TNLECO<br>Multi-Purpose<br>Loan </th>  
                <th class="text-center"> TNLECO<br>Emergency<br>Loan </th>
                <th class="text-center"> TNLECO<br>Appliance<br>Loan </th>    
                <th class="text-center"> TNLECO<br>Total Loans </th>  
                <th class="text-center"> TNLECO<br>Cash<br>Assistance </th> 
                <th class="text-center"> TNLECO<br>Savings </th>  
                <th class="text-center"> TNLECO<br>e-Load </th> 
                <th class="text-center"> TNLECO<br>Canteen </th>  
                <th class="text-center"> TNLECO<br>Gift<br>Certificates </th> 
                <th class="text-center"> TNLECO<br>Others </th> 
                <th class="text-center"> TNLECO<br>Total<br>Deductions </th>  
                <th class="text-center"> TNLEA Total<br>Deductions </th>  
                <th class="text-center"> NET PAY </th>  
                <th class="text-center"> COMPUTED<br>NET PAY </th>
                <th class="text-center"> 1-7 </th>  
                <th class="text-center"> 8-15 </th> 
                <th class="text-center"> 16-22 </th>  
                <th class="text-center"> 23-31 </th>  
                <th class="text-center"> REMARKS </th>      
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="data in datas">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ data.employeeNumber }}</td>
                <td class="text-left uppercase">{{ data.name }}</td>
                <td class="text-right">{{ data.salary | number : 2 }}</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ data.salary | number : 2 }}</td>
                <td class="text-right">{{ data.tax | number : 2 }}</td>
                <td class="text-right">{{ data.philhealth | number : 2 }}</td>
                <td class="text-right">{{ data.gsis | number : 2 }}</td>
                <td class="text-right">{{ data.gsis_conso_loan }}</td>
                <td class="text-right">{{ data.gsis_mpl }}</td>
                <td class="text-right">{{ data.gsis_eal }}</td>
                <td class="text-right">{{ data.gsis_el }}</td>
                <td class="text-right">{{ data.gsis_policy }}</td>
                <td class="text-right">{{ data.gsis_uoli }}</td>
                <td class="text-right">{{ data.gsis_uoli_loan }}</td>
                <td class="text-right">{{ data.gsis_housing_loan }}</td>
                <td class="text-right">{{ data.gsis_computer_loan }}</td>
                <td class="text-right">{{ data.ee_share }}</td>
                <td class="text-right">{{ data.pagibig | number : 2 }}</td>
                <td class="text-right">{{ data.hdmf_mpl_loan }}</td>
                <td class="text-right">{{ data.hdmf_calamity_loan }}</td>
                <td class="text-right">{{ data.hdmf_housing_loan }}</td>
                <td class="text-right">{{ data.tnlea_mdues }}</td>
                <td class="text-right">{{ data.tnlea_stl }}</td>
                <td class="text-right">{{ data.tnlea_other }}</td>
                <td class="text-right">{{ data.refund }}</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ data.lbp_salary_loan }}</td>
                <td class="text-right">{{ data.tnleco_mpl }}</td>
                <td class="text-right">{{ data.tnleco_el }}</td>
                <td class="text-right">{{ data.tnleco_al }}</td>
                <td class="text-right">{{ data.tnleco_total_loan }}</td>
                <td class="text-right">{{ data.tnleco_cai }}</td>
                <td class="text-right">{{ data.tnleco_savings }}</td>
                <td class="text-right">{{ data.tnleco_eload }}</td>
                <td class="text-right">{{ data.tnleco_canteen }}</td>
                <td class="text-right">{{ data.tnleco_gc }}</td>
                <td class="text-right">{{ data.tnleco_others }}</td>
                <td class="text-right">{{ data.tnleco_total_deductions }}</td>
                <td class="text-right">{{ data.tnlea_total }}</td>
                <td class="text-right">{{ data.net }}</td>
                <td class="text-right">{{ data.computed_net }}</td>
                <td class="text-right">{{ data.first }}</td>
                <td class="text-right">{{ data.second }}</td>
                <td class="text-right">{{ data.third }}</td>
                <td class="text-right">{{ data.forth }}</td>
                <td class="text-right">{{ $index + 1 }}</td>

              </tr>
              <tr>
                <th class="text-center" colspan="3">GRAND TOTAL</th>
                <th class="text-right">{{ total.salary | number : 2 }}</th>
                <th class="text-right">-</th>
                <th class="text-right">{{ total.salary | number : 2 }}</th>
                <th class="text-right">{{ total.tax | number : 2 }}</th>
                <th class="text-right">{{ total.philhealth | number : 2 }}</th>
                <th class="text-right">{{ total.gsis | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_conso_loan | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_mpl | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_eal | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_el | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_policy | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_uoli | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_uoli_loan | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_housing_loan | number : 2 }}</th>
                <th class="text-right">{{ total.gsis_computer_loan | number : 2 }}</th>
                <th class="text-right">{{ total.ee_share | number : 2 }}</th>
                <th class="text-right">{{ total.pagibig | number : 2 }}</th>
                <th class="text-right">{{ total.hdmf_mpl_loan | number : 2 }}</th>
                <th class="text-right">{{ total.hdmf_calamity_loan | number : 2 }}</th>
                <th class="text-right">{{ total.hdmf_housing_loan | number : 2 }}</th>
                <th class="text-right">{{ total.tnlea_mdues | number : 2 }}</th>
                <th class="text-right">{{ total.tnlea_stl | number : 2 }}</th>
                <th class="text-right">{{ total.tnlea_other | number : 2 }}</th>
                <th class="text-right">{{ total.refund | number : 2 }}</th>
                <th class="text-right">-</th>
                <th class="text-right">{{ total.lbp_salary_loan | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_mpl | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_el | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_al | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_total_loan | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_cai | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_savings | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_eload | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_canteen | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_gc | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_others | number : 2 }}</th>
                <th class="text-right">{{ total.tnleco_total_deductions | number : 2 }}</th>
                <th class="text-right">{{ total.tnlea_total | number : 2 }}</th>
                <th class="text-right">{{ total.net | number : 2 }}</th>
                <th class="text-right">{{ total.computed_net | number : 2 }}</th>
                <th class="text-right">{{ total.first | number : 2 }}</th>
                <th class="text-right">{{ total.second | number : 2 }}</th>
                <th class="text-right">{{ total.third | number : 2 }}</th>
                <th class="text-right">{{ total.forth | number : 2 }}</th>
                <th class="text-right"></th>

              </tr>
              <tr ng-show="datas == ''">
                <td colspan="24" class="text-center">No available data</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<style>
th {
  background-color: #d9edf7;
  position: -webkit-sticky;
  position: sticky;
  top: 0;
  z-index: 2;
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
                <option value="today">TODAY</option>
                <option value="date">DATE</option>
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <option value="custom-range">CUSTOM RANGE</option>>
              </select>
            </div>
          </div>
        </div>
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
              <select class="form-control" ng-model="search.office" ng-options="opt.id as opt.value for opt in offices">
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