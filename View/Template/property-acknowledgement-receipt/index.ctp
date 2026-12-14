<?php if (hasAccess('property acknowledgement receipt/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PROPERTY ACKNOWLEDGEMENT RECEIPT MANAGEMENT </div>
  <div class="panel-body">
    <div class="row">
	  	<div class="col-md-8 btn-group">
	    	<?php if (hasAccess('property acknowledgement receipt/add', $currentUser)): ?>
					<a href="#/property-acknowledgement-receipt/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD RECORD</a>
				<?php endif ?>
	    	<?php if (hasAccess('property acknowledgement receipt/print', $currentUser)): ?>
					<button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
				<?php endif ?>
				<button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH </button>
	      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD </button> 
			</div>
			<div class="col-md-4 pull-right">
			  <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
			</div>
			<div class="clearfix"></div><hr>
			<div class="col-md-12">
				<table class="table table-bordered center">
					<thead>
						<tr class="bg-info">
							<th style="width:30px">#</th>
							<th class="text-center"> PAR NO.</th>
							<th class="text-center"> ENTITY NAME </th>
							<th class="text-center"> FUND CLUSTER </th>
							<th class="text-center"> RECEIVED BY </th>
							<th class="text-center"> ISSUED BY </th>
							<th class="text-center"> DATE </th>
							<th class="text-center"> STATUS </th>
							<th style="width:100px"></th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="data in par">
							<td class="text-center">{{ $index + 1 }}</td>
							<td class="text-center">{{ data.par_no }}</td>
							<td class="text-left uppercase">{{ data.entity_name }}</td>
							<td class="text-left uppercase">{{ data.cluster }}</td>
							<td class="text-left uppercase">{{ data.received_by }}</td>
							<td class="text-left uppercase">{{ data.issued_by }}</td>
							<td class="text-center">{{ data.date }}</td>
							<td class="uppercase text-center">
	              <span class="label label-warning" ng-if="data.approved_by_id == null">PENDING</span>
	              <span class="label label-info" ng-if="data.approved_by_id != null ">APPROVED</span>
	            </td>
							<td>
								<div class="btn-group btn-group-xs">
									<?php if (hasAccess('property acknowledgement receipt/edit', $currentUser)): ?>
										<a href="#/property-acknowledgement-receipt/view/{{data.id}}" class="btn btn-success modal-form no-border-radius"><i class="fa fa-eye"></i></a>
									<?php endif ?>
								</div>
							</td>
						</tr>
						<tr ng-if = "par == ''">
							<td class="text-center" colspan="9">No data available.</td>
						</tr>
					</tbody>
				</table>
				<ul class="pagination pull-right">
		      <li class="pagination-page">
		        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
		      </li>
		      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
		        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
		      </li>
		      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
		        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
		      </li>
		      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
		        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
		      </li>
		      <li class="pagination-page">
		        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
		      </li>
		    </ul>
			</div>
 	  </div>
  </div>
</div>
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
                  <option value="date">DATE</option>
                  <option value="today">TODAY</option>
                  <option value="month">MONTH</option>
                  <option value="this-month">THIS MONTH</option>
                  <option value="custom-range">CUSTOM RANGE</option>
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