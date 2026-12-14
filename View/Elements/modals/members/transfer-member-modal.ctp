<div class="modal fade" id="transfer-member-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i> TRANSFER ACCOUNT</h4>
      </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thead>
                  <th class="w30px"></th>
                  <th>NAME</th>
                  <th class="w50px">AGE</th>
                  <th class="w50px">WORKING</th>
                </thead>
                <tbody>
                <tr ng-repeat="val in data.MemberChildren">
                  <td>
                    <input icheck type="radio" class="iCheck" ng-model="val.selected" ng-init="val.selected = false" name="Icheck" ng-change="get_beneficiary(val.name)">  
                  </td>
                  <td class="uppercase">{{ val.name }}</td>
                  <td class="uppercase text-left">{{ val.age }}</td>
                  <td class="uppercase text-left">
                    <label class="label label-{{val.worked?'success':'danger'}}">{{val.worked? 'YES':'NO'}}</label></td>
                </tr>
                <tr ng-if="data.MemberChildren == ''">
                  <td colspan="4">
                    No beneficiary(ies) available...
                  </td>
                </tr>
                </tbody>
              </table>
            </div>  
          </div>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="save_transfer_account()"> SAVE</button>
            </div> 
          </div>
      </div>
    </div>
</div>    