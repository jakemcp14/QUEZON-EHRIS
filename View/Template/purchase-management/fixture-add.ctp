<?php if (hasAccess('purchase management/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD FURNITURE AND FIXTURE</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>ITEM ID <i class="required">*</i></label>
            <input type="text" class="form-control" disabled="" ng-model="data.Purchase.item_no" data-validation-engine="validate[required]">
          </div>
        </div> 

        <div class="col-md-12">
          <div class="form-group">
            <label>ITEM NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.item_name" data-validation-engine="validate[required]">
          </div>
        </div> 

        <div class="col-md-12">
          <div class="form-group">
            <label> DESCIPTION <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Purchase.description" data-validation-engine="validate[required]">
          </div>
        </div>

                 <div class="col-md-12">
          <div class="form-group">
            <label>UM <i class="required">*</i></label>
            <select selectize id="supplier" ng-model="data.Purchase.um" data-validation-engine="validate[required]">
              <option value=""></option>
              <option value="cm">cm</option>
              <option value="cm³">cm³</option>
              <option value="ft">ft</option>
              <option value="ft³">ft³</option>
              <option value="g">g</option>
              <option value="gal">gal</option>
              <option value="in">in</option>
              <option value="in³">in³</option>
              <option value="kg">kg</option>
              <option value="L">L</option>
              <option value="lbs">lbs</option>
              <option value="m">m</option>
              <option value="m³">m³</option>
              <option value="mm">mm</option>
              <option value="mm³">mm³</option>
              <option value="pcs">pcs</option>
              <option value="set">set</option>
              <option value="ton">ton</option>
              <option value="yd">yd</option>
              <option value="REAM">REAM</option>
              <option value="BUNDLE">BUNDLE</option>
              <option value="SHEETS">SHEETS</option>
              <option value="N/A">N/A</option>
              <option value="Box/es">Box/es</option>
              <option value="pack/s">Pack/s</option>
            </select>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label> PREPARED BY <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control" ng-model="data.Purchase.prepared_by" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label> REMARKS <i class="required">*</i></label>
            <textarea type="text" class="form-control" ng-model="data.Purchase.remarks" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>

  

        <div class="clearfix"></div>
      <hr>

 
        
      </div><!-- ./row -->
    </form><!-- /form -->
    
   

    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" id="save" ng-click="save()">SAVE</button>
        <br/>
      </div>
    </div>

  </div>
</div>

<?php endif ?>
        <br/>
<div class="modal fade" id="add-item-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD ITEM</h4>
      </div>
      <div class="modal-body">

      <div class="col-md-8">
          <div class="form-group">
            <label> ITEM NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="item.item_name" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
              <label>QUANTITY<i class="required">*</i></label>
              <input type="text" id="date" class="form-control" ng-model="item.quantity" data-validation-engine="validate[required]">
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <label> REMARKS <i class="required">*</i></label>
            <input type="text" id="date" class="form-control" ng-model="item.remark" data-validation-engine="validate[required]">
          </div>
        </div>

     </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveItem(item)">SAVE</button>
      </div>
    </div>
  </div>
</div>