<?php if (hasAccess('office/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">

          <dt> OFFICE :</dt>
          <dd class="uppercase">{{ data.PlantillaPersonel.office_name }}</dd>

        </dl>
      </div> 
      <div class="clearfix"></div>
      </div>
      <div class="row">    
      <div class = "col-md-12">
        <table class="table table-bordered center">
          <thead class="bg-primary">
            <th class="" style="width: 5%">#</th>
            <th class="">ITEM NUMBER</th>
            <th class="">POSITION TITLE</th>
            <th class="">SALARY GRADE/STEP</th>
            <th class="">NAME OF INCUMBENT</th>
            <th class="">DATE</th>
          </thead>
          <tbody>
            <tr ng-repeat="datas in data.PlantillaPersonelSub">
              <td class="" style="width: 5%">{{ $index + 1 }}</td>
              <td class=" uppercase text-center">{{ datas.item_num }}</td>
              <td class=" uppercase text-center">{{ datas.position_name }}</td>
              <td class=" uppercase text-center">{{ datas.salary_schedule_step }}/{{datas.step}}</td>
              <td class=" uppercase text-center">{{ datas.employee_name }}</td>           
              <td class=" uppercase text-center">{{ datas.modified }}</td>            
            </tr>
            <tr ng-if="data.PlantillaPersonelSub == null || data.PlantillaPersonelSub == ''">
                    <td colspan="6">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="clearfix"></div>
    <hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('office/edit', $currentUser)): ?>
          <a href="#/plantilla-personel/edit/{{ data.PlantillaPersonel.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('office/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.PlantillaPersonel)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>


