<?php if (hasAccess('registry of supplier/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SUPPLIER INFORMATION</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label>SUPPLIER ID <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control"  ng-model="data.Supplier.supplier_no" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label>BUSINESS CATEGORY<i class="required">*</i></label>
            <select class="form-control" ng-model="data.Supplier.business_category" data-validation-engine="validate[required]">
              <option value=""></option>
              <option value="MANUFACTURER">MANUFACTURER</option>
              <option value="SUPPLIER">SUPPLIER</option>
              <option value="DISTRIBUTOR">DISTRIBUTOR</option>
              <option value="CONTRACTOR">CONTRACTOR</option>
              <option value="CONSULTANT">CONSULTANT</option>
              <option value="OTHERS">OTHERS</option>
            </select>
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> BUSINESS NAME <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.supplier_name"  data-validation-engine="validate[required]">
              <option></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> BUSINESS ADDRESS <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.address" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> CONTACT PERSON <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.contact_person" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> CONTACT NUMBER <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.contact_number" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> FAX # <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.faxNo" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> EMAIL ADDRESS <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.email" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> TIN # <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.tinNo" autocomplete="off" data-validation-engine="validate[required]">
              <option></option>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label> BUSINESS REG. # <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.Supplier.business_registration" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label> BUSINESS REG. EXPIRY DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.Supplier.expiry_date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>BUSINESS TYPE<i class="required">*</i></label>
            <select class="form-control" ng-model="data.Supplier.business_type" data-validation-engine="validate[required]">
              <option value=""></option>
              <option value="CORPORATION">CORPORATION</option>
              <option value="SOLE PROPRIETORSHIP">SOLE PROPRIETORSHIP</option>
              <option value="PARTNERSHIP">PARTNERSHIP</option>
              <option value="OTHERS">OTHERS</option>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label> STATUS <i class="required">*</i></label>
            <select class="form-control" ng-model="data.Supplier.status" data-validation-engine="validate[required]">
              <option value=""></option>
              <option value="ACTIVE">ACTIVE</option>
              <option value="BLOCKLISTED">BLOCKLISTED</option>
            </select>
          </div>
        </div> 

        <div class="clearfix"></div><hr>
        <div class="col-md-3">
          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()">UPLOAD FILE </button>
        </div>
        <div class="clearfix"></div><hr>  
        <div class="col-md-12">
          <div class="col-md-12" ng-repeat="image in prImage">
            <span style="display: flex;">
              <a style="width : 50%!important" href="{{ image.imageSrc }}">{{$index + 1}}.) {{ image.name }}</a>
              <input ng-click="removeImage($index,image)" type="button" class=" btn btn-danger xbutton fa fa-times" value="X"/>
            </span>
          </div>
        </div>

      </div><!-- ./row -->
    </form><!-- /form -->
    
    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id="save" ng-click="save()">SAVE</button>
        <br/>
      </div>
    </div>

  </div>
</div>

<?php endif ?>

<style>
  .fileUpload {
    position: relative;
    overflow: hidden;
    margin: 10px 3px;
  }
  .fileUpload input.upload {
    position: absolute;
    top: 0;
    right: 0;
    margin: 0;
    padding: 0;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    background-color:#fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width:50%;  
  }

  #upload_prev {
    font-size: 
    width: 50%;
    padding:0.5em 1em 1.5em 1em;
  }

  #upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size:14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>

  $(document).on('click','#close',function(){

    $(this).parents('span').remove();

  })

  document.getElementById('prImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#prImage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prev").append('<span><u>'+'<div class="filenameupload">'+files[i].name+'</u></div>'+'<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
}
</script>
<style>
  .imagewrap {display:inline-block;position:relative;}
</style>

<div class="modal fade" id="edit-upload-image" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ADD FILE</h4>
      </div>
      <div class="modal-body">
        <div class="col-md-3">
          <center>
            <ul class="list-group">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD FILE
                <input ng-file-model="files" id="prImage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImages(files)">ADD</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-payment-terms-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD PAYMENT TERMS</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <th style="width: 80px">
              <input icheck type="checkbox" ng-model="selectAll" ng-change="selectall()">
            </th>
            <th>DESCRIPTION</th>
          </thead>
          <tbody>
            <tr ng-repeat="term in payment_terms" ng-if = "term.visible != 0">
              <td>
                <input icheck type="checkbox" ng-model="term.selected">
              </td>
              <td class="text-left">{{ term.value }}</td>
            </tr>
          </tbody>
        </table>
     </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="savePaymentTerms()">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-tax-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD TAX CONDITION</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <th style="width: 80px">
              <input icheck type="checkbox" ng-model="selectAllTax" ng-change="selectalltax()">
            </th>
            <th>DESCRIPTION</th>
          </thead>
          <tbody>
            <tr ng-repeat="term in tax_conditions" ng-if = "term.visible != 0">
              <td>
                <input icheck type="checkbox" ng-init="term.selected = false" ng-model="term.selected">
              </td>
              <td class="text-left">{{ term.value }}</td>
            </tr>
          </tbody>
        </table>
     </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveTaxCondition()">SAVE</button>
      </div>
    </div>
  </div>
</div>