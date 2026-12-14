<?php if (hasAccess('salary schedule/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SALARY SCHEDULE</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">

          <dt>JOB GRADE :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.step }}</dd>

          <dt>STEP 1 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level1 }}</dd>

          <dt>STEP 2 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level2 }}</dd>

          <dt>STEP 3 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level3 }}</dd>

          <dt>STEP 4 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level4 }}</dd>

          <dt>STEP 5 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level5 }}</dd>

          <dt>STEP 6 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level6 }}</dd>

          <dt>STEP 7 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level7 }}</dd>

          <dt>STEP 8 :</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.level8 }}</dd>

          <dt>DATE:</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.schedule }}</dd>

          <dt>OFFICE:</dt> 
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.office_id }}</dd>


          <dt>CATEGORY:</dt>
          <dd class="uppercase">{{ data.PlantillaSalarySchedule.category_id == 1 ? 'MHO&VET' : 'OFFICES' }}</dd>
        </dl>
      </div> 
      <div class="clearfix"></div>
      </div>

    <div class="clearfix"></div>

    <hr>
      
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('salary schedule/edit', $currentUser)): ?>
          <a href="#/plantilla-salary-schedule/edit/{{ data.PlantillaSalarySchedule.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('salary schedule/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.PlantillaSalarySchedule)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
</div>
</div>
<?php endif ?>


