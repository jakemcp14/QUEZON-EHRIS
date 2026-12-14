<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SERVICE RECORDS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
              <td class="text-left uppercase">{{ employee.Employee.employeeNumber }}</td>   
            </tr>
            <tr>
              <th class="text-left"> EMPLOYEE NAME </th>
              <td class="text-left uppercase">{{ employee.Employee.full_name }}</td>   
            </tr>
            <tr>
              <th class="text-left"> BIRTH DATE </th>
              <td class="text-left uppercase">{{ employee.Employee.date_of_birth }}</td>   
            </tr>
            <tr>
              <th class="text-left"> SEX </th>
              <td class="text-left uppercase">{{ employee.Employee.gender }}</td>   
            </tr>
            <tr>
              <th class="text-left"> CIVIL STATUS </th>
              <td class="text-left uppercase">{{ employee.Employee.civilStatus }}</td>   
            </tr>
            <tr>
              <th class="text-left"> POSITION </th>
              <td class="text-left uppercase">{{ employee.PlantillaPosition.name }}</td>   
            </tr>
          </tbody>
        </table>
        <div class="clearfix"></div><hr>  
        <div class="col-md-12">           
          <div>
            <button class="btn btn-info btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
          </div>
        </div>
        <div class="clearfix"></div><hr> 
        <div class="col-md-12" style="width:100%; overflow-y:auto;">
          <h3 class="table-top-title"> SERVICE RECORDS </h3>
          <table class="table table-bordered center">
            <thead>
              <tr>
                <th class="text-center" colspan="2"> INCLUSIVE DATES OF <br> SERVICE </th>
                <th class="text-center" rowspan="2"> RECORD OF APPOINTMENT / <br> DESIGNATION </th>
                <th class="text-center" rowspan="2"> STATUS </th>
                <th class="text-center" rowspan="2"> SALARY </th>
                <th class="text-center" rowspan="2"> OTHER ENTITY/DIVISION /<br> STATION/ PLACE/ BRANCH <br> / OF ASSIGNMENT </th>
                <th class="text-center" colspan="2"> SEPARATION </th>
              </tr>
              <tr>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Cause</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="data in datasPersonnel">
                <td class="uppercase text-center">{{ data.from }}</td>
                <td class="uppercase text-center">{{ data.to }}</td>
                <td class="uppercase text-center">{{ data.position }}</td>
                <td class="uppercase text-center">{{ data.employee_status }}</td>
                <td class="uppercase text-right">{{ data.salary | number : 2 }}</td>
                <td class="uppercase text-center">{{ data.office_name }}</td>
                <td class="uppercase text-center" colspan="2">{{ data.separation_date }}</td>
              </tr>
              <tr ng-show="datasPersonnel == null || datasPersonnel == ''">
                <td colspan="13" class="text-center">No available data</td>
              </tr>
            </tbody>
          </table>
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