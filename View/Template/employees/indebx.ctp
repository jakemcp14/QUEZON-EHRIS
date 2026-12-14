<?php if (hasAccess('employee management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE MANAGEMENT</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"  ng-click="active_tab('all')"><a data-target="#all-employees" role="tab" data-toggle="tab">ALL EMPLOYEES</a></li>
          <li  ng-click="active_tab('Permanent')"><a data-target="#permanent" role="tab" data-toggle="tab">PERMANENT</a></li>
          <li  ng-click="active_tab('Regular')"><a data-target="#regular" role="tab" data-toggle="tab">REGULAR</a></li>
          <li  ng-click="active_tab('Temporary')"><a data-target="#temporary" role="tab" data-toggle="tab">TEMPORARY</a></li>
          <li  ng-click="active_tab('Probationary')"><a data-target="#probationary" role="tab" data-toggle="tab">PROBATIONARY</a></li>
          <li  ng-click="active_tab('Cos')"><a data-target="#cos" role="tab" data-toggle="tab">COS</a></li>
          <li  ng-click="active_tab('Job Order')"><a data-target="#job-order" role="tab" data-toggle="tab">JOB ORDER</a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="all-employees">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="employees == ''">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="permanent">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'PERMANENT' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'PERMANENT' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="regular">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'REGULAR' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'REGULAR' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="temporary">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'TEMPORARY' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'TEMPORARY' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="probationary">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'PROBATIONARY' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'PROBATIONARY' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="cos">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'COS' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'COS' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="job-order">
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-8 col-xs-12">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('employee management/add', $currentUser)): ?>
                <a href="#/employees/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW EMPLOYEE</a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('employee management/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" id="employeeNumber" ng-click='employeeNumber()' ng-model="orderNum"> <i class="fa fa-sort"></i> EMPLOYEE NUMBER </th>
                    <th class="text-center" id="employeeName" ng-click='employeeName()' ng-model="orderName"> <i class="fa fa-sort"></i> EMPLOYEE NAME </th>
                    <th class="text-center" id="employeeOffice" ng-click='employeeOffice()' ng-model="orderOffice"> <i class="fa fa-sort"></i> OFFICE </th>
                    <th class="text-center" id="employeePosition" ng-click='employeePosition()' ng-model="orderPosition"> <i class="fa fa-sort"></i> POSITION </th>
                    <th class="text-center" id="dateHired" ng-click='dateHired()' ng-model="orderDate"> <i class="fa fa-sort"></i> DATE HIRED </th>
                    <th class="text-center" id="employeeStatus" ng-click='employeeStatus()' ng-model="orderStatus"> <i class="fa fa-sort"></i> STATUS </th>
                    <th id="action"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in employees | filter: { status: 'JOB ORDER' }">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center uppercase">{{ data.employeeNumber }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-center uppercase">{{ data.date_hired }}</td>
                    <td class="text-center uppercase">{{ data.status }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('employee management/view', $currentUser)): ?>
                         <a href="#/employees/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                         <a href="#/employees/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('employee management/delete', $currentUser)): ?>
                         <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="(employees | filter: { status: 'JOB ORDER' }).length == 0">
                    <td colspan="8" class="text-center">No data available</td>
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
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId,order:orderPaginator})"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId,order:orderPaginator })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId,order:orderPaginator })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId,order:orderPaginator })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId,order:orderPaginator })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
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
                  <option value="custom">CUSTOM RANGE</option>
                </select>
              </div>
            </div>
        </div>
        <div ng-show="search.filterBy == 'custom'">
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
        <div class="col-md-12">
          <div class="form-group">
            <label>OFFICE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
              </select>
              </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>POSITION</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
              </select>
              </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>EMPLOYEE STATUS</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.employmentStatusId" ng-options="opt.id as opt.value for opt in statuses" data-validation-engine="validate[required]">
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
<style>
  #action {
    min-width:100px;
    max-width:100px
  }
  #employeeNumber{
    cursor: pointer;
  }
  #employeeName{
    cursor: pointer;
  }
  #dateHired{
    cursor: pointer;
  }
  #employeeStatus{
    cursor: pointer;
  }
  #employeeOffice{
    cursor: pointer;
  }
  #employeePosition{
    cursor: pointer;
  }
  .nav-tabs {
    margin-bottom: 10px;
  }
  .nav-tabs>li>a {
    border-radius: 4px 4px 0 0;
  }
</style>