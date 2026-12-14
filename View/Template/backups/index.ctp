<?php if (hasaccess('backup manager/index', $currentUser)): ?>
	<!-- libi -->
<div class="panel panel-primary">
	    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> BACK-UP MANAGER</div>
	    <div class="panel-body">
	    	<div class="row">
	    	<div class="col-md-3">
					<!-- <a class="btn btn-primary btn-sm btn-block modal-form" href="<?php echo $this->base ?>/backups"><i class="fa fa-download"></i> BACKUP NOW</a> -->
					<a href="javascript:void(0)" ng-click="newBackup()" class="btn btn-primary"><i class="fa fa-download"></i> NEW BACKUP</a>
				</div>
				
				<div class="col-md-3">
        	<a ng-click="load();searchTxt=''" class="btn btn-success btn-block btn-sm"><i class="fa fa-refresh"></i> RELOAD</a>
      	</div>
      	
	      <div class="col-md-4 col-md-offset-2">
	    	  <div class="input-group">
	    	    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
	          <input type="text" class="form-control search datepicker" placeholder="SEARCH HERE" ng-model="searchTxt" ng-change="search(searchTxt)">
				  </div>
				</div>
      
				<div class="clearfix"></div>
				<hr>
      <div class="col-md-12">
				<table class="table table-bordered table-striped table-hover center vcenter">
					<thead>
						<tr>
							<th class="w30px p-3 mb-2 bg-primary text-white">#</th>
							<th class="text-center p-3 mb-2 bg-primary text-white">DATE</th>
							<th class="text-center p-3 mb-2 bg-primary text-white">USER</th>
							<th class=" p-3 mb-2 bg-primary text-white"></th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="data in datas">
							<td class="text-center">{{  (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
							<td class="text-center">
								 <!-- $this->Html->link('{{  data.filename }}', '/uploads/sql_dump/', array(
							    'download' => '{{  data.filename }}'
							   )); ?> -->
							   {{  data.date | date:'MM/dd/yyyy' }}

							</td>
							<td class="text-left">{{  data.full_name }}</td>
							<td>
								<div class="btn-group btn-group-xs">
								<?php if (hasAccess('backup manager/view', $currentUser)): ?>
									<a href="#/backup/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
								  <?php endif ?>

									<?php if (hasAccess('backups/delete', $currentUser)): ?>
									<a href="javascript:void(0)" ng-click="remove(data,$index)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
								  <?php endif ?>
								</div>
							</td>
						</tr>
            <tr ng-if="datas==null || datas==''">
              <td colspan="4">No data available.</td>
            </tr>
					</tbody>
				</table>
      </div>

				</div>
				
			<ul class="pagination pagination-sm pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to first page"  ng-click="load({ page: 1, search: searchTxt })">&laquo;&laquo;</a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to previous page"  ng-click="load({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" title="Go to next page"  ng-click="load({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" title="Go to last page"  ng-click="load({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
        </li>
      </ul>
  
      <div class="clearfix"></div>
          
      <div class="pull-right" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>
      
	    </div>
	</div>
	
	<?php endif ?>
