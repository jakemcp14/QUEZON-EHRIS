<div class="modal fade" id="add-payment-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">LOAN PAYMENT</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-blue">
                  <th colspan="5">BALANCES</th>
                </tr>
                <tr>
                  <th style="width:20%">PRINCIPAL</th>
                  <th style="width:20%">INTEREST</th>
                  <th style="width:20%">PENALTY</th>
                  <th style="width:20%">TOTAL</th>
                </tr> 
              </thead>
              <tbody>
                <tr>
                  <td class="text-right">{{ paymentBalance.balance.principal | number:2 }}</td>
                  <td class="text-right">{{ paymentBalance.balance.interest | number:2 }}</td>
                  <td class="text-right">{{ paymentBalance.balance.penalty | number:2 }}</td>
                  <td class="text-right">{{ paymentBalance.balance.total | number:2 }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div>
        <hr>
        
        <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
                <label>OR # <i class="required">*</i></label>
                <input type="text" ornumber class="form-control input-sm" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.or_number">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control input-sm datepicker" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.date">
              </div>    
          </div>
          <div class="col-md-12">
            <div class="form-group">
                <label>PRINCIPAL <i class="required">*</i></label>
                <input disabled class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.principal">
              </div>    
          </div>
          
          <div class="col-md-6">
             <div class="form-group">
                <label>INTEREST <i class="required">*</i></label>
                <input number type="text" class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.interest">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>PENALTY <i class="required">*</i></label>
                <input number type="text" class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.penalty">
              </div>    
          </div>
        
        </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button ng-if="!payment" type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="save()"> SAVE</button>
          <button ng-if="payment" type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="save_payment()"> SAVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->