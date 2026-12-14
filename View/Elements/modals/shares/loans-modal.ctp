<div class="modal fade" id="loans-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id = "tbl" style="width: 100%">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-plus"></i> PAYMENT INFORMATION</h4>
      </div>

      <form id="add-forms">
        <div class="modal-body"> 
          <div class="row"> 
          
          <div class="col-md-12">  
          <table class="table table-bordered table-hover center">
            <thead>
              <tr>
                <th style="width:30px">#</th>
                <th>DATE</th>
                <th>INSTALLMENT</th>  
                <th>PRINCIPAL</th>
                <th>INTEREST</th>
                <th>PENALTY</th>
                <th ng-show="data.Loans[Loansindex].Loan.loan_type_id == 6">SHARE CAPITAL</th>
                <th>BALANCE</th>
                <th>STATUS</th>
                <th style="width:30px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.Loans[Loansindex].LoanSub">
                <td>{{ $index + 1 }}</td> 
                <td class="uppercase">{{ sub.date | dateFormat:'MMM-dd-yyyy' }}</td>
                <td class="text-right">{{ sub.amount.total | number:2 }}</td>
                <td class="text-right">{{ sub.amount.principal | number:2 }}</td>
                <td class="text-right">{{ sub.balance.interest <=0?'0':sub.balance.interest | number:2 }}</td>
                <td class="text-right">{{ sub.balance.penalty <=0?'0':sub.balance.penalty | number:2 }}</td>
                <td ng-show="data.Loans[Loansindex].Loan.loan_type_id == 6" class="text-right">{{ sub.balance.share <=0?'0':sub.balance.share | number:2 }}</td>
                <td class="text-right">{{ sub.balance.total <= 0? '0.00' : (sub.balance.total|number:2) }}</td>
                <td>
                  <span class="label label-success" ng-if="sub.balance.total < 1">PAID</span>
                  <span class="label label-danger" ng-if="sub.balance.total > 1 ">NOT PAID</span>
                </td>
                <td>
                  <?php if (hasAccess('loans/add-payment', $currentUser)): ?>
                  <div class="btn-group btn-group-xs">
                    <a class="btn btn-primary no-border-radius" ng-disabled="sub.balance.total <= 0 || sub.Loan.balance.all <= 0 || sub.Loan.closed == 1" title="ADD PAYMENT" ng-click="addLoans(sub,$index)"><i class="fa fa-plus"></i></a>
                  </div>
                  <?php endif ?>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
          
          <div class="col-md-12">  
          <table class="table table-bordered table-hover center">
            <thead>
              <tr>
                <th style="width:30px">#</th>
                <th>DATE</th>
                <th>PRINCIPAL</th>
                <th>INTEREST</th>
                <th >PENALTY</th>
                <th ng-show="data.Loans[Loansindex].Loan.loan_type_id == 6">SHARE</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="subs in data.Loans[Loansindex].LoanSub">
                <td>{{ $index + 1 }}</td> 
                <td class="uppercase">{{ subs.date | dateFormat:'MMM-dd-yyyy' }}</td>
                <td class="text-right">{{ subs.paid_principal | number:2 }}</td>
                <td class="text-right">{{ subs.paid_interest <=0?'0':subs.paid_interest | number:2 }}</td>
                <td class="text-right">{{ subs.paid_penalty <=0?'0':subs.paid_penalty | number:2 }}</td>
                <td ng-show="data.Loans[Loansindex].Loan.loan_type_id == 6" class="text-right">{{ subs.paid_share <=0?'0':subs.paid_share | number:2 }}</td>
              </tr>
            </tbody>
          </table>
          </div>
          

        <!--<?php //if (hasAccess('loans/add-schedule', $currentUser)): ?>-->
        <!--<div class="col-md-3">-->
        <!--  <button class="btn btn-primary btn-xs btn-sm btn-block" ng-click="addSchedule()"><i class="fa fa-plus"></i> ADD SCHEDULE</button>-->
        <!--</div>-->
        <!-- <?php //endif ?>-->
          
          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="paymentLoans(subs,$index)"> OK</button>
        </div> 
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
<style type="text/css">
  #tblHead  {
    position: -webkit-sticky;
    position: sticky;
    top: 0;
  }

  tfoot  {
   position: -webkit-sticky;
    position: sticky;
    bottom: 0;

  }

  tbody th td  {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
  }

  #tbl {
    display:block;
    height:500px;
    overflow:auto;//set tbody to auto
  }
</style>
