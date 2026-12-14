<?php if (hasAccess('purchase request/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PURCHASE REQUEST</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> DOC. CODE </label>
            <input type="text" class="form-control" ng-model="data.PurchaseRequest.doc_code">
          </div>
        </div> 
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> REVISION NO. </label>
            <input type="text" class="form-control" ng-model="data.PurchaseRequest.revision_no">
          </div>
        </div> 
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> REQUESTED BY <i class="required">*</i></label>
            <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="data.PurchaseRequest.requested_by" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-4">
          <div class="form-group">
            <label> DIVISION <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="data.PurchaseRequest.division_id" ng-options="opt.id as opt.value for opt in divisions" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> P.R. NO. <i class="required">*</i></label>
            <input type="text" class="form-control" disabled="" ng-model="data.PurchaseRequest.pr_no" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PurchaseRequest.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SECTION </label>
            <select class="form-control uppercase" ng-model="data.PurchaseRequest.section_id" ng-options="opt.id as opt.value for opt in sections">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SAI NO. </label>
            <input type="text" class="form-control" ng-model="data.PurchaseRequest.sai_no">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE </label>
            <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PurchaseRequest.sai_date">
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label> PURPOSE <i class="required">*</i></label>
            <textarea type="text" autocomplete="off" class="form-control" ng-model="data.PurchaseRequest.purpose" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class="w30px text-center">#</th>
                <th class="text-center"> ITEM ID </th>
                <th class="text-center"> ITEM NAME </th>
                <th class="text-center"> QTY </th>   
                <th class="text-center"> UM </th>   
                <th class="text-center"> DESCRIPTION </th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.PurchaseRequestSub">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ sub.item_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-left uppercase">{{ sub.description }}</td>
                <td class="w90px text-center">
                  <a class="btn btn-success btn-xs" title="EDIT" ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></a>
                  <a class="btn btn-danger btn-xs" title="DELETE" ng-click="removeRecord($index)"><i class="fa fa-times"></i></a>
                </td>
              </tr>
              <tr ng-if="data.PurchaseRequestSub == ''">
                <td colspan="7" class="text-center">No data available</td>
              </tr> 
            </tbody>         
          </table>
        </div>
      </div><!-- ./row -->
    </form><!-- /form -->
    <hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <button class="btn btn-danger btn-sm btn-min" ng-click="cancel()">CANCEL</button>
          <button class="btn btn-primary btn-sm btn-min" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD ITEM </h4>
      </div>
      <div class="modal-body">
        <form id = "record-modal">
          <div class="col-md-12">
            <div class="form-group">
              <label> ITEM CATEGORY <i class="required">*</i></label>
              <select class="form-control" ng-model="record.item_category" data-validation-engine="validate[required]" ng-change = "getItems(record.item_category)">
                <option value=""></option>
                <option value="1">OFFICE SUPPLIES</option>
                <option value="2">OFFICE EQUIPMENT</option>
                <option value="3">FURNITURE AND FIXTURES</option>
                <option value="4">MARKETING</option>
                <option value="6">EMPLOYEE BENEFITS</option>
                <option value="7">I&R SUPPLIES</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DROP TO SELECT <i class="required">*</i></label>
              <select class="form-control" ng-model="record.drop_to_select" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">ITEM ID</option>
                <option value="2">ITEM NAME</option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 1">
            <div class="form-group">
              <label> ITEM ID <i class="required">*</i></label>
              <select selectize ng-options="opt.id as opt.item_no for opt in items" ng-model="record.item_id" data-validation-engine="validate[required]" ng-change="getItemData(record.item_id)">
                  <option></option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 2">
            <div class="form-group">
              <label>ITEM ID<i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="record.item_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>QUANTITY<i class="required">*</i></label>
              <input type="text" amount autocomplete="off" class="form-control" ng-model="record.qty" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8"  ng-show="record.drop_to_select == 2">
            <div class="form-group">
              <label> ITEM NAME <i class="required">*</i></label>
              <select selectize ng-options="opt.id as opt.item_name for opt in items" ng-model="record.item_id" data-validation-engine="validate[required]" ng-change="getItemData(record.item_id)" >
                <option></option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 1 ">
            <div class="form-group">
              <label>ITEM NAME<i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="record.item_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>UM<i class="required">*</i></label>
              <input type="text" disabled="" class="form-control" ng-model="record.um">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>DESCRIPTION<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="record.description" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT ITEM </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-record">
          <div class="col-md-12">
            <div class="form-group">
              <label> ITEM CATEGORY <i class="required">*</i></label>
              <select class="form-control" ng-model="record.item_category" data-validation-engine="validate[required]" ng-change = "getItems(record.item_category)">
                <option value=""></option>
                <option value="1">OFFICE SUPPLIES</option>
                <option value="2">OFFICE EQUIPMENT</option>
                <option value="3">FURNITURE AND FIXTURES</option>
                <option value="4">MARKETING</option>
                <option value="6">EMPLOYEE BENEFITS</option>
                <option value="7">I&R SUPPLIES</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DROP TO SELECT <i class="required">*</i></label>
              <select class="form-control" ng-model="record.drop_to_select" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">ITEM ID</option>
                <option value="2">ITEM NAME</option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 1">
            <div class="form-group">
              <label> ITEM ID <i class="required">*</i></label>
              <select selectize ng-options="opt.id as opt.item_no for opt in items" ng-model="record.item_id" data-validation-engine="validate[required]" ng-change="getItemData(record.item_id)">
                  <option></option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 2">
            <div class="form-group">
              <label>ITEM ID<i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="record.item_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>QUANTITY<i class="required">*</i></label>
              <input type="text" amount autocomplete="off" class="form-control" ng-model="record.qty" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8"  ng-show="record.drop_to_select == 2">
            <div class="form-group">
              <label> ITEM NAME <i class="required">*</i></label>
              <select selectize ng-options="opt.id as opt.item_name for opt in items" ng-model="record.item_id" data-validation-engine="validate[required]" ng-change="getItemData(record.item_id)" >
                <option></option>
              </select>
            </div>
          </div>
          <div class="col-md-8" ng-show="record.drop_to_select == 1 ">
            <div class="form-group">
              <label>ITEM NAME<i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="record.item_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>UM<i class="required">*</i></label>
              <input type="text" disabled="" class="form-control" ng-model="record.um">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>DESCRIPTION<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="record.description" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
