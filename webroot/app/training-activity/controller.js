app.controller('TrainingActivityController', function($scope, TrainingActivity, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingActivity.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.load();

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({format: 'mm/dd/yyyy'});

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
  
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') { 
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');
    
    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/training_activity?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/training_activity?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingActivity.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

});

app.controller('TrainingActivityAddController', function($scope, TrainingActivity,TrainingRecomendation, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom  ',

  });

  $scope.data = {

    TrainingActivity: {

      date : $scope.today

    },

    TrainingActivitySub : []

  };

  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        TrainingActivity: {

          date : $scope.today

        },

        TrainingActivitySub : []

      };

    }

  });

  $(document).ready(function() {

    $scope.data.TrainingActivity = localStorage.getItem('TrainingActivity') !== null ? JSON.parse(localStorage.getItem('TrainingActivity')) : {};

    $scope.data.TrainingActivitySub = localStorage.getItem('TrainingActivitySub') !== null ? JSON.parse(localStorage.getItem('TrainingActivitySub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("TrainingActivity",JSON.stringify($scope.data.TrainingActivity));

    localStorage.setItem("TrainingActivitySub",JSON.stringify($scope.data.TrainingActivitySub));

  });

  $scope.getTraining = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingActivity.reference = e.data.TrainingRecomendation.reference;

      });

    }

  }

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.date_and_time = data.date +' '+ data.time;

      $scope.data.TrainingActivitySub.push(data);

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      date : data.date,

      time : data.time,

      learning : data.learning,

      session : data.session,

      topic : data.topic,

      methodology : data.methodology,

      resources : data.resources,

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.date_and_time = data.date +' '+ data.time;

      $scope.data.TrainingActivitySub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingActivitySub.splice(index,1);

    }

  }      

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {
      
      // Select.get({ code: 'training-activity-code' }, function(e) {

      //   $scope.data.TrainingActivity.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingActivity.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-title';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      // });

    }

  }

});

app.controller('TrainingActivityViewController', function($scope, TrainingActivity, $routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  TrainingActivitySubEployee : [];

  TrainingActivitySubProvider : [];

  // load 
  $scope.load = function() {

    TrainingActivity.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingActivity.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-title";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_activity_plan/' + $scope.id);

  }

});

app.controller('TrainingActivityEditController', function($scope, TrainingActivity,TrainingRecomendation, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingActivity: {

      date : $scope.today

    },

    TrainingActivitySub : []

  };

  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $scope.load = function() {

    TrainingActivity.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }
   
  $scope.load();

  $scope.getTraining = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingActivity.reference = e.data.TrainingRecomendation.reference;

      });

    }

  }

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.date_and_time = data.date +' '+ data.time;

      $scope.data.TrainingActivitySub.push(data);

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      date : data.date,

      time : data.time,

      learning : data.learning,

      session : data.session,

      topic : data.topic,

      methodology : data.methodology,

      resources : data.resources,

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.date_and_time = data.date +' '+ data.time;

      $scope.data.TrainingActivitySub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingActivitySub.splice(index,1);

    }

  }      

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingActivity.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-title';

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });  

    }
    
  }

}); 