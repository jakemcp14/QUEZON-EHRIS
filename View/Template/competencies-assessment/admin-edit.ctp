<?php if (hasAccess('comptencies assessment/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT COMPETENCY ASSESSMENT </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.CompetenciesAssessment.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.CompetenciesAssessment.employee_name }}</td>
                  <td style="{{ data.CompetenciesAssessment.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.CompetenciesAssessment.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.CompetenciesAssessment.employee_name = null; data.CompetenciesAssessment.employee_id = null;" ng-init="data.CompetenciesAssessment.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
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
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.position_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> OFFICE </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.office_name }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.CompetenciesAssessment.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompetenciesAssessment.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="info">
                  <th class="text-center">DETAILS</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-left">A - I demonstrate the sample behavior consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">B - I demonstrate the sample behavior but not consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">C1 - I am not demonstrating the sample behavior. I need assistance to demonstrate it consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">C2 - I am not demonstrating the sample behavior. I need the opportunity to demonstrate it.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-center" style="width: 200px"> ASSESSMENT </th>
                </tr>
              </thead>
              <tbody ng-repeat="datas in data.CompetenciesAssessmentSub">
                <tr>
                  <th class="text-left" colspan="2"> {{ datas.competency }} </th>
                </tr>
                <tr ng-repeat="sub in datas.CompetenciesAssessmentAnswer">
                  <td class="text-left">{{ sub.description }}</td>
                  <td class="text-center uppercase">
                    <select class="form-control" ng-model="sub.assessment" ng-change="getAssessment(sub,datas.id)">
                      <!-- <option value=""></option> -->
                      <option value="A">A</option>
                      <option value="B">B</option>
                      <option value="C1">C1</option>
                      <option value="C2">C2</option>
                    </select>
                  </td>
                </tr>
                <tr ng-if="data.CompetenciesAssessmentSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
    
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="searched-employee-modal">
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
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selected(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
<?php endif ?>
<style type="text/css">
  .clockpicker-popover {
    z-index: 999999;
  }
</style>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD WORK ACCOMPLISHMENT </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">         
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="record.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (FROM) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_from" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (TO) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_to" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>    
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK ACCOMPLISHED <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.work"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.coc_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.coc_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>      
          <div class="col-md-12">
            <div class="form-group">
              <label> OT PAY & COC </label>
              <input type="text" disabled="" class="form-control" ng-model="record.ot_pay_coc" >
            </div>
          </div>   
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.remarks"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE WORK ACCOMPLISHMENT </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">         
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="record.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (FROM) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_from" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (TO) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_to" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>    
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK ACCOMPLISHED <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.work"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.coc_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.coc_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>      
          <div class="col-md-12">
            <div class="form-group">
              <label> OT PAY & COC </label>
              <input type="text" disabled="" class="form-control" ng-model="record.ot_pay_coc" >
            </div>
          </div>   
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.remarks"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>