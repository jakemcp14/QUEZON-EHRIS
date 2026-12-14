 <?php if (hasAccess('purchase management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PURCHASES </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12" ng-if="data.type == 5">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> UNIT ID : </th>
            <td class="uppercase italic">{{ data.Purchase.unit_id }}</td>
          </tr>
          <tr>
            <th class="text-right">COMPANY/BUSINESS NAME : </th>
            <td class="uppercase italic">{{ data.Purchase.company_business_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CLIENT NAME : </th>
            <td class="uppercase italic">{{ data.Purchase.client_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CHASSIS : </th>
            <td class="uppercase italic">{{ data.Purchase.chassis_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> ENGINE : </th>
            <td class="uppercase italic">{{ data.Purchase.engine_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> MAKE : </th>
            <td class="uppercase italic">{{ data.Purchase.make }}</td>
          </tr>
          <tr>
            <th class="text-right"> BODY : </th>
            <td class="uppercase italic">{{ data.Purchase.body }}</td>
          </tr>
          <tr>
            <th class="text-right"> PLATE # : </th>
            <td class="uppercase italic">{{ data.Purchase.plate_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="uppercase italic">{{ data.Purchase.remarks }}</td>
          </tr>
        </table>
      </div>
      <div class="col-md-12" ng-if="data.type != 5">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> ITEM ID : </th>
            <td class="uppercase italic">{{ data.Purchase.item_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> ITEM NAME : </th>
            <td class="uppercase italic">{{ data.Purchase.item_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> UM : </th>
            <td class="uppercase italic">{{ data.Purchase.um }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="uppercase italic">{{ data.Purchase.description }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="uppercase italic">{{ data.Purchase.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="uppercase italic">{{ data.Purchase.remarks }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
            <a href="#/purchase-management/edit/{{ data.Purchase.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('purchase management/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Purchase)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style>

 #category
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }
</style>