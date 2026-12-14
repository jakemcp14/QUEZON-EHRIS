<?php if (hasAccess('canvass/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CANVASS INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
          <table class="table table-striped">
            <tr>
              <th class="text-right" style="width: 20%;"> CANVASS NO. : </th>
              <td class="uppercase italic" style="width: 20%">{{ data.Canvass.canvass_no }}</td>
              <th class="text-right" style="width: 15%;"> REQUESTED DATE : </th>
              <td class="uppercase italic">{{ data.Canvass.date }}</td>
            </tr>
            <tr>
              <th class="text-right"> PR NO. : </th>
              <td class="uppercase italic">{{ data.Canvass.pr_no }}</td>
              <th class="text-right"> SUPPLIER NAME : </th>
              <td class="uppercase italic">{{ data.Canvass.supplier_name }}</td>
            </tr>
            <tr>
              <th class="text-right"> SUPPLIER REPRESENTATIVE NAME : </th>
              <td class="uppercase italic">{{ data.Canvass.supplier_representative_name }}</td>
              <th class="text-right"> NO. OF DAYS : </th>
              <td class="uppercase italic">{{ data.Canvass.no_of_days }}</td>
            </tr>
            <tr>
              <th class="text-right"> REQUESTING OFFICER : </th>
              <td class="uppercase italic">{{ data.Canvass.canvass_by }}</td>
              <th class="text-right"> REMARKS : </th>
              <td class="uppercase italic">{{ data.Canvass.remarks }}</td>
            </tr>
          </table>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-left" colspan="8">LIST OF ITEMS</th>
              </tr>
              <tr>
                <th class="w30px text-center"> # </th>
                <th class="text-center" style="width: 10%"> ITEM ID </th>
                <th class="text-center"> ITEM NAME </th>
                <th class="text-center"> DESCRIPTION </th>  
                <th class="text-center"> UM </th>  
                <th class="text-center"> QTY </th>  
                <th class="text-center" style="width: 10%"> ITEM PRICE </th>            
                <th class="text-center" style="width: 10%"> TOTAL PRICE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.CanvassSub">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ sub.item_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }}</td>
                <td class="text-left uppercase">{{ sub.description }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-right">{{ sub.item_price | number : 2 }}</td>
                <td class="text-right">{{ sub.total_price | number : 2 }}</td>
              </tr>
              <tr ng-if="data.CanvassSub == ''">
                <td colspan="8" class="text-center">No data available</td>
              </tr>
              <tr ng-show="data.CanvassSub != ''">
                <th class="text-left" colspan="7">SUB TOTAL</th>
                <th class="text-right">{{ data.Canvass.sub_total_price | number : 2 }}</th>
              </tr>
            </tbody>          
          </table>
        </div>
        </div>
      </div>

      <div class="clearfix"></div>
      <hr>
        
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('canvass/print view', $currentUser)): ?>  
                <a class="btn btn-info btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <?php if (hasAccess('canvass/edit', $currentUser)): ?>
                <a href="#/canvass/edit/{{ data.Canvass.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
              <?php endif ?>

            </div> 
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