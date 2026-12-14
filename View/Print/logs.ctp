<!DOCTYPE html>
<html>
    <head>
        <title> LOGS REPORT</title>
        <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    </head>
    <body ng-app="ehrms" style="background-color:white">

        <div class="row">

            <div class="row">

                <div class="col-md-12">
                <table style="width: 35%;float: left;">
                  <tr>
                    <th class="text-right">
                      <img src="/webroot/assets/img/logo.png" style="width: 30%">
                    </th>
                  </tr>

                </table>
                <table style="width: 40%;">
                  <tr>
                    <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
                  </tr>
                  <tr>
                    <th class="text-center"><?php echo 'CDA Registration No. ' .$this->Global->Settings('cda_registration_no') ?></th>
                  </tr>
                  <tr >
                    <th class="text-center">Address: <?php echo $this->Global->Settings('address') ?></th>
                  </tr>
                  <tr >
                    <th class="text-center">E-mail: <?php echo $this->Global->Settings('email') ?></th>
                  </tr>
                  <tr >
                    <th class="text-center"><?php echo 'Telephone No:' . $this->Global->Settings('telephone') ?></th>
                  </tr>
                   <tr >
                    <th class="text-center"><br><strong><u>LOGS REPORT</u></strong></th>
                  </tr>
                  <tr >
                    <th class="text-center"><sub><i><?php echo $filters ?></i></sub></th>
                  </tr>
                </table>
                <table style="width: 35%;float: right;">

                </table>
              </div>
            <!-- <div class="text-center uppercase" style="">
                <strong>LOGS REPORT</strong>
                <br>
                <sub><i><?php echo $filters?></i></sub>
            </div> -->
            <div class="main col-md-12">
              <div class="col-md-12">
              <table class="table table-bordered center">
                  <thead>
                    <tr class="bg-info">
                      <th class="w30px">#</th>
                      <th class="text-center">DATE & TIME</th>
                      <th class="text-center">FULL NAME</th>
                      <th class="text-center">ACTION</th>
                      <th class="text-center">REF. NO</th>
                      <th class="text-center">DESCRIPTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $ctr=0;foreach($logs as $log): ?>
                    <tr>
                      <td><?php echo $ctr += 1;?></td>
                      <td class="uppercase text-center"><?php echo fdate($log['created'],'M d,Y h:i A') ?></td>
                      <td class="text-center uppercase"><?php echo $log['user'] ?></td>
                      <td class="text-center uppercase"><?php echo $log['action'] ?></td>
                      <td class="text-center uppercase"><?php echo $log['code'] ?></td>
                      <td class="text-center uppercase"><?php echo $log['description'] ?></td>
                    </tr>
                    <?php endforeach ?>
                  </tbody>
                </table>
              </div>
            </div>
        </div>
    </body>
</html>
