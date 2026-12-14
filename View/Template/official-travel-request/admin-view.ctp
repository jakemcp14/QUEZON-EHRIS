<?php if (hasAccess('official travel instruction sheet authorization/view', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OFFICIAL TRAVEL INSTRUCTION SHEET AUTHORIZATION INFORMATION </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <table class="table vcenter">
            <tr>
              <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
              <td class="italic">{{ data.OfficialTravelRequest.reference }}</td>
            </tr>
            <tr>
              <th class="text-right"> EMPLOYEE NUMBER : </th>
              <td class="uppercase italic">{{ data.OfficialTravelRequest.emp_num }}</td>
            </tr>
            <tr>
              <th class="text-right"> EMPLOYEE NAME : </th>
              <td class="uppercase italic">{{ data.OfficialTravelRequest.employee_name }}</td>
            </tr>
            <tr>
              <th class="text-right"> OFFICE : </th>
              <td class="italic">{{ data.Employee.PlantillaOffice.name }}</td>
            </tr>
            <tr>
              <th class="text-right"> POSITION : </th>
              <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
            </tr>
            <tr>
              <th class="text-right"> DATE FILED : </th>
              <td class="italic">{{ data.OfficialTravelRequest.date_filed }}</td>
            </tr>
            <tr>
              <th class="text-right"> DESTINATION : </th>
              <td class="italic">{{ data.OfficialTravelRequest.destination }}</td>
            </tr>
            <tr>
              <th class="text-right"> ADDRESS : </th>
              <td class="italic">{{ data.OfficialTravelRequest.address }}</td>
            </tr>
            <tr>
              <th class="text-right"> PURPOSE : </th>
              <td class="italic">{{ data.OfficialTravelRequest.instruction }}</td>
            </tr>
            <tr>
              <th class="text-right"> OTHER PURPOSE : </th>
              <td class="italic">{{ data.OfficialTravelRequest.other_instruction }}</td>
            </tr>
            <tr>
              <th class="text-right"> ETD DATE : </th>
              <td class="italic">{{ data.OfficialTravelRequest.etd_date }}</td>
            </tr>
            <tr>
              <th class="text-right"> ETD TIME : </th>
              <td class="italic">{{ data.OfficialTravelRequest.etd_time }}</td>
            </tr>
            <tr>
              <th class="text-right"> ETA DATE : </th>
              <td class="italic">{{ data.OfficialTravelRequest.eta_date }}</td>
            </tr>
            <tr>
              <th class="text-right"> ETA TIME : </th>
              <td class="italic">{{ data.OfficialTravelRequest.eta_time }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.approved_by_name != ''">
              <th class="text-right"> ENDORSED BY : </th>
              <td class="italic">{{ data.OfficialTravelRequest.approved_by_name }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.confirmed_by_name != ''">
              <th class="text-right"> APPROVED BY : </th>
              <td class="italic">{{ data.OfficialTravelRequest.confirmed_by_name }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.disapproved_by_name != ''">
              <th class="text-right"> DISAPPROVED BY : </th>
              <td class="italic">{{ data.OfficialTravelRequest.disapproved_by_name }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.disapproved_by_name != ''">
              <th class="text-right"> REASON FOR DISAPPROVAL : </th>
              <td class="italic">{{ data.OfficialTravelRequest.disapproved_reason }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.cancelled_by_name != ''">
              <th class="text-right"> CANCELLED BY : </th>
              <td class="italic">{{ data.OfficialTravelRequest.cancelled_by_name }}</td>
            </tr>
            <tr ng-show="data.OfficialTravelRequest.cancelled_by_name != ''">
              <th class="text-right"> REASON FOR CANCELLATION : </th>
              <td class="italic">{{ data.OfficialTravelRequest.cancelled_reason }}</td>
            </tr>
            <tr>
              <th class="text-right"> STATUS: </th>
              <td class="uppercase italic">
                <span ng-if="data.OfficialTravelRequest.approve == 4"> APPROVED </span>
                <span ng-if="data.OfficialTravelRequest.approve == 3"> CANCELLED </span>
                <span ng-if="data.OfficialTravelRequest.approve == 2"> DISAPPROVED </span>
                <span ng-if="data.OfficialTravelRequest.approve == 1"> ENDORSED </span>
                <span ng-if="data.OfficialTravelRequest.approve == 0"> PENDING </span>
              </td>
            </tr>

            <!-- Upload row: visible only to the request owner when approved -->
            <tr ng-show="data.OfficialTravelRequest.approve == 4 && (
                         data.OfficialTravelRequest.employee_id == CURRENT_USER.employeeId ||
                         data.OfficialTravelRequest.employee_id == CURRENT_USER.userId ||
                         data.OfficialTravelRequest.emp_num == CURRENT_USER.employeeNumber ||
                         data.OfficialTravelRequest.employee_number == CURRENT_USER.employeeNumber)">
              <th class="text-right"> APPROVAL IMAGE: </th>
              <td>
                <div class="form-inline">
                  <div class="form-group">
                    <label class="control-label" style="margin-right:8px">Approval Image/File (required):</label>
                    <input type="file" id="approvalImageInput" accept="image/*,.pdf,.doc,.docx" file-model="approvalImageFile" />
                  </div>
                </div>
              </td>
            </tr>

            <tr ng-if="data.OfficialTravelRequest.approval_image || data.OfficialTravelRequest.file_upload">
              <th class="text-right"> UPLOADED FILES: </th>
              <td>
                <!-- <div style="margin-bottom: 8px;">
                  <strong style="font-size: 13px;">Files uploaded for this request:</strong>
                </div> -->
                <div style="margin-bottom: 8px;">
                  <span ng-if="data.OfficialTravelRequest.file_upload" class="label label-primary" style="margin-right: 6px;">
                    Request Document
                  </span>
                  <span ng-if="data.OfficialTravelRequest.approval_image" class="label label-default" style="margin-right: 6px;">
                    Approval Image
                  </span>
                </div>
                <div ng-if="data.OfficialTravelRequest.file_upload" style="margin-bottom: 10px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9;">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <i class="fa fa-file"></i>
                      <a ng-href="{{ base + 'files/official_travel/' + data.OfficialTravelRequest.file_upload }}" target="_blank">
                        {{ data.OfficialTravelRequest.file_upload }}
                      </a>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger" ng-click="deleteUploadedFile('file_upload')" title="Delete this file">
                      <i class="fa fa-trash"></i>
                    </button>
                  </div>
                </div>
                <div ng-if="data.OfficialTravelRequest.approval_image" style="margin-bottom: 10px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9;" ng-class="{'approval-approved': data.OfficialTravelRequest.approval_status == 1, 'approval-disapproved': data.OfficialTravelRequest.approval_status == 2}">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <i class="fa fa-file"></i>
                      <a ng-href="{{ base + 'files/official_travel/' + data.OfficialTravelRequest.approval_image }}" target="_blank">
                        {{ data.OfficialTravelRequest.approval_image }}
                      </a>
                    </div>
                    <div style="display: flex; gap: 4px;">
                      <button type="button" class="btn btn-sm btn-success" ng-click="approveUploadedFile('approval_image')" title="Approve this file">
                        <i class="fa fa-check"></i>
                      </button>
                      <button type="button" class="btn btn-sm btn-danger" ng-click="openDisapproveModal('approval_image')" title="Disapprove this file">
                        <i class="fa fa-times"></i>
                      </button>
                      <button type="button" class="btn btn-sm btn-warning" ng-click="deleteUploadedFile('approval_image')" title="Delete this file">
                        <i class="fa fa-trash"></i>
                      </button>
                    </div>
                  </div>
                </div>
                <div ng-if="(data.OfficialTravelRequest.approval_image && (data.OfficialTravelRequest.approval_image | endsWith:'.jpg')) || (data.OfficialTravelRequest.approval_image && (data.OfficialTravelRequest.approval_image | endsWith:'.jpeg')) || (data.OfficialTravelRequest.approval_image && (data.OfficialTravelRequest.approval_image | endsWith:'.png')) || (data.OfficialTravelRequest.approval_image && (data.OfficialTravelRequest.approval_image | endsWith:'.gif')) || (data.OfficialTravelRequest.file_upload && (data.OfficialTravelRequest.file_upload | endsWith:'.jpg')) || (data.OfficialTravelRequest.file_upload && (data.OfficialTravelRequest.file_upload | endsWith:'.jpeg')) || (data.OfficialTravelRequest.file_upload && (data.OfficialTravelRequest.file_upload | endsWith:'.png')) || (data.OfficialTravelRequest.file_upload && (data.OfficialTravelRequest.file_upload | endsWith:'.gif'))" style="margin-top: 10px;">
                  <img ng-src="{{ base + 'files/official_travel/' + (data.OfficialTravelRequest.approval_image ? data.OfficialTravelRequest.approval_image : data.OfficialTravelRequest.file_upload) }}" alt="Uploaded File Preview" style="max-width:300px; max-height:200px; cursor:pointer;" />
                </div>
              </td>
            </tr>

          </table>
        </div>
        <div class="clearfix"></div>
        <hr>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('official travel instruction sheet authorization/approve', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="approve(data.OfficialTravelRequest)" ng-disabled="data.OfficialTravelRequest.approve == 1 || data.OfficialTravelRequest.approve == 4 || data.OfficialTravelRequest.approve == 3" class="btn btn-warning btn-sm btn-min"><i class="fa fa-check"></i> ENDORSE </a>
            <?php endif ?>
            <?php if (hasAccess('official travel instruction sheet authorization/confirm', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="confirm(data.OfficialTravelRequest)" ng-disabled="data.OfficialTravelRequest.approve != 1" class="btn btn-success btn-sm btn-min"><i class="fa fa-check"></i> APPROVE </a>
            <?php endif ?>
            <?php if (hasAccess('official travel instruction sheet authorization/disapprove', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="disapprove(data.OfficialTravelRequest)" ng-disabled="data.OfficialTravelRequest.approve == 2 || data.OfficialTravelRequest.approve == 4 || data.OfficialTravelRequest.approve == 3" class="btn btn-danger btn-sm btn-min"><i class="fa fa-close"></i> DISAPPROVE </a>
            <?php endif ?>
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-show="data.OfficialTravelRequest.approve == 4 && (
                          data.OfficialTravelRequest.employee_id == CURRENT_USER.employeeId ||
                          data.OfficialTravelRequest.employee_id == CURRENT_USER.userId ||
                          data.OfficialTravelRequest.emp_num == CURRENT_USER.employeeNumber ||
                          data.OfficialTravelRequest.employee_number == CURRENT_USER.employeeNumber)"
                    ng-click="uploadApprovalImage(data.OfficialTravelRequest)" ng-disabled="!approvalImageFile"><i class="fa fa-upload"></i> UPLOAD</button>
            <?php if (hasAccess('official travel instruction sheet authorization/edit', $currentUser)): ?>
              <a href="#/admin-official-travel-request/edit/{{ data.OfficialTravelRequest.id }}" ng-disabled="data.OfficialTravelRequest.approve == 4 || data.OfficialTravelRequest.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a>
            <?php endif ?>
            <?php if (hasAccess('official travel instruction sheet authorization/print travel order application', $currentUser)): ?>
              <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.OfficialTravelRequest.id )"><i class="fa fa-print"></i> PRINT</button>
            <?php endif ?>
            <?php if (hasAccess('official travel instruction sheet authorization/cancel', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="cancel(data.OfficialTravelRequest)" ng-disabled="data.OfficialTravelRequest.approve == 3" class="btn btn-danger btn-sm btn-min"><i class="fa fa-warning"></i> CANCEL </a>
            <?php endif ?>
          </div>
        </div>
      </div>
      
    </div>
  </div>
<?php endif ?>


<style>
  .table-wrapper {
    width: 100%;
    height: 500px;
    overflow-y: auto;
  }
  
  .upload-badge {
    display: inline-block;
    background-color: #28a745;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    text-align: center;
    line-height: 24px;
    font-weight: bold;
    font-size: 14px;
    margin-left: 8px;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .upload-badge:hover {
    background-color: #218838;
  }
  
  .upload-indicator {
    color: #28a745;
    font-size: 18px;
    margin-left: 8px;
  }
  
  .approval-approved {
    background-color: #d4edda !important;
    border-color: #28a745 !important;
  }
  
  .approval-disapproved {
    background-color: #f8d7da !important;
    border-color: #dc3545 !important;
  }
</style>

<script>
  // Expose current user info to JS for upload permission checks
  window.CURRENT_USER = {
    employeeId: <?php echo json_encode(isset($currentUser['employeeId']) ? $currentUser['employeeId'] : null); ?>,
    roleId: <?php echo json_encode(isset($currentUser['roleId']) ? $currentUser['roleId'] : null); ?>
  };
</script>

<!-- Approval Image Modal -->
<div id="approvalImageModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Approval Image</h4>
      </div>
      <div class="modal-body text-center">
        <img ng-src="{{ modalApprovalImageSrc }}" alt="Approval Image" style="max-width:100%; height:auto;" />
      </div>
    </div>
  </div>
</div>

<!-- Disapprove Image Modal -->
<div id="disapproveImageModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-top: 4px solid #dc3545;">
      <div class="modal-header" style="background-color: #f8d7da; border-bottom: 2px solid #dc3545;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" style="color: #721c24;"><i class="fa fa-times"></i> Disapprove Image</h4>
      </div>
      <div class="modal-body text-center">
        <img ng-src="{{ modalDisapproveImageSrc }}" alt="Disapprove Image" style="max-width:100%; height:auto;" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" ng-click="confirmDisapprove()">
          <i class="fa fa-times"></i> Confirm Disapprove
        </button>
      </div>
    </div>
  </div>
</div>
<script>
  function bindApprovalFile(input){
    if(!input) return;
    var setFile = function(){
      var file = input.files && input.files[0];
      try{
        var scope = angular.element(input).scope();
        scope.$apply(function(){ scope.approvalImageFile = file; });
      }catch(e){
        // ignore if angular not available
      }
    };
    input.addEventListener('change', setFile);
    if(input.files && input.files[0]) setFile();
  }
  function openApprovalImage(src){
    try{
      var scope = angular.element(document.getElementById('approvalImageModal')).scope() || angular.element(document.body).scope();
      scope.$apply(function(){ scope.modalApprovalImageSrc = src; });
    }catch(e){
      // ignore
    }
    try{ jQuery('#approvalImageModal').modal('show'); }catch(e){ window.open(src, '_blank'); }
  }
  function openDisapproveImage(src){
    try{
      var scope = angular.element(document.getElementById('disapproveImageModal')).scope() || angular.element(document.body).scope();
      scope.$apply(function(){ scope.modalDisapproveImageSrc = src; });
    }catch(e){
      // ignore
    }
    try{ jQuery('#disapproveImageModal').modal('show'); }catch(e){ window.open(src, '_blank'); }
  }
</script>

<script>
  // Copy to Angular root scope so templates can use CURRENT_USER
  (function(){
    try{
      var root = angular.element(document.body).scope();
      if(root){
        root.$apply(function(){ root.CURRENT_USER = window.CURRENT_USER; });
      }
    }catch(e){}
  })();
</script>