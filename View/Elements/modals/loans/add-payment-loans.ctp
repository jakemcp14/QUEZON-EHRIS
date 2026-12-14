<div class="modal fade" id="add-payment">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title">LOAN PAYMENT</h4>
            </div>
            <div class="modal-body">
              <table class="table table-bordered tabled-striped table-hover center vcenter">
                <thead>
                  <tr class="bg-blue">
                <th style="width:30px">#</th>
              <th>DATE</th>
              <th>PRINCIPAL</th>
              <th>INTEREST</th>
              <th>PENALTY</th>
              <th>INSTALLMENT</th>
              <th style="width:30px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in paymentloan.LoanSub">
                   <td>{{ $index+1 }}</td>
                <td class="uppercase">{{ sub.date                 | dateFormat:'MMM-dd-yyyy' }}</td>
                <td class="text-right">{{ sub.amount.principal    | number:2 }}</td>
                <td class="text-right">{{ sub.amount.interest     | number:2 }}</td>
                <td class="text-right">{{ sub.amount.penalty      | number:2 }}</td>
                <td class="text-right">{{ sub.amount.total        | number:2 }}</td>
                <td>
                  <div class="btn-group btn-group-xs">
                    <?php if (hasAccess('loans/add-payment', $currentUser)): ?>
                      <a class="btn btn-primary no-border-radius" ng-disabled="sub.balance.total <= 0 || data.Loan.balance.all <= 0 || data.Loan.closed == 1" title="ADD PAYMENT" ng-click="add_payment(sub)"><i class="fa fa-plus"></i></a>
                    <?php endif ?>
                  </div>
                </td>
                </tr>
                </tbody>
              </table>
                <form id="payment_form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>PRINCIPAL <i class="required">*</i></label>
                                <input class="form-control input-sm decimal" ng-init = "paymentloan.principal = 0" ng-model="paymentloan.principal" data-validation-engine="validate[required, max[{{paymentloan.default_principal}}]]">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>INTEREST <i class="required">*</i></label>
                              <input number type="text" class="form-control input-sm decimal" ng-init = "paymentloan.interest = 0" ng-model="paymentloan.interest" data-validation-engine="validate[required]">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>PENALTY <i class="required">*</i></label>
                              <input number type="text" class="form-control input-sm decimal" ng-init = "paymentloan.penalty = 0" ng-model="paymentloan.penalty" data-validation-engine="validate[required]">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="btn-group btn-group-sm pull-right btn-min">
                    <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveloanpayment(paymentloan)"> SAVE</button>
                </div>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
