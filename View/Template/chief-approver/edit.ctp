<?php if (hasAccess('chief approver management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT CHIEF APPROVER </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.ChiefApprover.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH STAFF </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE STAFF HERE" ng-model="searchTxt" ng-enter="searchChief({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> STAFF <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.ChiefApprover.chief_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ChiefApprover.chief_name }}</td>
                  <td style="{{ data.ChiefApprover.chief_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.ChiefApprover.chief_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.ChiefApprover.chief_name = null; data.ChiefApprover.chief_id = null;" ng-init="data.ChiefApprover.chief_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH APPROVER </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE APPROVER HERE" ng-model="searchTxtApprover" ng-enter="searchApprover({ search: searchTxtApprover })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> APPROVER <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.ChiefApprover.approver_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ChiefApprover.approver_name }}</td>
                  <td style="{{ data.ChiefApprover.approver_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.ChiefApprover.approver_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.ChiefApprover.approver_name = null; data.ChiefApprover.approver_id = null;" ng-init="data.ChiefApprover.approver_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH CONFIRMEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE CONFIRMEE HERE" ng-model="searchTxtConfimee" ng-enter="searchConfirmee({ search: searchTxtConfimee })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONFIRMEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.ChiefApprover.confirmee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ChiefApprover.confirmee_name }}</td>
                  <td style="{{ data.ChiefApprover.confirmee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.ChiefApprover.confirmee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.ChiefApprover.confirmee_name = null; data.ChiefApprover.confirmee_id = null;" ng-init="data.ChiefApprover.confirmee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>

        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()"><i class="fa fa-save"></i>&nbsp;UPDATE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="searched-chief-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</i></h4>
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
                <tr ng-repeat="employee in chiefs">
                  <td>{{ (paginatorChief.page - 1) * paginatorChief.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedChief(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginatorChief.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchChief({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginatorChief.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchChief({ page: paginatorChief.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pagesChief" class="pagination-page {{ paginatorChief.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchChief({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginatorChief.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchChief({ page: paginatorChief.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchChief({ page: paginatorChief.pageCount, search: searchTxt })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginatorChief.page }} out of {{ paginatorChief.pageCount }}</sup>
                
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="chiefData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<div class="modal fade" id="searched-approver-modal">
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
                <tr ng-repeat="employee in approvers">
                  <td>{{ (paginatorApprover.page - 1) * paginatorApprover.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedApprover(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginatorApprover.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtApprover})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginatorApprover.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorApprover.page - 1, search: searchTxtApprover })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pagesApprover" class="pagination-page {{ paginatorApprover.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtApprover })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginatorApprover.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorApprover.page + 1, search: searchTxtApprover })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorApprover.pageCount, search: searchTxtApprover })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginatorApprover.page }} out of {{ paginatorApprover.pageCount }}</sup>
                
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="approverData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<div class="modal fade" id="searched-confirmee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtConfimee }})</i></h4>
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
                <tr ng-repeat="employee in confirmees">
                  <td>{{ (paginatorConfirmee.page - 1) * paginatorConfirmee.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedConfirmee(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginatorConfirmee.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtConfimee})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginatorConfirmee.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorConfirmee.page - 1, search: searchTxtConfimee })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pagesConfirmee" class="pagination-page {{ paginatorConfirmee.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtConfimee })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginatorConfirmee.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorConfirmee.page + 1, search: searchTxtConfimee })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginatorConfirmee.pageCount, search: searchTxtConfimee })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginatorConfirmee.page }} out of {{ paginatorConfirmee.pageCount }}</sup>
                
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="confirmeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>