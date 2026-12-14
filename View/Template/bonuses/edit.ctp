<?php if (hasAccess('employee bonuses/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYEE BONUSES </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.Bonus.code">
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
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Bonus.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Bonus.employee_name }}</td>
                  <td style="{{ data.Bonus.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Bonus.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Bonus.employee_name = null; data.Bonus.employee_id = null;" ng-init="data.Bonus.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> BONUS </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addBonus()"><i class="fa fa-plus"></i>&nbsp;ADD BONUS</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th style="width: 20px;"> BONUS TYPE </th>
                  <th class="text-center"> BONUS </th>
                  <th class="text-center"> AMOUNT </th>
                  <th class="text-center"> HEALTH CARD PROVIDER </th>
                  <th class="text-center"> DESCRIPTION </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.BonusSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td stype="width: 20px;"> {{ sub.bonus_type }} </td>
                  <td class="text-left uppercase">{{ sub.type }}</td>
                  <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  <td class="text-right">{{ sub.card_provider | number : 2 }}</td>
                  <td class="text-left uppercase">{{ sub.note }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editBonus($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeBonus($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.BonusSub == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Bonus.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Bonus.remarks" data-validation-engine="validate[required]"></textarea>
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
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>

<div class="modal fade" id="add-bonus-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-plus"></i>&nbsp; ADD BONUS </h4>
      </div>
      <div class="modal-body">
        <form id="bonus_form"> 
        <div class="col-md-12" >
            <div class="form-group">
              <label> BONUS TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="bonus.bonus_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="ONCE">ONCE</option>
                <option value="TWICE">TWICE</option>
                <option value="MONTHLY">MONTHLY</option>
              </select>
            </div>
          </div> 
          <div class="col-md-12" >
            <div class="form-group">
              <label> BONUS <i class="required">*</i></label>
              <select  class="form-control" ng-model="bonus.type_id" ng-options="opt.id as opt.value for opt in types" ng-change="getType(bonus.type_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="bonus.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12" ng-show = "bonus.type_id == 1">
            <div class="form-group">
              <label> HEALTH CARD PROVIDER <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="bonus.card_provider" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="bonus.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i>&nbsp;CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveBonus(bonus)"><i class="fa fa-save"></i>&nbsp;SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-bonus-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-edit"></i>&nbsp;UPDATE BONUS </h4>
      </div>
      <div class="modal-body">
        <form id="edit_bonus_form">
        <div class="col-md-12">
            <div class="form-group">
              <label> BONUS TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="bonus.bonus_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="ONCE">ONCE</option>
                <option value="TWICE">TWICE</option>
                <option value="MONTHLY">MONTHLY</option>
              </select>
            </div>
          </div>  
          <div class="col-md-12" >
            <div class="form-group">
              <label> BONUS <i class="required">*</i></label>
              <select  class="form-control" ng-model="bonus.type_id" ng-options="opt.id as opt.value for opt in types" ng-change="getType(bonus.type_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="bonus.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12" ng-show = "bonus.type_id == 1">
            <div class="form-group">
              <label> HEALTH CARD PROVIDER <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="bonus.card_provider" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="bonus.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i>&nbsp;CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateBonus(bonus)"><i class="fa fa-save"></i>&nbsp;SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>