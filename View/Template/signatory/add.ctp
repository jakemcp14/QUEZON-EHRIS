<?php if (hasAccess('signatory/add', $currentUser)): ?>
  <div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW SIGNATORY </div>
  <div class="panel-body">
  	<div class="col-md-12">
  	  <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> MODULE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Signatory.module" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="DTR">DTR</option>
                <option value="GENERAL PAYROLL">GENERAL PAYROLL</option>
                <option value="ORS">ORS</option>
                <option value="DISBURSEMENT VOUCHER">DISBURSEMENT VOUCHER</option>
                <option value="NOTICE OF SALARY ADJUSTMENT">NOTICE OF SALARY ADJUSTMENT</option>
                <option value="PROMOTION">PROMOTION</option>
                <option value="PTWAR">PTWAR</option>
                <option value="SERVICE RECORD">SERVICE RECORD</option>
                <option value="LEAVE APPLICATION">LEAVE APPLICATION</option>
                <option value="MONTHLY LEAVE CREDITS ACCRUAL REPORT">MONTHLY LEAVE CREDITS ACCRUAL REPORT</option>
                <option value="CERTIFICATE OF EMPLOYMENT">CERTIFICATE OF EMPLOYMENT</option>
                <option value="CLEARANCE OF EMPLOYMENT">CLEARANCE OF EMPLOYMENT</option>
                <option value="LAWOP"> LEAVE OF ABSENCE WITHOUT PAY </option>
                <option value="FIRST/LAST SALARY">FIRST/LAST SALARY</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtValidate" ng-enter="searchValidate({ search: searchTxtValidate })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> A. (SIGNATORY) </label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Signatory.validate == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Signatory.validate }}</td>
                  <td style="{{ data.Signatory.validate == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Signatory.validate == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Signatory.validate = null; data.Signatory.validate_id = null;" ng-init="data.Signatory.validate_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtCertify" ng-enter="searchCertify({ search: searchTxtCertify })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> B. (SIGNATORY) </label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Signatory.certify == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Signatory.certify }}</td>
                  <td style="{{ data.Signatory.certify == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Signatory.certify == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Signatory.certify = null; data.Signatory.certify_id = null;" ng-init="data.Signatory.certify_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtGuarantee" ng-enter="searchGuarantee({ search: searchTxtGuarantee })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> C. (SIGNATORY) </label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Signatory.guarantee == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Signatory.guarantee }}</td>
                  <td style="{{ data.Signatory.guarantee == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Signatory.guarantee == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Signatory.guarantee = null; data.Signatory.guarantee_id = null;" ng-init="data.Signatory.guarantee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtConfirm" ng-enter="searchConfirm({ search: searchTxtConfirm })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> D. (SIGNATORY) </label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Signatory.confirm == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Signatory.confirm }}</td>
                  <td style="{{ data.Signatory.confirm == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Signatory.confirm == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Signatory.confirm = null; data.Signatory.confirm_id = null;" ng-init="data.Signatory.confirm_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>

        </div>  
      </form>
		  <hr>
			<div class="row">
				<div class="col-md-2 pull-right">
					<button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
				</div>
			</div>
  	</div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtApprover }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedValidate(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchValidate({ page: 1 ,search: searchTxtValidate})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchValidate({ page: paginator.page - 1, search: searchTxtValidate })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchValidate({ page: page.number, search: searchTxtValidate })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchValidate({ page: paginator.page + 1, search: searchTxtValidate })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchValidate({ page: paginator.pageCount, search: searchTxtValidate })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataValidate(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK </button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<div class="modal fade" id="searched-employee1-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtApprover }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedCertify(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchGuarantee({ page: 1 ,search: searchTxtCertify})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchGuarantee({ page: paginator.page - 1, search: searchTxtCertify })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchGuarantee({ page: page.number, search: searchTxtCertify })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchGuarantee({ page: paginator.page + 1, search: searchTxtCertify })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchGuarantee({ page: paginator.pageCount, search: searchTxtCertify })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataCertify(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<div class="modal fade" id="searched-employee2-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtApprover }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedGuarantee(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchConfirm({ page: 1 ,search: searchTxtGuarantee})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchConfirm({ page: paginator.page - 1, search: searchTxtGuarantee })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchConfirm({ page: page.number, search: searchTxtGuarantee })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchConfirm({ page: paginator.page + 1, search: searchTxtGuarantee })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchConfirm({ page: paginator.pageCount, search: searchTxtGuarantee })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataGuarantee(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<div class="modal fade" id="searched-employee3-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtApprover }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedConfirm(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtConfirm})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtConfirm })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtConfirm })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtConfirm })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtConfirm })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataConfirm(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>


          

