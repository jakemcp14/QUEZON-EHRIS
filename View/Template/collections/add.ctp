<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW PAYMENT</div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Transaction Date <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-init="entry.Collection.date = today" ng-model="entry.Collection.date" data-validation-engine="validate[required]">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>
                  <span>O.R #</span>
                  <i class="required">*</i>
                </label>
                <input ornumber  type="text" class="form-control" ng-model="entry.Collection.code" data-validation-engine="validate[required]">
              </div>
            </div>
            
            <div class="col-md-8">
              <div class="form-group">
                <label>
                  Payor <i class="required">*</i>
                </label>
                
                <input type="text" class="form-control uppercase" ng-model="entry.Collection.name" data-validation-engine="validate[required]" placeholder="FULL NAME">
                
              </div>
            </div>
            
            
            <div class="col-md-4">
              <div class="form-group">
                <label>Transaction Amount  <i class="required">*</i></label>
                <input number disabled type="text" class="form-control decimal" data-type="decimal" ng-init="entry.Collection.amount = 0" ng-model="entry.Collection.amount" data-validation-engine="validate[required]">
              </div>
            </div>


            <div class="col-md-3">
              <div class="form-group">
                <label>Payment Type<i class="required">*</i></label>
                <select selectize ng-model="entry.Collection.payment_type" data-validation-engine="validate[required]">
                	<option value=""></option>
                	<option value="Cash">Cash</option>
                	<option value="Check">Check</option>
                	<option value="Money Order">Money Order</option>
                </select>
              </div>
            </div>

            <div class="col-md-3" ng-show="entry.Collection.payment_type=='Check'">
              <div class="form-group">
                <label>Drawee Bank<i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="entry.Collection.drawee_bank" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-3" ng-show="entry.Collection.payment_type=='Check'">
              <div class="form-group">
                <label>Check Number<i class="required">*</i></label>
                <input number type="text" class="form-control decimal" data-type="decimal" ng-model="entry.Collection.check_number" data-validation-engine="validate[required]">
              </div>
            </div>


            <div class="col-md-3" ng-show="entry.Collection.payment_type=='Check'">
              <div class="form-group">
                <label>Date of Check</label>
                <input type="text" class="form-control datepicker" ng-model="entry.Collection.check_date">
              </div>
            </div>


            <div class="col-md-4" ng-show="entry.Collection.payment_type=='Money Order'">
              <div class="form-group">
                <label>Money Order Number<i class="required">*</i></label>
                <input number type="text" class="form-control decimal" data-type="decimal" ng-model="entry.Collection.order_number" data-validation-engine="validate[required]">
              </div>
            </div>


            <div class="col-md-4" ng-show="entry.Collection.payment_type=='Money Order'">
              <div class="form-group">
                <label>Date of Money Order</label>
                <input type="text" class="form-control datepicker" ng-model="entry.Collection.order_date">
              </div>
            </div>



            

        </div>
        
        <br>
        <hr>
        <div class="row">
          <div class="col-md-12">
            <h3 class="table-title" style="margin:0px 0px 15px 0px"><i class="fa fa-dot-circle-o"></i> LIST OF PAYMENT</h3>
          </div>
          <div class="col-md-12">
            <table class="table table-bordered vcenter">
            <thead>
              <tr>
                <th class="w30px">#</th>
                <th>NATURE OF COLLECTION</th>
                <th class="text-center" style="width:200px">ACCOUNT CODE</th>
                <th class="text-center" style="width:200px">AMOUNT</th>
                <th style="width:30px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="account in entry.CollectionSub">
                <td>{{ $index + 1 }}</td>
                <td class="uppercase italic">{{ account.name }} ( {{ account.quantity == undefined ? 1 : account.quantity }})</td>
                <td class="text-right">{{ account.code }}</td>
                <td class="text-right">{{ account.amount | number:2 }}</td>
                <td>
                  <a href="javascript:void(0)" ng-click="removeRow($index,account)" class="btn btn-danger btn-xs no-border-radius"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
              <tr ng-if="entry.CollectionSub == ''">
                <td colspan="5">No data available.</td>
              </tr>
            </tbody>
            <tfoot ng-show="entry.CollectionSub != ''">
              <tr>
                <th  class="text-left" colspan="3">TOTAL</th>
                <!-- <th></th> -->
                <th class="text-right">{{ entry.CollectionSub | total:'amount' | number:2 }}</th>
                <td></td>
              </tr>
            </tfoot>
        </table>
        <a href="javascript:void(0)" ng-disabled="books == '' && accounts == ''" class="btn btn-primary btn-xs btn-min" id="newrow" ng-click="newEntry()"><i class="fa fa-plus"></i> ADD PAYMENT</a>
          </div>
        </div>
        </form>
        <hr>

        <div class="row">
          <div class="col-md-3 pull-right">
            <button class="btn btn-primary btn-sm btn-block" id="submit" ng-click="save()">SAVE</button>
          </div>
        </div>

      </div>
  </div>
</div>

<?php echo $this->element('modals/accounting/new-entry-modal') ?>
<?php echo $this->element('modals/accounting/searched-member-modal') ?>

