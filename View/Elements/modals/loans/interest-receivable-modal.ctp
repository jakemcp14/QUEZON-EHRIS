<div class="modal fade" id="interest-receivable-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">ACCOUNTING ENTRIES</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-striped vcenter">
          <thead>
            <tr>
              <th class="w30px"></th>
              <th class="w60px">CODE</th>
              <th class="text-center">DATE</th>
              <th class="w150px text-center">AMOUNT</th>
              <th class="w150px text-center">DESCRIPTION</th>
            </tr>
          </thead>
          <tbody>
           <tr ng-repeat="entry in entries">
              <td><input icheck type="radio" ng-init="entry.selected = 'false'?false:true;"  ng-model="entry.selected" name="iCheck" ng-change="entry_selected($index,entry)"></td>
              <td>{{ entry.code }}</td>
              <td class="text-center">{{ entry.date }}</td>
              <th class="text-center">{{ entry.amount | number:2 }}</th>
              <td class="text-center">{{ entry.explanation }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
      <!-- {{ entries }} -->
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min"ng-click="saveInterestReceivable(entries)"><i class="fa fa-check"></i> OK</button>
        </div>       
      </div>
    </div>
  </div>
</div>