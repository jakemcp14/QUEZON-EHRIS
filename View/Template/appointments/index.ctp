<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> APPOINTMENTS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
        <div class="btn-group btn-group-sm btn-min">
          <a href="#/appointments/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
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
              <th class="w10px">#</th>
              <th>APPOINTMENT REFERENCE NO.</th>
              <th>EMPLOYEE</th>
              <th>EMAIL ADDRESS</th>
             <!--  <th>APPOINTMENT DATE</th> -->
              <!-- <th>APPOINTMENT TIME</th> -->
              <th>SCHEDULE</th>
              <th>ADDRESS</th>              
              <th>PURPOSE</th>

              <th class="w90px"></th>
            </tr>
          </thread>
          <tbody>
            <tr ng-repeat="data in appointments">
                <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                <td class="text-left uppercase">{{ data.reference }}</td>
                <td class="text-left uppercase">{{ data.employee }}</td>
                <td class="uppercase">{{ data.email }}</td>
                <!-- <td class="uppercase">{{ data.date }}</td>
                <td class="uppercase">{{ data.time }}</td> -->
                <td class="uppercase">{{ data.schedule }}</td>
                <td class="uppercase">{{ data.address }}</td>
                <td class="text-left uppercase">{{ data.purpose }}</td>
                
                <td>
                  <div class="btn-group btn-group-xs">
                  <a href="#/appointments/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/appointments/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>

                </div>
                </td> 
            </tr>
            <tr ng-show="appointments == null || appointments == ''">
                <td colspan="9">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
        <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch})"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch})">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch})">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch})">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch})"><sub>&raquo;&raquo;</sub> </a>
        </li>
      </ul>
        <div class="clearfix"></div>
      
  </div>
</div>



