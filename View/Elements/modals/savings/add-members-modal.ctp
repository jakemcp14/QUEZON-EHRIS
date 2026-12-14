<div class="modal fade" id="add-members-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-plus"></i> ADD MEMBERS</i></label></h4>
      </div>

      <form id="form">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr ng-if="members != ''">
                    <th class="w30px"></th>
                    <th>NAME</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="member in members">
                    <td><input icheck type="checkbox" ng-init="member.selected = false" ng-model="member.selected" ></td>
                    <td class="uppercase">{{ member.name }}</td>
                  </tr>
                  <tr ng-if="members == ''">
                    <td class="text-center">No member(s) found.</td>
                  </tr>
                </tbody>
              </table>
            </div>  
          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min" ng-if="members != ''">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min add" ng-click="save_members(members)"><i class="fa fa-check"></i>  OK</button>
        </div> 
          <button ng-if="members == ''" type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i> CLOSE</button>
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
