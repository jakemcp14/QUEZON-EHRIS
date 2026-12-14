<?php if (hasAccess('employee allowances/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW POST DETAILS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-2">
        <div>
          <img src="{{ data.Tblpost.imageSrc }}" ng-src="{{ data.Tblpost.imageSrc }}" class="img-responsive postImage img-thumbnail">
        </div>
      </div>
      <div class="col-md-10">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> POST TITLE : </th>
            <td class="italic">{{ data.Tblpost.PostTitle }}</td>
          </tr>
          <tr>
            <th class="text-right"> POST CATEGORY : </th>
            <td class="italic">{{ data.Tblcategories.CategoryName }}</td>
          </tr>
          <tr>
            <th class="text-right"> POST SUB CATEGORY : </th>
            <td class="italic">{{ data.Tblsubcategories.Subcategory }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div> 
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <div class="card-body">
              <p class="card-text"  ng-bind-html="data.Tblpost.PostDetails | trustAsHtml"></p>
            </div>
          </div>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('employee allowances/edit', $currentUser)): ?>
            <a href="#/posts/edit/{{ data.Tblpost.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('employee allowances/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Tblpost)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
