<div class="panel panel-primary">
	<div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW APPLICANT </div>
	 <div class="panel-body">

    <div class="row">
      <div class="col-md-6" >
        <div class="btn-group btn-group-sm btn-min">
          <a href="#/new-applicant/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
          <button type="button" class="btn btn-success btn-sm btn-min" ng-click="export()"><i class="fa fa-file-excel-o"></i> EXPORT </button>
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
              <th class="w10px">#</th>
              <th>REFERENCE No.</th>
              <th>NAME</th>
              <th>AGE</th>
              <th>BIRTH DATE</th>
              <th>CHARACTER</th>
              <th>STATUS</th>
              <th>DEPARTMENT</th>
              <th class="w90px"></th>
            </tr>
          </thread>
          <tbody>
            <tr ng-repeat="data in cruds">
                <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                <td class="text-left uppercase">{{ data.reference }}</td>
                <td class="text-left uppercase">{{ data.name }}</td>
                <td class="uppercase">{{ data.age }}</td>
                <td class="uppercase">{{ data.birthday }}</td>
                <td class="text-left uppercase">{{ data.character }}</td>
                <td class="text-left uppercase">{{ data.status}}</td>
                <td class="text-left uppercase">{{ data.department}}</td>
                <td>
                  <div class="btn-group btn-group-xs">
                  <a href="#/cruds/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/cruds/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>

                </div>
                </td> 
            </tr>
            <tr ng-show="cruds == null || cruds == ''">
            <td colspan="9" class="text-center">No available data</td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, CrudStatus: CrudStatus, CrudDepartment: CrudDepartment, birthday: birthday })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, CrudStatus: CrudStatus, CrudDepartment: CrudDepartment, birthday: birthday })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, CrudStatus: CrudStatus, CrudDepartment: CrudDepartment, birthday: birthday })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, CrudStatus: CrudStatus, CrudDepartment: CrudDepartment, birthday: birthday })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, CrudStatus: CrudStatus, CrudDepartment: CrudDepartment, birthday: birthday })"><sub>&raquo;&raquo;</sub> </a>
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
                  <option value="birthday">BIRTH DATE</option>
                  <option value="CrudStatus">STATUS</option>
                  <option value="CrudDepartment">DEPARTMENT</option>
                </select>
              </div>
            </div>
        </div> 
        <div ng-show="search.filterBy == 'birthday'">
          <div class="col-md-12">
            <div class="form-group">
              <label>BIRTH DATE</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.birthday">
                </div>
            </div>
          </div>
        </div>
        <div ng-show="search.filterBy == 'CrudStatus'">
          <div class="col-md-12">
            <div class="form-group">
              <label>STATUS</label>
                <select class="form-control" ng-model="search.status" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
            </div>
          </div>
        </div>
         <div ng-show="search.filterBy == 'CrudDepartment'">
          <div class="col-md-12">
            <div class="form-group">
              <label>DEPARTMENTS</label>
                <select class="form-control" ng-model="search.departments" ng-options="opt.id as opt.value for opt in departments" data-validation-engine="validate[required]">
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
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div>