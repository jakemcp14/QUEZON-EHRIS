<?php if (hasAccess('employee allowances/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW POST </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> POST TITLE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.Post.PostTitle" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POST CATEGORY <i class="required">*</i></label>
              <select class="form-control" data-validation-engine="validate[required]" ng-model="data.Post.CategoryId" ng-options="opt.id as opt.CategoryName for opt in categories" ng-change = "filterCategory(data.Post.CategoryId)">
                <option value = ""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POST SUB CATEGORY <i class="required">*</i></label>
              <select class="form-control" data-validation-engine="validate[required]" ng-model="data.Post.SubCategoryId" ng-options="opt.id as opt.SubCategoryName for opt in subcategories">
                <option value = ""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="card-box">
              <h4 class="m-b-30 m-t-0 header-title"><b> POST DETAILS <i class="required">*</i> </b></h4>
              <textarea class="summernote" id = "summernote" ng-model="data.Post.PostDetails" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-2">
            <div class="card-box">
              <h4 class="m-b-30 m-t-0 header-title"><b> FEATURE IMAGE <i class="required">*</i> </b></h4>
              <div>
                <img src="<?php echo $this->base ?>/assets/img/libi.png" class="img-responsive postImage">
              </div>
              <ul class="list-group">
                <li class="list-group-item" style="padding: 0px">
                  <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                    CHOOSE IMAGE
                    <input id="postImage" onchange="readURL(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
                  </span>
                </li>
                <li class="list-group-item">
                  {{ (data.Post.image.file.name.length > 10)?  ((data.Post.image.file.name | limitTo:10) + '...') : data.Post.image.file.name }}
                </li>
              </ul>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>

<script>
  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('.postImage')
        .attr('src', e.target.result)
        .width(250)
        .height(250)
        .css("border-radius"," 3px")
        .css("margin-bottom"," 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  jQuery(document).ready(function(){

    $('.summernote').summernote({
      height: 240,                 // set editor height
      minHeight: null,             // set minimum height of editor
      maxHeight: null,             // set maximum height of editor
      focus: false                 // set focus to editable area after initializing summernote
    });
    // Select2
    $(".select2").select2();

    $(".select2-limiting").select2({
        maximumSelectionLength: 2
    });
  });
</script>