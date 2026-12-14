<div class="modal fade" id="other-entry-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title uppercase"><i class="fa fa-plus"></i> ADD ENTRY - CASH RECEIPT</i></h4>
      </div>

      <form id="entryform">
        <div class="modal-body">
         <!--  <div class="row">            
           <div class="col-md-12">
            <div class="form-group">
              <label>Explanation <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="entry.AccountingEntry.explanation" data-validation-engine="validate[required]">
            </div>
          </div>
        </div>
        
          <br> -->
          <hr>
          <div class="row">
            <div class="col-md-12">
              <h3 class="table-title" style="margin:0px 0px 15px 0px"><i class="fa fa-dot-circle-o"></i> ACCOUNTING ENTRY</h3>
            </div>
            <div class="col-md-12">
              <table class="table table-bordered vcenter">
                <thead>
                  <tr>
                    <th class="w30px">#</th>
                    <th>ACCOUNT NAME</th>
                    <th class="text-right" style="width:120px">AMOUNT</th>
                    <!-- <th class="text-right" style="width:120px">CREDIT</th> -->
                    <th style="width:30px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="account in entry.AccountingEntrySub">
                    <td>{{ $index + 1 }}</td>
                    <td class="uppercase italic">{{ account.name }}</td>
                    <td class="text-right">{{ account.credit  | number:2 }}</td>
                    <!-- <td class="text-right">{{ account.credit | number:2 }}</td> -->
                    <td>
                      <a href="javascript:void(0)" ng-click="entry.AccountingEntrySub.splice($index,1);totalAmount();" class="btn btn-danger btn-xs no-border-radius"><i class="fa fa-times"></i></a>
                    </td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="2"></td>
                    <!-- <th class="text-right">{{ entry.AccountingEntrySub | total:'credit'  | number:2 }}</th> -->
                    <th class="text-right">{{ entry.AccountingEntrySub | total:'credit' | number:2 }}</th>
                    <td></td>
                  </tr>
                </tfoot>
              </table>
                <a href="javascript:void(0)" class="btn btn-primary btn-xs btn-min" ng-click="newEntry()"><i class="fa fa-plus"></i> NEW ENTRY</a>
            </div>
          </div>
        </div> <!-- /. end row -->
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CANCEL</button>

          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveEntry($index,entry)"><i class="fa fa-check"></i> OK</button>
        </div> 
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
<style type="text/css">
  #entryform {
    z-index: 1999; 
 }



</style>