<?php if (hasAccess('nacc organizational chart/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT ORGANIZATIONAL CHART </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE NUMBER </label>
              <input disabled type="text" class="form-control" ng-model="data.OrganizationalChart.reference">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF ORGANIZATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.OrganizationalChart.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.OrganizationalChart.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.OrganizationalChart.description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div>
              <img src="{{ data.OrganizationalChart.imageSrc }}" ng-src="{{ data.OrganizationalChart.imageSrc }}" class="img-responsive orgImage img-thumbnail">
            </div>
          </div>
          <div class="col-md-2">
            <ul class="list-group">
              <li class="list-group-item" style="padding: 0px">
                <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                  CHOOSE IMAGE
                  <!-- image/gif,, image/png  -->
                  <input onchange="readURL(this)" type="file" accept="image/gif, image/jpeg , image/png" ng-file>
                </span>
              </li>
              <li class="list-group-item">
                  {{ (data.OrganizationalChart.image.file.name.length > 10)?  ((data.OrganizationalChart.image.file.name | limitTo:10) + '...') : data.OrganizationalChart.image.file.name }}
              </li>
            </ul>
          </div>
          <div class="clearfix"></div><hr>
        </div>
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>

  function readURL(input) {

    if (input.files && input.files[0]) {

      var reader = new FileReader();

      reader.onload = function (e) {

        $('.orgImage')

          .attr('src', e.target.result)

          .width(500)

          .height(500)

          .css("border-radius"," 3px")

          .css("margin-bottom"," 5px");

      };

      reader.readAsDataURL(input.files[0]);

    }

  }

</script>