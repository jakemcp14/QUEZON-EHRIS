<!-- view accounting entry sub -->
<div class="modal fade" id="view-entrys-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">VIEW ENTRY</h4>
        <!-- <button type="button" class="btn btn-danger"> PRINT</button> -->
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-condensed table-hover table-entries vcenter">
              <thead>
                <tr>
                  <th class="text-center w150px">LEDGER</th>
                  <th class="text-center w90px">CODE</th>
                  <th class="text-center w90px">DATE</th>
                  <th colspan="4" class="text-center">EXPLANATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-center uppercase">{{ data_entry.book }}</th>
                  <th class="text-center uppercase">{{ data_entry.code }}</th>
                  <th class="text-center uppercase">{{ data_entry.date }}</th>
                  <th class="uppercase italic text-center" colspan="4">{{ data_entry.explanation }}</th>
                </tr>
                <tr>
                  <th class="text-center" colspan="5"></th>
                  <th class="text-right w120px">DEBIT</th>
                  <th class="text-right w120px">CREDIT</th>
                </tr>
                <tr ng-repeat="sub in data_entrys">
                  <td class="text-right uppercase" ng-hide = "sub.debit == 0 && sub.credit == 0" colspan="5">{{ sub.Account.name }}</td>
                  <td class="text-right" ng-hide = "sub..AccountingEntrySub.debit == 0 && sub.AccountingEntrySub.credit == 0">{{ sub.debit != 0?  (sub.AccountingEntrySub.debit | number:2)  : '' }}</td>
                  <td class="text-right" ng-hide = "sub.AccountingEntrySub.debit == 0 && sub.AccountingEntrySub.credit == 0">{{ sub.credit != 0? (sub.AccountingEntrySub.credit | number:2) : '' }}</td>
                </tr>
                <tr>
                  <th class="text-right uppercase" colspan="5">TOTAL</th>
                  <th class="text-right">{{ data_entry.totalcred  | number:2 }}</th>
                  <th class="text-right">{{ data_entry.totalcred | number:2 }}</th>
                </tr>
              </tbody>
            </table>
            
        </div>
      </div>
    </div>
  </div>
</div>