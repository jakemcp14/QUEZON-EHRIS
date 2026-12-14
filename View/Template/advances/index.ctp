<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE CASH ADVANCES</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
         
          <a href="#/advances/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i>ADD</a>
       
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" value= "1" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
       
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
       
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
        </div>
      </div>
      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
        </div><sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>
      <div class="clearfix"></div><hr>
        <div class="col-md-12">
        <ul class="nav nav-tabs">
          <li class="active"><a data-target="#advance" role="tab" data-toggle="tab">CASH ADVANCES</a></li>
          <li><a data-target="#vale" role="tab" data-toggle="tab">VALE</a></li>
          <li><a data-target="#meal" role="tab" data-toggle="tab">MEALS</a></li>
          <li><a data-target="#store" role="tab" data-toggle="tab">STORE</a></li>
        </ul>             
        <div class="tab-content">       
          <!--ADVANCE-->
          <div class="tab-pane active" id="advance">  
            <div class="clearfix"></div><hr>       
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-info">
                  <th colspan="2" class="text-left">GRAND TOTALS</th>
                  <th class="text-right">{{ total_cash.amount | number:2 }}</th>
                  <th class="text-right">{{ total_cash.deduct | number:2 }}</th>
                  <th class="text-right">{{ total_cash.balance | number:2 }}</th>
                  <th></th>
                  <th></th>
                </tr>
                <tr>
                  <th class="text-center w30px"></th>
                  <th class="text-center">EMPLOYEES</th>
                  <th class="text-center">TOTAL AMOUNT</th>
                  <th class="text-center">TOTAL DEDUCTED</th>
                  <th class="text-center">BALANCE</th>
                  <th class="text-center">DATE</th>
                  <th class="w100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in advances">
                  <td class="text-center">{{ (advance_paginator.page - 1) * advance_paginator.limit + $index + 1 }}</td>
                  <td class="text-left uppercase">{{ data.employee }}</td>
                  <td class="text-right uppercase">{{ data.amount | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.deduct | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.balance | number:2 }}</td>
                  <td class="text-center uppercase">{{ data.date }}</td>
                  <td class="text-center">
                    <div class="btn-group btn-group-xs">
                    
                      <a href="#/advances/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                   
                      <a href="#/advances/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                   
                      <a href="javascript:void(0)" ng-click="removeAdvance(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                    
                    </div>                  
                  </td>
                </tr>
                <tr ng-if="advances == ''">
                  <td colspan="7">No data available.</td>
                </tr>
                        </tbody>
                    </table>

            <ul class="pagination pull-right" ng-hide="advances == ''">
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to first page" ng-click="get_advance({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;&laquo;</a>
              </li>
              <li class="prevPage {{ !advance_paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)"title="Go to previous page"  ng-click="get_advance({ page: advance_paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in advance_pages" class="pagination-page  {{ advance_paginator.page == page.number ? 'active':''}}">
                <a href="javascript:void(0)" class="text-center" ng-click="get_advance({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !advance_paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" title="Go to next page" ng-click="get_advance({ page: advance_paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to last page" ng-click="get_advance({ page: advance_paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;&raquo;</a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="advance_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ advance_paginator.pageCount > 0 ? advance_paginator.page : 0 }} out of {{ advance_paginator.pageCount }}</sup>
            </div>    
                  </div>

          <!--VALE-->
          <div class="tab-pane" id="vale">   
            <div class="clearfix"></div><hr>       
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-info">
                  <th colspan="2" class="text-left">GRAND TOTALS</th>
                  <th class="text-right">{{ total_vale.amount | number:2 }}</th>
                  <th class="text-right">{{ total_vale.deduct | number:2 }}</th>
                  <th class="text-right">{{ total_vale.balance | number:2 }}</th>
                  <th></th>
                  <th></th>
                </tr>
                      <tr>
                          <th class="text-center w30px"></th>
                  <th class="text-center">EMPLOYEES</th>
                  <th class="text-center">TOTAL AMOUNT</th>
                  <th class="text-center">TOTAL DEDUCTED</th>
                  <th class="text-center">BALANCE</th>
                  <th class="text-center">DATE</th>
                  <th class="w100px"></th>
                          </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="data in vales">
                  <td class="text-center">{{ (vale_paginator.page - 1) * vale_paginator.limit + $index + 1 }}</td>
                  <td class="text-left uppercase">{{ data.employee }}</td>
                  <td class="text-right uppercase">{{ data.amount | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.deduct | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.balance | number:2 }}</td>
                  <td class="text-center uppercase">{{ data.date }}</td>
                  <td class="text-center">
                    <div class="btn-group btn-group-xs">
                      <a href="#/vales/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <a href="#/vales/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                      <a href="javascript:void(0)" ng-click="removeVale(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                    </div>                  
                  </td>
                </tr>
                <tr ng-if="vales==''">
                  <td colspan="7">No data available.</td>
                </tr>
                        </tbody>
                    </table>
            <ul class="pagination pull-right" ng-hide="vales == ''">
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to first page" ng-click="get_vale({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;&laquo;</a>
              </li>
              <li class="prevPage {{ !vale_paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)"title="Go to previous page"  ng-click="get_vale({ page: vale_paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in vale_pages" class="pagination-page  {{ vale_paginator.page == page.number ? 'active':''}}">
                <a href="javascript:void(0)" class="text-center" ng-click="get_vale({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !vale_paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" title="Go to next page" ng-click="get_vale({ page: vale_paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to last page" ng-click="get_vale({ page: vale_paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;&raquo;</a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="vale_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ vale_paginator.pageCount > 0 ? vale_paginator.page : 0 }} out of {{ vale_paginator.pageCount }}</sup>
            </div>    
                  </div>                  

          <!--MEAL-->
          <div class="tab-pane" id="meal">   
            <div class="clearfix"></div><hr>       
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-info">
                  <th colspan="2" class="text-left">GRAND TOTALS</th>
                  <th class="text-right">{{ total_meal.amount | number:2 }}</th>
                  <th class="text-right">{{ total_meal.deduct | number:2 }}</th>
                  <th class="text-right">{{ total_meal.balance | number:2 }}</th>
                  <th></th>
                  <th></th>
                </tr>
                      <tr>
                          <th class="text-center w30px"></th>
                  <th class="text-center">EMPLOYEES</th>
                  <th class="text-center">TOTAL AMOUNT</th>
                  <th class="text-center">TOTAL DEDUCTED</th>
                  <th class="text-center">BALANCE</th>
                  <th class="text-center">DATE</th>
                  <th class="w100px"></th>
                          </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="data in meals">
                  <td class="text-center">{{ (meal_paginator.page - 1) * meal_paginator.limit + $index + 1 }}</td>
                  <td class="text-left uppercase">{{ data.employee }}</td>
                  <td class="text-right uppercase">{{ data.amount | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.deduct | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.balance | number:2 }}</td>
                  <td class="text-center uppercase">{{ data.date }}</td>
                  <td class="text-center">
                    <div class="btn-group btn-group-xs">
                      <a href="#/meals/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <a href="#/meals/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                      <a href="javascript:void(0)" ng-click="removeMeal(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                    </div>                  
                  </td>
                </tr>
                <tr ng-if="meals==''">
                  <td colspan="7">No data available.</td>
                </tr>
                        </tbody>
                    </table>
            <ul class="pagination pull-right" ng-hide="meals == ''">
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to first page" ng-click="get_meal({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;&laquo;</a>
              </li>
              <li class="prevPage {{ !meal_paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)"title="Go to previous page"  ng-click="get_meal({ page: meal_paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in meal_pages" class="pagination-page  {{ meal_paginator.page == page.number ? 'active':''}}">
                <a href="javascript:void(0)" class="text-center" ng-click="get_meal({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !meal_paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" title="Go to next page" ng-click="get_meal({ page: meal_paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to last page" ng-click="get_meal({ page: meal_paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;&raquo;</a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="meal_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ meal_paginator.pageCount > 0 ? meal_paginator.page : 0 }} out of {{ meal_paginator.pageCount }}</sup>
            </div>   
                  </div>    

          <!--STORE -->
          <div class="tab-pane" id="store">    
            <div class="clearfix"></div><hr>        
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-info">
                  <th colspan="2" class="text-left">GRAND TOTALS</th>
                  <th class="text-right">{{ total_store.amount | number:2 }}</th>
                  <th class="text-right">{{ total_store.deduct | number:2 }}</th>
                  <th class="text-right">{{ total_store.balance | number:2 }}</th>
                  <th></th>
                  <th></th>
                </tr>
                <tr>
                  <th class="text-center w30px"></th>
                  <th class="text-center">EMPLOYEES</th>
                  <th class="text-center">TOTAL AMOUNT</th>
                  <th class="text-center">TOTAL DEDUCTED</th>
                  <th class="text-center">BALANCE</th>
                  <th class="text-center">DATE</th>
                  <th class="w90px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in stores">
                  <td class="text-center">{{ (store_paginator.page - 1) * store_paginator.limit + $index + 1 }}</td>
                  <td class="text-left uppercase">{{ data.employee }}</td>
                  <td class="text-right uppercase">{{ data.amount | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.deduct | number:2 }}</td>
                  <td class="text-right uppercase">{{ data.balance | number:2 }}</td>
                  <td class="text-center uppercase">{{ data.date }}</td>
                  <td class="text-center">
                    <div class="btn-group btn-group-xs">
                      <a href="#/stores/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <a href="#/stores/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                      <a href="javascript:void(0)" ng-click="removeStore(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                    </div>                  
                  </td>
                </tr>
                <tr ng-if="stores==''">
                  <td colspan="7">No data available.</td>
                </tr>
              </tbody>
            </table>
            <ul class="pagination pull-right" ng-hide="stores == ''">
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to first page" ng-click="get_store({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;&laquo;</a>
              </li>
              <li class="prevPage {{ !store_paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)"title="Go to previous page"  ng-click="get_store({ page: store_paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in store_pages" class="pagination-page  {{ store_paginator.page == page.number ? 'active':''}}">
                <a href="javascript:void(0)" class="text-center" ng-click="get_store({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !store_paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" title="Go to next page" ng-click="get_store({ page: store_paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" title="Go to last page" ng-click="get_store({ page: store_paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;&raquo;</a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="store_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ store_paginator.pageCount > 0 ? store_paginator.page : 0 }} out of {{ store_paginator.pageCount }}</sup>
            </div>   
          </div>

                </div>
        </div>
    </div> 
  </div>
</div>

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
                <!-- <option value="custom-range">CUSTOM RANGE</option>> -->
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