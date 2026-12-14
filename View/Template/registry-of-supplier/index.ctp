<?php if (hasAccess('registry of supplier/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> REGISTRY OF SUPPLIER </div>
  <div class="panel-body">
  	<div class="row">
      <div class="12">
        <div class="col-md-8 btn-group">
		    	<?php if (hasAccess('registry of supplier/add', $currentUser)): ?>
	          <a href="#/registry-of-supplier/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW SUPPLIER</a>
	        <?php endif ?>
	        <?php if (hasAccess('registry of supplier/print', $currentUser)): ?>
	           <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
	        <?php endif ?>
					<button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
	        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD</button>
				</div>
				<div class="col-md-4 pull-right">
				  <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
	         <sup style="font-size:10px;color:gray">Press Enter to search</sup>
				</div>
				<div class="clearfix"></div>
				<hr>
				<div class="col-md-12">
	        <table class="table table-bordered table-striped table-hover">
	          <thead>
	            <tr class = "bg-info">
	              <th class="w30px text-center"> # </th>
	              <th class="text-center" style="width: 200px"> SUPPLIER ID </th>
	              <th class="text-center"> SUPPLIER NAME </th> 
	              <th class="text-center" style="width: 200px"> DATE ADDED </th> 
                <th class="text-center" style="width: 200px"> STATUS </th>              
	              <th class="w90px"></th>
	            </tr>
	          </thead>
	          <tbody>
	            <tr ng-repeat="data in suppliers">
	              <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
	              <td class="text-center">{{ data.supplier_no }}</td>
	              <td class="text-left uppercase">{{ data.supplier_name }}</td>
	              <td class="text-center">{{ data.created }}</td>
                <td class="uppercase text-center">
                  <span class="label label-success" ng-if="data.status == 'ACTIVE'">ACTIVE</span>
                  <span class="label label-danger" ng-if="data.status == 'BLOCKLISTED'">BLOCKLISTED</span>
                </td>
	              <td class="text-center">
	                <div class="btn-group btn-group-xs">
	                  <?php if (hasAccess('registry of supplier/view', $currentUser)): ?>
	                    <a href="#/registry-of-supplier/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
	                  <?php endif ?>
	                  <?php if (hasAccess('registry of supplier/edit', $currentUser)): ?>
	                    <a href="#/registry-of-supplier/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
	                  <?php endif ?>
	                </div>
	              </td>
	            </tr>
              <tr ng-if="suppliers == ''">
                <td colspan="6" class="text-center">No data available</td>
              </tr>  
	          </tbody>        
	        </table>

					<ul class="pagination pull-right">
			      <li class="pagination-page">
			        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday, startDate : startDate,endDate : endDate,business_category : business_category, business_type : business_type, status : status })"><sub>&laquo;&laquo;</sub></a>
			      </li>
			      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
			        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday, startDate : startDate,endDate : endDate,business_category : business_category, business_type : business_type, status : status })">&laquo;</a>
			      </li>
			      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
			        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday, startDate : startDate,endDate : endDate,business_category : business_category, business_type : business_type, status : status })">{{ page.number }}</a>
			      </li>
			      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
			        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday, startDate : startDate,endDate : endDate,business_category : business_category, business_type : business_type, status : status })">&raquo;</a>
			      </li>
			      <li class="pagination-page">
			        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday, startDate : startDate,endDate : endDate,business_category : business_category, business_type : business_type, status : status })"><sub>&raquo;&raquo;</sub> </a>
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
                  <option value="date">DATE</option>
                  <option value="today">TODAY</option>
                  <option value="month">MONTH</option>
                  <option value="this-month">THIS MONTH</option>
                  <option value="custom-range">CUSTOM RANGE</option>
                  <option value="business-category">BUSINESS CATEGORY</option>
                  <option value="business-type">BUSINESS TYPE</option>
                  <option value="status">STATUS</option>
                </select>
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
        <div class="col-md-12" ng-show="search.filterBy == 'business-category'">
          <div class="form-group">
            <label>BUSINESS CATEGORY</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.business_category" data-validation-engine="validate[required]">
	              <option value=""></option>
	              <option value="MANUFACTURER">MANUFACTURER</option>
	              <option value="SUPPLIER">SUPPLIER</option>
	              <option value="DISTRIBUTOR">DISTRIBUTOR</option>
	              <option value="CONTRACTOR">CONTRACTOR</option>
	              <option value="CONSULTANT">CONSULTANT</option>
	              <option value="OTHERS">OTHERS</option>
	            </select>
            </div>
          </div>
        </div>
        <div class="col-md-12" ng-show="search.filterBy == 'business-type'">
          <div class="form-group">
            <label>BUSINESS TYPE</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.business_type" data-validation-engine="validate[required]">
	              <option value=""></option>
	              <option value="CORPORATION">CORPORATION</option>
	              <option value="SOLE PROPRIETORSHIP">SOLE PROPRIETORSHIP</option>
	              <option value="PARTNERSHIP">PARTNERSHIP</option>
	              <option value="OTHERS">OTHERS</option>
	            </select>
            </div>
          </div>
        </div>
        <div class="col-md-12" ng-show="search.filterBy == 'status'">
          <div class="form-group">
            <label>STATUS</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.status" data-validation-engine="validate[required]">
	              <option value=""></option>
	              <option value="ACTIVE">ACTIVE</option>
	              <option value="BLOCKLISTED">BLOCKLISTED</option>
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
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div>

<?php endif ?>