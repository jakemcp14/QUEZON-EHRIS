<?php if (hasAccess('evaluation/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PERFORMANCE REVIEW FOR JOB ORDER EMPLOYEE </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE </label>
              <input disabled type="text" class="form-control" ng-model="data.EvaluationJo.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NAME OF RATEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.EvaluationJo.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.EvaluationJo.employee_name }}</td>
                  <td style="{{ data.EvaluationJo.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.EvaluationJo.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.EvaluationJo.employee_name = null; data.EvaluationJo.employee_id = null;" ng-init="data.EvaluationJo.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> JOB TITLE </label>
              <select class="form-control" disabled="" ng-model="data.EvaluationJo.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.EvaluationJo.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> RATER </label>
              <select class="form-control" ng-model="data.EvaluationJo.rater_id" ng-options="opt.id as opt.value for opt in raters" ng-change = "getRater(data.EvaluationJo.rater_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE STARTED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.EvaluationJo.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> RENEWAL </label>
              <select class="form-control" ng-model="data.EvaluationJo.renewal" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="YES">YES</option>
                <option value="NO">NO</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.EvaluationJo.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="text-center"> FACTOR FOR REVIEW </th>
                  <th class="text-center"> 96-100 </th>
                  <th class="text-center"> 90-95 </th>
                  <th class="text-center"> 85-89 </th>
                  <th class="text-center"> 80-84 </th>
                  <th class="text-center"> 75-70 </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-left" colspan="7">A.</td>
                </tr>
                <tr>
                  <td class="text-left">1. Knowledge of the job</td>
                  <td class="text-center">
                    <input type="radio" name="first" value="1" ng-model="data.EvaluationJo.first">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="first" value="2" ng-model="data.EvaluationJo.first">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="first" value="3" ng-model="data.EvaluationJo.first">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="first" value="4" ng-model="data.EvaluationJo.first">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="first" value="5" ng-model="data.EvaluationJo.first">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">2. Judgment or discretion</td>
                  <td class="text-center">
                    <input type="radio" name="second" value="1" ng-model="data.EvaluationJo.second">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="second" value="2" ng-model="data.EvaluationJo.second">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="second" value="3" ng-model="data.EvaluationJo.second">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="second" value="4" ng-model="data.EvaluationJo.second">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="second" value="5" ng-model="data.EvaluationJo.second">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">3.  Initiative</td>
                  <td class="text-center">
                    <input type="radio" name="third" value="1" ng-model="data.EvaluationJo.third">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="third" value="2" ng-model="data.EvaluationJo.third">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="third" value="3" ng-model="data.EvaluationJo.third">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="third" value="4" ng-model="data.EvaluationJo.third">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="third" value="5" ng-model="data.EvaluationJo.third">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">4.  Attitude towards work</td>
                  <td class="text-center">
                    <input type="radio" name="forth" value="1" ng-model="data.EvaluationJo.forth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="forth" value="2" ng-model="data.EvaluationJo.forth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="forth" value="3" ng-model="data.EvaluationJo.forth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="forth" value="4" ng-model="data.EvaluationJo.forth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="forth" value="5" ng-model="data.EvaluationJo.forth">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">5.  Personality</td>
                  <td class="text-center">
                    <input type="radio" name="fifth" value="1" ng-model="data.EvaluationJo.fifth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="fifth" value="2" ng-model="data.EvaluationJo.fifth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="fifth" value="3" ng-model="data.EvaluationJo.fifth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="fifth" value="4" ng-model="data.EvaluationJo.fifth">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="fifth" value="5" ng-model="data.EvaluationJo.fifth">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">6.  Self-expression</td>
                  <td class="text-center">
                    <input type="radio" name="six" value="1" ng-model="data.EvaluationJo.six">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="six" value="2" ng-model="data.EvaluationJo.six">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="six" value="3" ng-model="data.EvaluationJo.six">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="six" value="4" ng-model="data.EvaluationJo.six">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="six" value="5" ng-model="data.EvaluationJo.six">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">7.  Conduct</td>
                  <td class="text-center">
                    <input type="radio" name="seven" value="1" ng-model="data.EvaluationJo.seven">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="seven" value="2" ng-model="data.EvaluationJo.seven">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="seven" value="3" ng-model="data.EvaluationJo.seven">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="seven" value="4" ng-model="data.EvaluationJo.seven">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="seven" value="5" ng-model="data.EvaluationJo.seven">
                  </td>
                </tr>
                <tr>
                  <td class="text-left" colspan="7">B.</td>
                </tr>
                <tr>
                  <td class="text-left">1.  Quality of work</td>
                  <td class="text-center">
                    <input type="radio" name="eight" value="1" ng-model="data.EvaluationJo.eight">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="eight" value="2" ng-model="data.EvaluationJo.eight">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="eight" value="3" ng-model="data.EvaluationJo.eight">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="eight" value="4" ng-model="data.EvaluationJo.eight">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="eight" value="5" ng-model="data.EvaluationJo.eight">
                  </td>
                </tr>
                <tr>
                  <td class="text-left">2.  Quantity of work</td>
                  <td class="text-center">
                    <input type="radio" name="nine" value="1" ng-model="data.EvaluationJo.nine">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="nine" value="2" ng-model="data.EvaluationJo.nine">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="nine" value="3" ng-model="data.EvaluationJo.nine">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="nine" value="4" ng-model="data.EvaluationJo.nine">
                  </td>
                  <td class="text-center">
                    <input type="radio" name="nine" value="5" ng-model="data.EvaluationJo.nine">
                  </td>
                </tr>
              </tbody>
            </table>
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
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>