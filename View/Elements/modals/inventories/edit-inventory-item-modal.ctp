<!-- add item -->
<div class="modal fade" id="edit-inventory-item-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title text-capitalize"> EDIT {{ inventorysub.inventory_type_id == 1? 'PURCHASED':'SALES'}} - <i><strong>({{ inventorysub.name }})</strong></i> <span class="pull-right" ng-if="inventorysub.inventory_type_id == 2">Stocks: <strong>{{ inventorysub.stocks }}</strong></span></h4>
      </div>
      <div class="modal-body">     
        <form id="edit_item">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Quantity <i class="required">*</i></label>
                <input type="text" class="form-control input-sm decimal" ng-model="inventorysub.quantity" data-validation-engine="validate[required]" autofocus>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>{{ inventorysub.inventory_type_id == 1? 'Cost':'Amount'}} <i class="required">*</i></label>
                <input type="text" class="form-control input-sm decimal" ng-model="inventorysub.price" data-validation-engine="validate[required]">
              </div>
            </div>

          </div>  
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min save" ng-click="updateItem()"><i class="fa fa-save"></i> SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>  
<!-- .add item -->