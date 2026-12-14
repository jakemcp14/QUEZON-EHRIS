<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OFFICIAL TRAVEL PURPOSE SHEET AUTHORIZATION INFORMATION </div>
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
              <!-- <span ng-if="data.OfficialTravelRequest.file_upload || data.OfficialTravelRequest.approval_image" 
                    style="margin-left: 10px; font-size: 14px; vertical-align: middle;" 
                    title="Files uploaded"> -->
                  <!-- <span class="uploaded-badge"><i class="fa fa-image"></i> IMAGE UPLOADED</span> -->
                </span>
            </td>
          </tr>
          <tr ng-show="data.OfficialTravelRequest.approve == 4">
            <th class="text-right">Approval Image/File:</th>
            <td>
              <div class="form-inline">
                <div class="form-group" style="margin-right: 8px;">
                  <label class="control-label" style="margin-right:8px">Approval Image/File (required):</label>
                  <input type="file" id="approvalImageInput" accept="image/*,.pdf,.doc,.docx" file-model="approvalImageFile" />
                </div>
              </div>
            </td>
          </tr>
          <tr ng-if="data.OfficialTravelRequest.approval_image || data.OfficialTravelRequest.file_upload">
            <th class="text-right"> UPLOADED FILES: </th>
            <td>
              <div style="margin-bottom: 8px;">
                <strong style="font-size: 13px;">Files uploaded for this request:</strong>
              </div>
              <div style="margin-bottom: 8px;">
                <span ng-if="data.OfficialTravelRequest.file_upload" class="label label-primary" style="margin-right: 6px;">
                  Request Document
                </span>
                <span ng-if="data.OfficialTravelRequest.approval_image" class="label" ng-class="data.OfficialTravelRequest.approval_status == 1 ? 'label-success' : (data.OfficialTravelRequest.approval_status == 2 ? 'label-danger' : 'label-default')">
                  Approval Image
                </span>
              </div>
              <div ng-if="data.OfficialTravelRequest.file_upload" style="margin-bottom: 6px;" class="file-item">
                <i class="fa fa-file"></i>
                <a ng-href="{{ base + 'files/official_travel/' + data.OfficialTravelRequest.file_upload }}" target="_blank">
                  {{ data.OfficialTravelRequest.file_upload }}
                </a>
              </div>
              <div ng-if="data.OfficialTravelRequest.approval_image" style="margin-bottom: 6px;" class="file-item" ng-class="{'file-checked': data.OfficialTravelRequest.approval_status == 1, 'file-denied': data.OfficialTravelRequest.approval_status == 2}">
                <i class="fa" ng-class="data.OfficialTravelRequest.approval_status == 1 ? 'fa-check-circle text-success' : (data.OfficialTravelRequest.approval_status == 2 ? 'fa-times-circle text-danger' : 'fa-file')"></i>
                <a ng-href="{{ base + 'files/official_travel/' + data.OfficialTravelRequest.approval_image }}" target="_blank">
                  {{ data.OfficialTravelRequest.approval_image }}
                </a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="uploadApprovalImage(data.OfficialTravelRequest)" ng-disabled="!approvalImageFile"><i class="fa fa-upload"></i> UPLOAD</button>
          <a href="#/official-travel-request/edit/{{ data.OfficialTravelRequest.id }}" ng-disabled="data.OfficialTravelRequest.approve != 0 && data.OfficialTravelRequest.approve != 2" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.OfficialTravelRequest.id )"><i class="fa fa-print"></i> PRINT</button>
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.OfficialTravelRequest.approve != 0" ng-click="remove(data.OfficialTravelRequest)"><i class="fa fa-trash"></i> DELETE</button>
        </div>
      </div>
    </div>
  </div>
</div>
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
  
  .uploaded-badge {
    display: inline-block;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    margin-left: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  
  .uploaded-badge i {
    margin-right: 4px;
  }
  
  .file-checkbox {
    margin-right: 8px;
    cursor: pointer;
  }
  
  .file-item {
    transition: background-color 0.3s ease, padding 0.3s ease;
    padding: 6px 8px;
    border-radius: 4px;
  }
  
  .file-item.file-checked {
    background-color: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
  }
  
  .file-item.file-denied {
    background-color: #f8d7da;
    border-left: 4px solid #dc3545;
    color: #721c24;
  }
  
  .file-item.file-checked a,
  .file-item.file-denied a {
    color: inherit;
    font-weight: normal;
  }
  
  .file-item.file-checked i {
    color: #28a745;
    margin-right: 6px;
  }
  
  .file-item.file-denied i {
    color: #dc3545;
    margin-right: 6px;
  }
</style>
<script>
  window.CURRENT_USER = {
    employeeId: <?php echo json_encode(isset($currentUser['employeeId']) ? $currentUser['employeeId'] : null); ?>,
    employeeNumber: <?php echo json_encode(isset($currentUser['employeeNumber']) ? $currentUser['employeeNumber'] : null); ?>,
    userId: <?php echo json_encode(isset($currentUser['userId']) ? $currentUser['userId'] : null); ?>
  };
</script>
