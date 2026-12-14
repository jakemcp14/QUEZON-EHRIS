<?php if (hasAccess('magna carta registration/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW MAGNA CARTA</div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane active">
        <table class="table vcenter">
          <tr>
            <th class="text-right"> CODE: </th>
            <td class="uppercase italic">{{ data.MagnacartaRegistration.code }}</td>
          </tr>  
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.MagnacartaRegistration.employee_name }}</td>
          </tr> 
          <tr>
            <th style="width: 15%" class="text-right"> POSITION TITLE : </th>
            <td class="uppercase italic">{{ data.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PLANTILLA ITEM : </th>
            <td class="uppercase italic">{{ data.PlantillaItem.item_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> SALARY GRADE : </th>
            <td class="uppercase italic">{{ data.PlantillaSalarySchedule.step }}</td>
          </tr>      
          <tr>
            <th class="text-right"> PLANTILLA OFFICE : </th>
            <td class="uppercase italic">{{ data.PlantillaOffice.name }}</td>
          </tr> 
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="uppercase italic">{{ data.MagnacartaRegistration.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="uppercase italic">{{ data.MagnacartaRegistration.remarks }}</td>
          </tr>     
        </table>
      </div>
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
            <tr ng-repeat="image in magnacartaImage">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="uppercase text-left">
                <a href="{{ image.imageSrc }}">{{ image.name }}</a>
            </tr>
            <tr ng-if = "magnacartaImage == ''">
              <td class="text-center" colspan="2">No data available . . .</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('magna carta registration/edit', $currentUser)): ?>
          <a href="#/magnacarta-registration/edit/{{ data.MagnacartaRegistration.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('magna carta registration/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.MagnacartaRegistration)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>


<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
