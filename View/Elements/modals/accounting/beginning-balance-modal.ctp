<!--<div class="modal fade" id="beginning-balance-modal">-->
<!--  <div class="modal-dialog">-->
<!--    <div class="modal-content">-->
<!--      <div class="modal-header">-->
<!--        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>-->
<!--        <h4 class="modal-title uppercase">{{ data.name }}</h4>-->
<!--      </div>-->
<!--      <div class="modal-body">-->
<!--        <form id="form">  -->
<!--          <div class="row">  -->
<!--            <div class="col-md-12">-->
<!--              <div class="form-group">-->
<!--                <label>DATE <i class="required">*</i></label>-->
<!--                <input type="text" class="form-control datepicker" ng-model="data.date">-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="col-md-12">-->
<!--              <div class="form-group">-->
<!--                <label>AMOUNT <i class="required">*</i></label>-->
<!--                <input type="text" class="form-control decimal" ng-init="data.amount = 0" ng-model="data.amount">-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </form>    -->
<!--      </div>-->
<!--      <div class="modal-footer">-->
<!--        <div class="btn-group btn-group-sm pull-right btn-min">-->
<!--          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>-->
<!--          <button type="button" class="btn btn-primary btn-sm btn-min" id="save" ng-click="save(data)">SAVE</button>-->
<!--        </div> -->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<div class="modal fade" id="beginning-balance-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title">UPDATE BEGINNING BALANCE</h4>
            </div>
            <div class="modal-body">
				<table class="table table-bordered vcenter">
					<tr>
						<td style="width:120px">ACCOUNT</td>
						<td class="uppercase">{{ updateData.name }}</td>
					</tr>
					<tr>
						<td>DATE</td>
						<td class="uppercase"><input type="text" class="form-control input-sm datepicker uppercase" ng-model="beginningBalance.AccountingEntry.date"></td>
					</tr>
					<tr>
						<td>AMOUNT</td>
						<td>
							<input type="text" class="form-control input-sm decimal" ng-model="beginningBalance.AccountingEntry.amount">
						</td>
					</tr>
				</table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="save()">SAVE</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
