<div class="modal fade" id="add-deposit-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-plus"></i> NEW DEPOSIT</h4>
      </div>

      <form id="add-form">
        <div class="modal-body"> 
          <div class="row"> 

            <div class="col-md-12" ng-show="savingsindex == 1">
              <div class="form-group">
                <label>PASSBOOK NO. <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" data-validation-engine="validate[required]" ng-model="save.pb_no">
              </div>
            </div>
           

            <div class="col-md-12" ng-show="savingsindex == 1">
              <div class="form-group">
                <label>TERM<i class="required">*</i></label>
                <input type="text" class="form-control decimal" autocomplete="off" data-validation-engine="validate[required]" ng-model="save.terms" ng-change="get_maturity(save.terms)">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label>AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control decimal" autocomplete="off" data-validation-engine="validate[required]" ng-model="save.amount">
              </div>
            </div>

            <div class="col-md-12" ng-show="savingsindex == 1">
              <div class="form-group">
                <label>MATURITY DATE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" disabled data-validation-engine="validate[required]" ng-model="save.maturity_date">
              </div>
            </div>

          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveDeposit(save)"> SAVE</button>
        </div> 
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
