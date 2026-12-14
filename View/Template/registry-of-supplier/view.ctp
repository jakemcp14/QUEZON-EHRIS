<?php if (hasAccess('registry of supplier/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SUPPLIER INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> SUPPLIER NO : </th>
            <td style="width: 35%;"class="uppercase italic">{{ data.Supplier.supplier_no }}</td>
            <th class="text-right" style="width: 15%;"> BUSINESS CATEGORY : </th>
            <td style="width: 35%;"class="uppercase italic">{{ data.Supplier.business_category }}</td>
          </tr>
          <tr>
            <th class="text-right"> BUSINESS NAME : </th>
            <td class="uppercase italic">{{ data.Supplier.supplier_name }}</td>
            <th class="text-right"> BUSINESS ADDRESS :</th>
            <td class="uppercase italic">{{ data.Supplier.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT PERSON :</th>
            <td class="uppercase italic">{{ data.Supplier.contact_person }}</td>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.Supplier.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> FAX NO : </th>
            <td class="uppercase italic">{{ data.Supplier.faxNo }}</td>
            <th class="text-right"> EMAIL : </th>
            <td class="uppercase italic">{{ data.Supplier.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIN NO : </th>
            <td class="uppercase italic">{{ data.Supplier.tinNo }}</td>
            <th class="text-right"> BUSINESS REG. # : </th>
            <td class="uppercase italic">{{ data.Supplier.business_registration }}</td>
          </tr>
          <tr>
            <th class="text-right"> BUSINESS REG. EXPIRY DATE : </th>
            <td class="uppercase italic">{{ data.Supplier.expiry_date }}</td>
            <th class="text-right"> BUSINESS TYPE : </th>
            <td class="uppercase italic">{{ data.Supplier.business_type }}</td>
          </tr>
        </table>
        
        <div class="clearfix"></div><hr>

        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-left" colspan="2">UPLOADED FILES</th>
              </tr>
              <tr>
                <th class="w30px text-center">#</th>
                <th class="text-center">FILE NAME</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="image in prImage">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-left">
                  <a href="{{ image.imageSrc }}">{{ image.name }}</a>
              </tr>
              <tr ng-if="prImage == ''">
                <td colspan="2" class="text-center">No data available</td>
              </tr> 
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('registry of supplier/edit', $currentUser)): ?>
                <a href="#/registry-of-supplier/edit/{{ data.Supplier.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a> 
              <?php endif ?>
            </div> 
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