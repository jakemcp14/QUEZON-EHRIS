<?php if (hasAccess('publication of vacant positions/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OF VACANT POSTION</div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane active">
        <table class="table vcenter">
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
            <th class="text-right"> MONTHLY SALARY : </th>
            <td class="uppercase italic">{{ data.PublicationVacantPosition.salary | number : 2 }}</td>
          </tr>  
          <tr>
            <th class="text-right"> PLANTILLA OFFICE : </th>
            <td class="uppercase italic">{{ data.PlantillaOffice.name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> POSTING DATE : </th>
            <td class="uppercase italic">{{ data.PublicationVacantPosition.postingDate }}</td>
          </tr>  
          <tr>
            <th class="text-right"> CLOSING DATE : </th>
            <td class="uppercase italic">{{ data.PublicationVacantPosition.closingDate }}</td>
          </tr>  
          <tr>
            <th class="text-right"> PLACE OF ASSIGNMENTS : </th>
            <td class="uppercase italic">{{ data.PublicationVacantPosition.offices }}</td>
          </tr>     
        </table>
      </div>
      <div>
        <table class="table table-bordered text-center">
          <tr class="bg-info">
            <th colspan="2">QUALIFICATION STANDARS</th>
          </tr>
          <tr>
            <th class="text-left" style="width: 20%"> EDUCATION </th>
            <td class="text-left">{{ data.PublicationVacantPosition.education }}</td>
          </tr>
          <tr>
            <th class="text-left"> TRAINING </th>
            <td class="text-left">{{ data.PublicationVacantPosition.training }}</td>
          </tr>
          <tr>
            <th class="text-left"> EXPERIENCE </th>
            <td class="text-left">{{ data.PublicationVacantPosition.experience }}</td>
          </tr>
          <tr>
            <th class="text-left"> ELIGIBILITY</th>
            <td class="text-left">{{ data.PublicationVacantPosition.eligibility }}</td>
          </tr>
          <tr>
            <th class="text-left"> COMPETENCY </th>
            <td class="text-left">{{ data.PublicationVacantPosition.competency }}</td>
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
            <tr ng-repeat="image in positionImage">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="uppercase text-left">
                <a href="{{ image.imageSrc }}">{{ image.name }}</a>
            </tr>
            <tr ng-if = "positionImage == ''">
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
          <?php if (hasAccess('publication of vacant positions/edit', $currentUser)): ?>
          <a href="#/publication-vacant-position/edit/{{ data.PublicationVacantPosition.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('publication of vacant positions/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.PublicationVacantPosition)"><i class="fa fa-trash"></i> DELETE</button>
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
