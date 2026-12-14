<!-- start modal payment -->
<div class="modal fade" id="payment-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">PAYMENT</h4>
      </div>
      <div class="modal-body">
        <div class="row">
                <div class="col-md-12">
                  <table class="table table-bordered table-striped table-hover center vcenter">
                    <thead>
                      <tr class="bg-blue">
                        <th colspan="4">BALANCES</th>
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
                        <td class="text-right ng-binding">{{ newPayment.principal_balance|number:2 }}</td>
                        <td class="text-right ng-binding">{{ newPayment.interest_balance|number:2 }}</td>
                        <td class="text-right ng-binding">{{ newPayment.penalty_balance|number:2 }}</td>
                        <td class="text-right ng-binding">{{ newPayment.balance |number:2 }}</td>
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
                      <input ornumber type="text" class="form-control input-sm ng-pristine ng-valid" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.or_number">
                    </div>    
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                      <label>DATE <i class="required">*</i></label>
                      <input type="text" class="form-control input-sm datepickers ng-pristine ng-valid" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.date">
                    </div>    
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                      <label>PRINCIPAL <i class="required">*</i></label>
                      <input type="text" class="form-control input-sm decimal ng-pristine ng-valid decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.principal">
                    </div>    
                </div>

                <div class="col-md-6">
                   <div class="form-group">
                      <label>INTEREST <i class="required">*</i></label>
                      <input type="text" class="form-control input-sm decimal ng-pristine ng-valid decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.interest">
                    </div>    
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                      <label>PENALTY <i class="required">*</i></label>
                      <input type="text" class="form-control input-sm decimal ng-pristine ng-valid decimal" data-validation-engine="validate[required]" ng-model="Payment.LoanPayment.penalty">
                    </div>    
                </div>
              </div>
            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CLOSE</button>
        <button type="button" class="btn btn-primary btn-sm btn-min add-payment"  ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- end modal payment -->

