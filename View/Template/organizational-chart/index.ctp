<?php if (hasAccess('nacc organizational chart/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ORGANIZATIONAL CHART </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('nacc organizational chart/add', $currentUser)): ?>
            <a href="#/organizational-chart/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
          <?php endif ?>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('nacc organizational chart/print', $currentUser)): ?>
            <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
          <?php endif ?>
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
        </div>
      </div>
      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>          
      <div class="clearfix"></div><hr>
      
      <!-- TABS SECTION -->
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#first-level" role="tab" data-toggle="tab">LGU Milagros Organizational Chart</a></li>
          <li><a data-target="#second-level" role="tab" data-toggle="tab">Offices Organizational Chart</a></li>
        </ul>
        <div class="tab-content">
          <!-- 1ST LEVEL POSITIONS Tab -->
          <div class="tab-pane active" id="first-level">
            <div class="col-md-12" style="width:100%; overflow-y:auto; padding-top: 15px;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" style="width: 15%"> REFERENCE NUMBER </th>
                    <th class="text-center" style="width: 25%"> NAME OF ORGANIZATION </th>
                    <th class="text-center"> DESCRIPTION </th>
                    <th class="text-center" style="width: 15%"> DATE ADDED </th>
                    <th class="text-center" style="width: 10%"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-center">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('nacc organizational chart/view', $currentUser)): ?>
                          <a href="#/organizational-chart/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('nacc organizational chart/edit', $currentUser)): ?> 
                          <a href="#/organizational-chart/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('nacc organizational chart/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datas == ''">
                    <td colspan="6" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- 2ND LEVEL POSITIONS Tab -->
          <div class="tab-pane" id="second-level">
            <div class="col-md-12" style="width:100%; overflow-y:auto; padding-top: 15px;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" style="width: 15%"> REFERENCE NUMBER </th>
                    <th class="text-center" style="width: 25%"> NAME OF ORGANIZATION </th>
                    <th class="text-center"> DESCRIPTION </th>
                    <th class="text-center" style="width: 15%"> DATE ADDED </th>
                    <th class="text-center" style="width: 10%"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.reference }}</td>
                    <td class="text-center">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('nacc organizational chart/view', $currentUser)): ?>
                          <a href="#/organizational-chart/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('nacc organizational chart/edit', $currentUser)): ?> 
                          <a href="#/organizational-chart/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('nacc organizational chart/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datas == ''">
                    <td colspan="6" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">

        <div class="container-fluid">
      
          <!-- Carousel container -->
          <div id="my-pics" class="carousel slide" data-ride="carousel">

            <!-- Indicators -->
            <ol class="carousel-indicators">
              <li data-target="#my-pics" data-slide-to="{{ $index }}" ng-repeat="data in datas" class="{{ $index == 0 ? 'active' : '' }}">
            </ol>

            <!-- Content -->
            <div class="carousel-inner" role="listbox">

              <!-- Slide 1 -->
              <div ng-repeat="data in datas" class="item {{ $index == 0 ? 'active' : '' }} d-flex justify-content-cente">
                <img src="{{ data.imageSrc }}" style="max-height: 1300px">
                <div class="carousel-caption">
                  <h3 style="color: black"> {{ data.name }} </h3>
                  <p style="color: black">{{ data.description }}</p>
                </div>
              </div>

            </div>

            <!-- Previous/Next controls -->
            <a class="left carousel-control" data-target="#my-pics" role="button" data-slide="prev">
              <span class="icon-prev" aria-hidden="true"></span>
              <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" data-target="#my-pics" role="button" data-slide="next">
            <span class="icon-next" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
            </a>

          </div>

        </div>

      </div>
    </div>
    <div class="clearfix"></div><hr>
  </div>
</div>
<style>

.center-block {float:none}

.carousel img {width:100%; height:100%}

.tab-content {
  border: 1px solid #ddd;
  border-top: none;
  padding: 10px;
}

</style>
<?php endif ?>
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