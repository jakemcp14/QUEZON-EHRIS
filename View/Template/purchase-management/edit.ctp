<?php if (hasAccess('purchase management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT VEHICLE</div>
  <div class="panel-body">
    <form id="form">
      <div class="col-md-12" ng-if="data.Purchase.type == 5">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>UNIT ID <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" ng-model="data.Purchase.unit_id" data-validation-engine="validate[required]">
            </div>
          </div> 

          <div class="col-md-6">
            <div class="form-group">
              <label>COMPANY/BUSINESS NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.company_business_name" data-validation-engine="validate[required]">
            </div>
          </div> 

          <div class="col-md-6">
            <div class="form-group">
              <label> CLIENT NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.client_name" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> CHASSIS # <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.chassis_no" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> ENGINE # <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.engine_no" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> MAKE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.make" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> BODY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.body" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> PLATE # <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Purchase.plate_no" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Purchase.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="clearfix"></div>
          <hr>

        </div><!-- ./row -->

      </div> 

      <div class="col-md-12" ng-if="data.Purchase.type != 5">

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
          
        </div> 
      </div> 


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
