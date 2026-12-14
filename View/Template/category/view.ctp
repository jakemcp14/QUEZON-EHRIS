<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW COMPETENCY ASSESSMENT CATEGORY</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th style="width: 25%" class="text-right"> COMPETENCY ASSESSMENT CATEGORY : </th>
            <td class="uppercase">{{ data.Category.name }}</td>
          </tr>
        </table> 
      </div> 
      <div class="clearfix"></div><hr>
    </div>

    <div class="row">
      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead >
            <tr class="bg-info">
              <th class="w5px">#</th>
              <th class="" style="width: 100%;">DESCRIPTION</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="datas in data.CategoryDescription">
              <td class="w10px">{{ $index + 1 }}</td>
              <td class="w500px uppercase text-left">{{ datas.description }}</td>
            </tr>
            <tr ng-if="data.Description == ''">
              <td colspan="2" class="text-center">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>