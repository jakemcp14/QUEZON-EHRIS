<div class="modal fade" id="add-share-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title uppercase"><i class="fa fa-plus"></i> SHARE CAPITAL <!--- <i>{{  data.member.name }}</i>--></h4>
      </div>

      <form id="addform">
        <div class="modal-body">
          <div class="row">


            <div class="col-md-12">
              <div class="form-group">
                 <label>AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control decimal" autocomplete="off" data-validation-engine="validate[required]" ng-model="share.amount">
               </div>
            </div>

          </div>
        </div> <!-- /. end row -->
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min save"  ng-click="saveShare(share)"><i class="fa fa-save"></i> SAVE</button>
        </div> 
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>