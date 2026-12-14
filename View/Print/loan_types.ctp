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
                    <th class="text-center"><br><strong><u>LOAN TYPES</u></strong></th>
                  </tr>
                </table>
                <table style="width: 35%;float: right;">

                </table>
              </div>

            <div class="main col-md-12">
                <div class="col-md-12">
                    <table class="table table-bordered center">
                        <thead>
                          <tr>
                            <th class="text-center w180px p-3 mb-2 bg-primary text-white">#</th>
                            <th class="text-center w180px p-3 mb-2 bg-primary text-white">LOAN TYPES</th>
                            <th class="text-center p-3 mb-2 bg-primary text-white">INTEREST PER MONTH</th>
                            <th class="text-center p-3 mb-2 bg-primary text-white">INTEREST PER ANNUM</th>
                            <th class="text-center p-3 mb-2 bg-primary text-white">DESCRIPTION</th>
                          </tr>
                        </thead>
                        <tbody>
                            <?php $ctr=0;foreach($loanTypes as $types): ?>
                            <tr>
                                <td><?php echo $ctr += 1;?></td>
                                <td class="uppercase text-center"><?php echo $types['name'] ?></td>
                                <td class="text-center uppercase"><?php echo $types['interest'] ?></td>
                                <td class="text-center uppercase"><?php echo $types['interest_annum'] ?></td>
                                <td class="text-center uppercase"><?php echo $types['description'] ?></td>
                            </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>
