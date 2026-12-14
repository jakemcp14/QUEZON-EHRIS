<?php if (hasAccess('training calendar build-up/index', $currentUser)): ?>
<meta charset='utf-8' />

<link href='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.css' rel='stylesheet' />

<link href='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.print.css' rel='stylesheet' media='print' />

<script src='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/lib/moment.min.js'></script>

<script src='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.min.js'></script>

<script>

var today = new Date();

var dd = today.getDate();

var mm = today.getMonth() + 1; //January is 0!

var yyyy = today.getFullYear();

if(dd<10) {

  dd = '0' + dd;

} 

if(mm < 10) {

  mm = '0' + mm

} 

today = yyyy+'/'+mm+'/'+dd;
    
$(document).ready(function() {

  $('#calendar').fullCalendar({

    header: {

    left: 'prev,next today',

    center: 'title',

    right: 'month,basicWeek,basicDay',

  },
  
  eventMouseover: function(calEvent, jsEvent) {

    var tooltip = '<div class="tooltipevent" style="width:100px;background:#ccc;position:absolute;z-index:10001;">' 

    + calEvent.title + '</div>';

      $("body").append(tooltip);

      $(this).mouseover(function(e) {

        $(this).css('z-index', 10000);

        $('.tooltipevent').fadeIn('500');

        $('.tooltipevent').fadeTo('10', 1.9);

      }).mousemove(function(e) {

        $('.tooltipevent').css('top', e.pageY + 10);

        $('.tooltipevent').css('left', e.pageX + 20);

      }); 

    },

    eventMouseout: function(calEvent, jsEvent) {

      $(this).css('z-index', 8);

      $('.tooltipevent').remove();

    },

    defaultDate: today,

    editable: true,

    eventLimit: true, 

    events: api + "select?code=schedule-trainings",

    eventClick: function(event) {

      if (event.url) {

        window.open(event.url, "_blank");

        return false;

      }

    }

  });

});

</script>

<style>

  #calendar {
    max-width: 80%;
    margin: 0 auto;
    margin-top: 20px !important;

  }
  .btn.btn-default.red {
      background-color: red;
  }
  .btn.btn-default.green {
      background-color: green;
  }
  .btn.btn-default.orange {
      background-color: #3A87AD;
  }
  .btn.btn-default.blue {
      background-color: blue;
  }

</style>

<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CALENDAR </div>
  <div class="panel-body">
    <div class="row"> 
      <div class="col-md-12 ">
        <div class="btn-group btn-group-sm pull-left">
          <?php if (hasAccess('training recomendations/index', $currentUser) || hasAccess('training calendar build-up/add', $currentUser)): ?>
          <a href="#/training-recomendation/add" class="btn btn-primary btn-sm btn-min"> ADD TRAINING </a>
          <?php endif ?>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div id="calendar">
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>