<!DOCTYPE html>
<html>
<head>
  <title>REPORT OF DAILY COLLECTION</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
    body {font-size:12px;background:gray;}
    .table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td
    {
      border-bottom: 0px solid #7E7E7E;
      border-top: 0px !important;
      font-size:12px !important;
    }
    th, td {
    padding: 1px;
    text-align: left;
    font-size:12px !important;
}
    table {border-collapse: separate !important; }
    td {border-bottom: 0px solid;border-color:#7E7E7E;}
    .tdleft {border-bottom: 0px;}
    #photo {
      position: absolute;
      /*border: 1px solid black;*/
      top:0px;
      z-index:1000;
      right:0px;
      font-size:12px !important;
    }
    
    page[size="Legal"] {
      background: white;
      width: 10in;
      height: 14in;
      display: block;
      margin: 0 auto;
      box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
    }

  </style>
</head>
<body>
<page size="Legal">

   <table align="center" width="90%" border="1">
    <thead>
      <tr class="text-center">
        <td class="text-center" style="height: 100px" colspan="4">
          <span><strong style="font-size: 17px">REPORT OF DAILY COLLECTION</strong></span><br>
          <span><strong style="font-size: 15px">BPLO - Porac Pampanga</strong></span><br>
          <span><strong><u><?php echo $response['myDate'] ?></u></strong></span><br>
        </td>
      </tr>
      <tr>
        <th style="font-size: 15px !important">A. COLLECTION<br>Official Receipt No.<br>(From to)</th>
        <th class="text-center" style="width: 35%;font-size: 15px !important">PAYOR</th>
        <th class="text-center" style="font-size: 15px !important">PARTICULARS</th>
        <th class="text-center" style="font-size: 15px !important">AMOUNT</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($response['data'])){?>
        <?php foreach($response['data'] as $key => $datas): ?>
          <tr>
            <td class="text-center uppercase"><?php echo $datas['or'] ?></td>
            <td class="text-left uppercase"><?php echo $datas['payor'] ?></td>
            <!-- <td class="text-left uppercase">BUSINESS PERMIT</td> -->
             <td class="text-center">
            <!-- <td class="text-right uppercase"><?php echo fnumber($datas['amount'],2) ?></td> -->
            <?php foreach ($datas['sub'] as $keys => $value) { ?>
           
              
              <?php echo $value['Account']['name']; ?>
              <br>
            <?php  } ?>
             </td>
             <td class="text-right">
            <?php foreach ($datas['sub'] as $keys => $value) { ?>
           
              <?php echo fnumber($value['CollectionSub']['amount'],2); ?>
               <br>
            <?php  } ?>
            </td>
          </tr>
        <?php endforeach ?>
      <?php } ?>
    </tbody>
    <tbody>
      <tr>
        <th class="text-right" colspan="3">Total</th>
        <th class="text-right"><?php echo fnumber($response['total'],2) ?></th>
      </tr>
    </tbody>
    <tfoot>
      <tr style="height: 100px">
        <th colspan="2">PREPARED BY<br><br><br><br><br><br><?php echo $userName ?>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<u><?php echo $response['date_pure'] ?></u><br>Name and Signature&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Date</th>
        <th colspan="2">CERTIFICATION<br>I hereby certify that the foregoing report if collections and deposits<br>and accountability for accountable form is true and correct.<br>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<u>P&emsp;&emsp;&emsp;<?php echo fnumber($response['total'],2) ?></u><br>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Amount<br>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<u><?php echo $response['date_pure'] ?></u><br>LRCO I&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Date</th>
      </tr>
    </tfoot>
  </table> 
   <br><br>
   
</page>
  
</body>
</html>    
    