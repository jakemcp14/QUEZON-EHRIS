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
                    <th> PRINCIPAL</th>
                    <th>INTEREST</th>
                    <th>PENALTY</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>{{ remaining_principal | number :2 }}</td>
                    <td>{{ remaining_interest | number :2 }}</td>
                    <td>{{ remaining_penalty | number :2 }}</td>
                  </tr>
                </tbody>
              </table>
                <form id="payment_form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>PRINCIPAL <i class="required">*</i></label>
                                <input class="form-control input-sm decimal" ng-init = "paymentloan.totalLoans.principal = 0" ng-model="data.principal" data-validation-engine="validate[required, max[{{paymentloan.default_principal}}]]">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>INTEREST <i class="required">*</i></label>
                              <input number type="text" class="form-control input-sm decimal" ng-init = "paymentloan.totalLoans.interest = 0" ng-model="data.interest" data-validation-engine="validate[required]">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>PENALTY <i class="required">*</i></label>
                              <input number type="text" class="form-control input-sm decimal" ng-init = "paymentloan.totalLoans.penalty = 0" ng-model="data.penalty" data-validation-engine="validate[required]">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="btn-group btn-group-sm pull-right btn-min">
                    <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveloanpayment(data)"> SAVE</button>
                </div>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
