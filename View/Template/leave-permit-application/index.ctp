<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PERMIT TO LEAVE STATION APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
            <div class="btn-group btn-group-sm btn-min">
                <a href="#/leave-permit-application/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
          </div>
      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>
      
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <table class="table table-bordered center">
          <thread>
            <tr class="bg-info">
              <th class="w10px" style="width: 10px">#</th>
              <th> PERMISSION REFFERENCE NO. </th>
              <th> EMPLOYEE NAME </th>
              <th> DESIGNATION </th>
              <th> EMPLOYEE NUMBER </th>
              <th> REASON FOR LEAVING </th>
              <th> DATE FILED </th>
              <th class="w90px"></th>
            </tr>
          </thread>
          <tbody>
            <tr ng-repeat="data in permitleavestation">
                <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                 <td class="text-left uppercase">{{ data.refference }}</td>
                 <td class="text-left uppercase">{{ data.name }}</td>
                 <td class="text-center uppercase">{{ data.designation }}</td>
                 <td class="text-center uppercase">{{ data.emp_num }}</td>
                 <td class="text-center uppercase">{{ data.reason_for_leaving  }}</td>
                 <td class="text-center">{{ data.date_filed }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <a href="#/leave-permit-application/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <a href="#/leave-permit-application/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                      </div>
                   </td> 
             </tr>
              <tr ng-show="permitleavestation == null || permitleavestation == ''">
                <td colspan="14">No available data</td>
              </tr>
          </tbody>
        </table>
      </div>
    </div>
      <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate})"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
        <div class="clearfix"></div>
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
