app.controller('JobDescriptionController', function($scope, JobDescription,Select){

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'plantilla-positions-jd'}, function(e) {

    $scope.positions = e.data;

  });  

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.offices = e.data;

  }); 

  // load business

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    JobDescription.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.office_id = null;

    $scope.position_id = null;

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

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

    $scope.office_id = null;

    $scope.position_id = null;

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

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate,

      office_id : $scope.office_id,

      position_id : $scope.position_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/job_descriptions?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/job_descriptions?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        JobDescription.remove({ id: data.id }, function(e) {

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
  
app.controller('JobDescriptionAddController', function($scope, JobDescription,Select){

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    JobDescription : {

      date : $scope.today

    },

    JobDescriptionSub : []

  }

  Select.get({code: 'jd-code'}, function(e) {

    $scope.data.JobDescription.reference = e.data;

  }); 

  Select.get({code: 'plantilla-positions-jd'}, function(e) {

    $scope.positions = e.data;

  });  

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.offices = e.data;

  });  

  $scope.$on("fileSelected", function(event, args) {

    $scope.$apply(function() {

      $scope.data.JobDescription.image = args;

    });

  });

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      $scope.data.JobDescriptionSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.JobDescriptionSub[data.index] = data;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.JobDescriptionSub.splice(index,1);

  }

  $scope.save = function(){

    valid = $("#form").validationEngine('validate');

    if(valid){

      Select.get({code: 'jd-code'}, function(e) {

        $scope.data.JobDescription.reference = e.data;

        $('#save').attr('disabled', true);

        JobDescription.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/job-descriptions';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      });

    }

  }

});

app.controller('JobDescriptionEditController', function($scope, $routeParams, JobDescription,Select){

  $("#form").validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    JobDescription : {}

  }

  Select.get({code: 'plantilla-positions-jd'}, function(e) {

    $scope.positions = e.data;

  });  

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.offices = e.data;

  });   

  // load 

  $scope.load = function() {

    JobDescription.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getUnit($scope.data.JobDescription.type);

    });

  }

  $scope.load();

  $scope.$on("fileSelected", function(event, args) {

    $scope.$apply(function() {

      $scope.data.JobDescription.image = args;

    });

  });

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      $scope.data.JobDescriptionSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.JobDescriptionSub[data.index] = data;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.JobDescriptionSub.splice(index,1);

  }

  $scope.save = function(){

    valid = $("#form").validationEngine('validate');

    if(valid){

      $('#save').attr('disabled', true);

      JobDescription.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/job-descriptions';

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

app.controller('JobDescriptionViewController', function($scope, $routeParams, JobDescription){

  $("#form").validationEngine('attach');

  $scope.id = $routeParams.id;
  // load 

  $scope.load = function() {

    JobDescription.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        JobDescription.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/job-descriptions";

          }

        });

      }

    });

  } 

});