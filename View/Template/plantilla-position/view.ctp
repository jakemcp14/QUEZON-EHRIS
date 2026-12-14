<?php if (hasAccess('position/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW </div>
  <div class="panel-body">
    <div class="row">
      <table class="table vcenter">
        <tr>
          <th class="text-right" style="width: 20%"> POSITION TITLE : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.name }}</td>
        </tr>
        <tr>
          <th class="text-right"> ITEM NUMBER : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.item_number }}</td>
        </tr>
        <tr>
          <th class="text-right"> JOB GRADE : </th>
          <td class="uppercase italic">{{ data.PlantillaSalarySchedule.step }}</td>
        </tr>
        <tr>
          <th class="text-right"> STEP : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.step }}</td>
        </tr>
        <tr>
          <th class="text-right"> OFFICE : </th>
          <td class="uppercase italic">{{ data.PlantillaOffice.name }}</td>
        </tr>
        <tr>
          <th class="text-right"> DESIGNATION : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.place_assignment }}</td>
        </tr>
        <tr>
          <th class="text-right"> UNIT : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.unit }}</td>
        </tr>
        <tr>
          <th class="text-right"> CLASS : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.class }}</td>
        </tr>
        <tr>
          <th class="text-right"> AGENCY : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.lgu }}</td>
        </tr>
        <tr>
          <th class="text-right"> EDUCATIONAL BACKGROUND : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.education }}</td>
        </tr>
        <tr>
          <th class="text-right"> SKILLS REQUIRED : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.training }}</td>
        </tr>
        <tr>
          <th class="text-right"> PROFESSIONAL EXPERIENCE : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.experience }}</td>
        </tr>
        <tr>
          <th class="text-right"> KNOWLEDGE REQUIRED : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.competency }}</td>
        </tr>
        <tr>
          <th class="text-right"> DATE ADDED : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.date }}</td>
        </tr>
        <tr>
          <th class="text-right"> REMARKS : </th>
          <td class="uppercase italic">{{ data.PlantillaPosition.remarks }}</td>
        </tr>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('position/edit', $currentUser)): ?>
          <a href="#/plantilla-position/edit/{{ data.PlantillaPosition.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('position/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.PlantillaPosition)"><i class="fa fa-trash"></i> DELETE</button>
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