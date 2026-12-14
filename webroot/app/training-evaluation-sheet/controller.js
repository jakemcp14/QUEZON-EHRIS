app.controller('TrainingEvaluationSheetController', function($scope, TrainingEvaluationSheet, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 'LTES';

    TrainingEvaluationSheet.query(options, function(e) {

      if (e.ok) {

        $scope.attendances = e.data;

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
    

      printTable(base + 'print/ltes?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/ltes?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingEvaluationSheet.remove({ id: data.id }, function(e) {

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

app.controller('TrainingEvaluationSheetAddController', function($scope, TrainingEvaluationSheet,TrainingAttendance, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingEvaluationSheet: {

      date : $scope.today

    },

    TrainingEvaluationSheetSub : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'training-evaluation-sheet-code' }, function(e) {

    $scope.data.TrainingEvaluationSheet.reference = e.data;

  });

  $scope.attendances = [];

  $scope.employees = [];

  $scope.getOffice = function(id){

    if(id !== undefined && id !== "" && id !== null){

      Select.get({ code: 'training-attendance-data',officeId : id }, function(e) {

        $scope.attendances = e.data;

      });

    }else{

      $scope.attendances = [];

    }

    $scope.employees = [];

    $scope.data.TrainingEvaluationSheet.training_attendance_id = null;

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.employee_id = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    $scope.data.TrainingEvaluationSheet.training = null;

    $scope.data.TrainingEvaluationSheet.duration = null;

    $scope.data.TrainingEvaluationSheet.venue = null;

    $scope.data.TrainingEvaluationSheet.sponsor = null;

  }

  $scope.getTrainingAttendance = function(id){

    $scope.data.TrainingEvaluationSheet.employee_id = null;

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    $scope.data.TrainingEvaluationSheet.training = null;

    $scope.data.TrainingEvaluationSheet.duration = null;

    $scope.data.TrainingEvaluationSheet.venue = null;

    $scope.data.TrainingEvaluationSheet.sponsor = null;

    if(id !== undefined && id !== ""){

      TrainingAttendance.get({ id: id }, function(e) {

        $scope.employees = e.data.TrainingAttendanceSub;

        $scope.data.TrainingEvaluationSheet.training = e.data.TrainingRecomendation.TrainingTitle.training_title;

        $scope.data.TrainingEvaluationSheet.duration = e.data.TrainingRecomendation.duration;

        $scope.data.TrainingEvaluationSheet.venue = e.data.TrainingRecomendation.venue;

        $scope.data.TrainingEvaluationSheet.date_from = e.data.TrainingRecomendation.date_from;

        $scope.data.TrainingEvaluationSheet.date_to = e.data.TrainingRecomendation.date_to;

        $scope.data.TrainingEvaluationSheet.sponsor = e.data.TrainingRecomendation.Resource.resource_person_name;

      });

    }else{

      $scope.employees = [];

    }

  }

  $scope.getEmployee = function(id){

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    if($scope.employees.length > 0){

      $.each($scope.employees,function(i,value){

        if(id == value.employee_id){

          $scope.data.TrainingEvaluationSheet.employee_name = value.employee_name;

          $scope.data.TrainingEvaluationSheet.position = value.Employee.PlantillaPosition.name;

          $scope.data.TrainingEvaluationSheet.division = value.Employee.PlantillaOffice.name;

        }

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

      $scope.data.TrainingEvaluationSheetSub.push(data);

      $('#add-record-modal').modal('hide');
    
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      requirements : data.requirements,

      evaluation : data.evaluation,

      proof : data.proof,

      details : data.details

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingEvaluationSheetSub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingEvaluationSheetSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'training-evaluation-sheet-code' }, function(e) {

        $scope.data.TrainingEvaluationSheet.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingEvaluationSheet.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-evaluation-sheet';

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

app.controller('TrainingEvaluationSheetViewController', function($scope, TrainingEvaluationSheet,TrainingAttendance, $routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    TrainingEvaluationSheet.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getRecommendation($scope.data.TrainingEvaluationSheet.training_recommendation_id);

    });

  }

  $scope.load();

  $scope.getRecommendation = function(id){

    if(id !== undefined && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingRecomendation = e.data.TrainingRecomendation;

        $scope.data.TrainingTitle = e.data.TrainingTitle;

        $scope.data.Resource = e.data.Resource;

        $scope.data.TrainingRecomendationSubAdministrator = e.data.TrainingRecomendationSubAdministrator;

        $scope.data.TrainingRecomendationSubSecretariat = e.data.TrainingRecomendationSubSecretariat;

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingEvaluationSheet.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-evaluation-sheet";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/ltes_form/' + $scope.id);

  }

});

app.controller('TrainingEvaluationSheetEditController', function($scope, TrainingEvaluationSheet,TrainingAttendance, $routeParams, Select) {

  $('#form').validationEngine('attach');

  modalMaxHeight();

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingEvaluationSheet: {

      date : $scope.today

    },

    TrainingEvaluationSheetSub : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.load = function() {

    TrainingEvaluationSheet.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      //load dropdowns

      Select.get({ code: 'training-attendance-data',officeId : $scope.data.TrainingEvaluationSheet.officeId }, function(e) {

        $scope.attendances = e.data;

      });

      TrainingAttendance.get({ id: $scope.data.TrainingEvaluationSheet.training_attendance_id }, function(e) {

        $scope.employees = e.data.TrainingAttendanceSub;

        $scope.data.TrainingEvaluationSheet.training = e.data.TrainingRecomendation.TrainingTitle.training_title;

        $scope.data.TrainingEvaluationSheet.duration = e.data.TrainingRecomendation.duration;

        $scope.data.TrainingEvaluationSheet.date_from = e.data.TrainingRecomendation.date_from;

        $scope.data.TrainingEvaluationSheet.date_to = e.data.TrainingRecomendation.date_to;

        $scope.data.TrainingEvaluationSheet.venue = e.data.TrainingRecomendation.venue;

        $scope.data.TrainingEvaluationSheet.sponsor = e.data.TrainingRecomendation.Resource.resource_person_name;

        if($scope.employees.length > 0){

          $.each($scope.employees,function(i,value){

            if(id == value.employee_id){

              $scope.data.TrainingEvaluationSheet.employee_name = value.employee_name;

              $scope.data.TrainingEvaluationSheet.position = value.Employee.PlantillaPosition.name;

              $scope.data.TrainingEvaluationSheet.division = value.Employee.PlantillaOffice.name;

            }

          });

        }

      });

    });

  }

  $scope.load();

  $scope.attendances = [];

  $scope.employees = [];

  $scope.getOffice = function(id){

    if(id !== undefined && id !== "" && id !== null){

      Select.get({ code: 'training-attendance-data',officeId : id }, function(e) {

        $scope.attendances = e.data;

      });

    }else{

      $scope.attendances = [];

    }

    $scope.employees = [];

    $scope.data.TrainingEvaluationSheet.training_attendance_id = null;

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.employee_id = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    $scope.data.TrainingEvaluationSheet.training = null;

    $scope.data.TrainingEvaluationSheet.duration = null;

    $scope.data.TrainingEvaluationSheet.venue = null;

    $scope.data.TrainingEvaluationSheet.sponsor = null;

  }

  $scope.getTrainingAttendance = function(id){

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.employee_id = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    $scope.data.TrainingEvaluationSheet.training = null;

    $scope.data.TrainingEvaluationSheet.duration = null;

    $scope.data.TrainingEvaluationSheet.venue = null;

    $scope.data.TrainingEvaluationSheet.sponsor = null;

    if(id !== undefined && id !== ""){

      TrainingAttendance.get({ id: id }, function(e) {

        $scope.employees = e.data.TrainingAttendanceSub;

        $scope.data.TrainingEvaluationSheet.training = e.data.TrainingRecomendation.TrainingTitle.training_title;

        $scope.data.TrainingEvaluationSheet.duration = e.data.TrainingRecomendation.duration;

        $scope.data.TrainingEvaluationSheet.venue = e.data.TrainingRecomendation.venue;

        $scope.data.TrainingEvaluationSheet.sponsor = e.data.TrainingRecomendation.Resource.resource_person_name;

      });

    }else{

      $scope.employees = [];

    }

  }

  $scope.getEmployee = function(id){

    $scope.data.TrainingEvaluationSheet.employee_name = null;

    $scope.data.TrainingEvaluationSheet.position = null;

    $scope.data.TrainingEvaluationSheet.division = null;

    if($scope.employees.length > 0){

      $.each($scope.employees,function(i,value){

        if(id == value.employee_id){

          $scope.data.TrainingEvaluationSheet.employee_name = value.employee_name;

          $scope.data.TrainingEvaluationSheet.position = value.Employee.PlantillaPosition.name;

          $scope.data.TrainingEvaluationSheet.division = value.Employee.PlantillaOffice.name;

        }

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

      $scope.data.TrainingEvaluationSheetSub.push(data);

      $('#add-record-modal').modal('hide');
    
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      requirements : data.requirements,

      evaluation : data.evaluation,

      proof : data.proof,

      details : data.details

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingEvaluationSheetSub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingEvaluationSheetSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingEvaluationSheet.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-evaluation-sheet';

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