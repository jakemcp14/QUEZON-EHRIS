
<!-- view of libi backup -->

<?php if (hasAccess('backups/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> BACKUP DATABASE {{ data.BackupFile.created }} </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-3"><a ng-click="load()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-refresh"></i> RELOAD</a></div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class="text-center"> BATCH </th>
                <th class="text-center" style="width: 50px">DOWNLOAD</th>
                <th class="text-center"> FILENAME </th>
                <!-- <th class="text-center" style="width: 50px">RESTORE</th> -->
              </tr>
            </thead>
            <tbody>
              <!-- <tr>
                <td style="width: 15px;"> 1st </td>
                <td class="text-center"><a ng-disabled="data.BackupFileSub[0].batch == 1" class="btn btn-primary btn-xs no-border-radius" href="<?php echo $this->base ?>/backups/export/{{ id }}"><i class="fa fa-download"></i></a></td>
                <td class="text-center">
                  <a href="<?php echo $this->base ?>/backups/download/{{ id }}/{{ data.BackupFileSub[0].filename }}">{{ data.BackupFileSub[0].filename }}</a></td>
                </td>
                <td class="text-center"><a class="btn btn-success btn-xs no-border-radius" ng-click="restore(1,0)"><i class="fa fa-refresh"></i></a></td>
              </tr>
               -->


               <!-- <td class="text-center">
                  <a class="btn btn-success btn-xs no-border-radius" ng-click="restore(<?php echo $batch + 1; ?>, <?php echo $batch ?>)">
                      <i class="fa fa-refresh"></i>
                  </a>
              </td> -->
                        <?php for ($batch = 0; $batch <= 25; $batch++): ?>
          <tr>
              <td style="width: 15px;"><?php echo $batch + 1; ?>th</td>
              <td class="text-center">
                  <a ng-disabled="data.BackupFileSub[<?php echo $batch; ?>].batch == <?php echo $batch + 1; ?>" class="btn btn-primary btn-xs no-border-radius" href="<?php echo $this->base ?>/backups/export/{{ id }}" ng-click="after_download()">
                      <i class="fa fa-download"></i>
                  </a>
              </td>
              <td class="text-center">
                  <a href="<?php echo $this->base ?>/backups/download/{{ id }}/{{ data.BackupFileSub[<?php echo $batch; ?>].filename }}">
                      {{ data.BackupFileSub[<?php echo $batch; ?>].filename }}
                  </a>
              </td>
             
          </tr>
          <?php endfor; ?>


            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="loader-container">
  <div class="loader"></div>
  <p class="loading-message">Loading please wait...</p>
</div>

<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }

  #loader-container {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    text-align: center;
    z-index: 9999;
  }

  .loader {
    border: 5px solid #f3f3f3;
    border-top: 5px solid #3498db;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 2s linear infinite;
    margin: 20% auto 0; /* Adjust the top margin to control the vertical position */
  }

  .loading-message {
    margin-top: 10px; /* Adjust the top margin to control the vertical position */
    color: white;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

</style>
