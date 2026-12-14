<div class="modal fade" id="renew-transaction-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-plus"></i> RENEW TRANSACTION <label class="pull-right"><i>(BAL. {{ data.Savings.balance | number:2 }})</i></label></h4>
      </div>

      <form id="add-form">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>ACCOUNT NUMBER <i class="required">*</i></label>
                <input type="text" class="form-control" ng-readonly="true" ng-model="newSaving.code" data-validation-engine="validate[required]">
              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group">
                <label>TRANSACTION <i class="required">*</i></label>
                  <select class="form-control uppercase" ng-model="newSavingSub.type" ng-options="opt.id as opt.value for opt in bool_renew" data-validation-engine="validate[required]" ng-change="changeCode(newSavingSub.type)">
                    <option value=""></option>
                  </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>{{ code }}<i class="required">*</i></label>
                <input type="text" ornumber class="form-control" data-validation-engine="validate[required]" ng-model="newSavingSub.code" ng-disabled="code == 'CODE'">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>AMOUNT <i class="required">*</i></label>
                <input type="text" disabled  class="form-control decimal" data-validation-engine="validate[required]" ng-model="newSavingSub.amount">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>TERMS (MONTHLY)<i class="required">*</i></label>
                <input type="text" number class="form-control" ng-model="newSaving.terms" data-validation-engine="validate[required]" ng-change="get_maturity()">
              </div>
            </div>          

            <div class="col-md-6">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" data-validation-engine="validate[required]" ng-model="newSaving.date" ng-change="get_maturity()">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>MATURITY DATE <i class="required">*</i></label>
                <input disabled type="text" class="form-control datepicker" data-validation-engine="validate[required]" ng-model="newSaving.maturity_date">
              </div>
            </div> 
            
          
          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" id="saveTransaction" ng-click="saveRenewal(newSaving,newSavingSub)"> SAVE</button>
        </div> 
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
