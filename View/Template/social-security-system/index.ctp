<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SSS SALARY BRACKET</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
        
          <a href="#/social-security-system/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD</a>
       
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> 
        
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr>
              <th class="text-center w30px" rowspan="3"></th>
              <th class="text-center" rowspan="3">RANGE OF COMPENSATION</th>
              <th class="text-center" colspan="3">MONTHLY SALARY CREDIT</th>
              <th class="text-center uppercase" colspan="12">AMOUNT OF CONTRIBUTION</th>
              <th class="w90px" rowspan="3"></th>
            </tr>
            <tr>
              <th class="text-center">REGULAR SOCIAL SECURITY</th>   
              <th class="text-center" rowspan="2">MANDATORY PROVIDENT</th>
              <th class="text-center" rowspan="2">TOTAL</th>
              <th class="text-center" colspan="3">REGULAR SOCIAL SECURITY</th>   
              <th class="text-center" colspan="3">EMPLOYEES COMPENSATION</th>   
              <th class="text-center" colspan="3">MANDATORY PROVIDENT</th>   
              <th class="text-center" colspan="3">TOTAL</th>                                          
            </tr>
            <tr>
              <th class="text-center">EMPLOYEES COMPENSATION</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
            </tr>                         
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td>{{ $index + 1 }}</td>
              <td class="text-center">{{ (data.salaryRange1  | number: 2) + ' - '  + (data.salaryRange2 | number: 2) }}</td>
              <td class="text-right">{{ data.employee_compensation | number: 2 }}</td>
              <td class="text-right">{{ data.provident_fund | number: 2 }}</td>
              <td class="text-right">{{ data.total_comp | number: 2 }}</td>
              <td class="text-right">{{ data.er_regular | number: 2 }}</td>
              <td class="text-right">{{ data.ee_regular | number: 2 }}</td>
              <td class="text-right">{{ data.total_regular | number: 2 }}</td>
              <td class="text-right">{{ data.er_employee | number: 2 }}</td>
              <td class="text-right">{{ data.ee_employee | number: 2 }}</td>
              <td class="text-right">{{ data.total_employee | number: 2 }}</td>
              <td class="text-right">{{ data.er_mandatory | number: 2 }}</td>  
              <td class="text-right">{{ data.ee_mandatory | number: 2 }}</td>              
              <td class="text-right">{{ data.total_mandatory | number: 2 }}</td>
              <td class="text-right">{{ data.total_ee | number: 2 }}</td>              
              <td class="text-right">{{ data.total_er | number: 2 }}</td>              
              <td class="text-right">{{ data.total | number: 2 }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <a href="#/social-security-system/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                </div>
              </td>
            </tr>
            <tr ng-show="datas == ''">
              <td colspan="18">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1 })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1 })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1 })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>

