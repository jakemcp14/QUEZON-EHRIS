<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-10">
          <dl class="dl-horizontal dl-data dl-bordered">
          
            <dt>REFERENCE NO.:</dt>
            <dd class="uppercase">{{ data.Crud.reference }}</dd>
          
            <dt>NAME:</dt>
            <dd class="uppercase">{{ data.Crud.name }}</dd>

            <dt>AGE: </dt>
            <dd class="uppercase">{{ data.Crud.age }}</dd>

            <dt>BIRTHDAY: </dt>
            <dd>{{ data.Crud.birthday }}</dd>

            <dt>STATUS: </dt>
            <dd class="uppercase">{{ data.CrudStatus.name }}</dd>

            <dt>DEPARTMENT: </dt>
            <dd class="uppercase">{{ data.CrudDepartment.name }}</dd>
          
            <dt>CHARACTER: </dt>
            <dd class="uppercase">{{ data.Crud.character }}</dd>

        </dl>
      </div>
      <div class="col-md-2">
        <img src="{{ data.Crud.image_tmp }}" class="img-responsive img-thumbnail">
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="w10px">#</th>
                  <th class="w150px">BENIFICIARY</th>
                  <th class="w90px">RELATIONSHIP</th>
                  <th class="w90px">BIRTHDATE</th>
                  <th class="w90px">AGE</th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.Beneficiary">
                    <td class="w10px">{{ $index + 1 }}</td>
                    <td class="w150px uppercase text-left">{{ datas.name }}</td>
                    <td class="w90px uppercase text-left">{{ datas.relationship }}</td>
                    <td class="w90px uppercase text-left">{{ datas.birthdate }}</td>
                    <td class="w90px uppercase text-left">{{ datas.age }}</td>
                  </tr>
                  <tr ng-if="data.Benificiary == '' || data.Beneficiary == null">
                    <td colspan="5" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
            <div class="btn-group btn-group-sm btn-min  pull-right">
              <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print( data.Crud.id )"><i class="fa fa-print"></i> PRINT</button>
              <a href="#/cruds/edit/{{ data.Crud.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
            <button class="btn btn-danger btn-min" ng-click="remove(data.Crud)"><i class="fa fa-trash"></i> DELETE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>

