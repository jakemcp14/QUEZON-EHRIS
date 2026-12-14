<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<!-- <script type="text/javascript">

var i = 0;

var inter = "<?php //echo '$newsize' ?>";
var Load = false;

function loading(){

  if (i == 0) {
    i = 1;
    var elem = document.getElementById("myBar");
    var width = 1;
    var id = setInterval(frame, inter);
    function frame() {
      if (width >= 100) {
        clearInterval(id);
        i = 0;
      } else {
        width++;
        elem.style.width = width + "%";

        if(width == 100)
        {
          
          Load = true;
          location.href = "https://www.cgmpc.ecms.com.ph/print/dividend_export?bool=" + Load;
          // Load = true;
        }
        
      }
    }
  }

  }

</script> -->

<style type="text/css">

  .content{

    display: none;

  }

  .preload{

    margin:0;
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
    text-align: center;
    font-size: 70px;
  }

  #member{
    font-size: 20px;
  }
  


/*.progress-bar {
width: calc(100% - 6px);
height: 5px;
background: #e0e0e0;
padding: 3px;
border-radius: 3px;
box-shadow: inset 0 1px 3px rgba(0, 0, 0, .2);
}

.progress-bar-fill {
display: block;
height: 5px;
background: #659cef;
border-radius: 3px;*/
/*transition: width 250ms ease-in-out;*/
/*transition: width 10s ease-in-out;*/
}


</style>

 <!-- <div class="preload">

    <img src="/webroot/assets/img/giphy.gif">
    <p id="text"></p>
    <p id='member'>EXPORTING INTEREST</p>

  </div> -->

  <!-- <div class = "content"> -->

<body style="border: 1px solid #ccc">

  <!-- <div class="progress-bar">
    <span class="progress-bar-fill" style="width: 0%" id="myBar"></span>
  </div> -->


 


  <?php $output='';?>
    <?php
      $output .='
        <table class="table" bordered="1">
          <tr>
            <th>#</th>
            <th style="mso-number-format:\@">ACCOUNT NO</th>
            <th class="col-md-3">MEMBER NAME</th>
            <th>AMOUNT</th>
            <th>MONTHLY INTEREST</th>
            <th>TOTAL INTEREST</th>
          </tr>

        ';
        $ctr = 1;
        foreach ($datas as $data) { 
          $output .='
            <tr>
              <td style="width: 100px; padding-left: 20px;">'.$ctr.'</td>
              <td style="mso-number-format:\@; width: 200px; padding-left: 50px;">'.$data['code'].'</td>
              <td style="width: 300px; padding-left: 50px;">'.($data['name'] != null ? $data['name'] : $data['lastName']).'</td>
              <td style="width: 100px; padding-left: 50px;">'.($data['amount'] <= 0 ? '0.00' : fnumber($data['amount'],2)).'</td>
              <td style="width: 250px; padding-left: 60px;">'.(1).'</td>
              <td style="width: 250px; padding-left: 60px;">'.fnumber($data['interest_amount'],2).'</td>
            </tr>

          ';
          
        
          $ctr +=1;
        }
        $output .='
            <tr>
              <td colspan = "2"><strong>TOTAL</strong><td>
              <td style="width: 250px; padding-left: 50px;"> '.fnumber($datas[count($datas) - 1]['last_balances'],2).'</td>
              <td></td>
              <td style="width: 250px; padding-left: 60px;">'.fnumber($datas[count($datas) - 1]['interest_balances'],2).'</td>
            </tr>

          ';

    $size = strlen($output);
    $newsize = $size / 100;

    $newsize = intval(($size / (20/8))/1000);

    // var_dump($size);

    // var_dump($newsize);
    // // sleep(10);

    // $load = "<script>document.writeln(Load);</script>";

      echo $output;
      // window.close();
      //echo "<script>this.close();</script>";
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=Interests.xls");

        // $output .= '</table>';
        // header("Content-Type: application/xls");
        // header("Content-Disposition:attachment;filename=Interests.xls");
        // echo $output;
  ?>
</body>

<!-- </div> -->
 <!-- <script type="text/javascript">

    var i = 0;

    var inter = "<?php //echo $newsize ?>";
    var Load = false;
    
      if (i == 0){
        i = 1;
        // var elem = document.getElementById("myBar");
        var width = 0;

        var id = setInterval(frame, inter);

        function frame() {

          if (width >= 100) {

            clearInterval(id);
            i = 0;
          } else {
            width++;
            document.getElementById("text").innerHTML = width + '%';
           
              if(width == 100)
              {
                $(".preload").fadeOut(5000, function(){
                $(".content").fadeIn(100);

                });

                Load = true;
                location.href = "https://www.cgmpc.ecms.com.ph/print/export_interest?type=1&lastDate=2019-07-05&firstDate=2019-07-01&lastsecondDate=2019-08-05&secondDate=2019-08-01&lastthirdDate=2019-09-05&thirdDate=2019-09-01&bool=" + Load;
              }
          }
        }
      }
  </script> -->
		