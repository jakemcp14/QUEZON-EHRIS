app.controller('TrainingAttendanceController', function($scope, TrainingAttendance, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingAttendance.query(options, function(e) {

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
    

      printTable(base + 'print/training_attendance?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/training_attendance?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingAttendance.remove({ id: data.id }, function(e) {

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

app.controller('TrainingAttendanceAddController', function($scope, TrainingAttendance,TrainingRecomendation, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingAttendance: {

      date : $scope.today

    },

    TrainingAttendanceSub : [],

    TrainingNominationRequirement : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  Select.get({ code: 'training-nomination' },function(e){

    $scope.nominations = e.data;

  });

  $scope.getNomination = function(id){

    $scope.data.TrainingAttendanceSub = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.TrainingRecomendation = value.TrainingRecomendation;

          $scope.data.TrainingAttendance.reference = $scope.data.TrainingRecomendation.reference;
          
          $scope.data.TrainingNominationRequirement = value.TrainingNominationRequirement;
          
          $scope.data.Resource = value.TrainingRecomendation.Resource;
          
          $scope.data.TrainingTitle = value.TrainingRecomendation.TrainingTitle;

          $scope.data.TrainingRecomendationSubAdministrator = value.TrainingRecomendation.TrainingRecomendationSubAdministrator

          $scope.data.TrainingRecomendationSubSecretariat = value.TrainingRecomendation.TrainingRecomendationSubSecretariat

          $scope.data.TrainingAttendance.nominated_by_id = value.main.nominated_by_id;

          $scope.data.TrainingAttendance.nominated_by = value.main.nominated_by;

          $scope.data.TrainingAttendance.officeId = value.main.officeId;

          $scope.data.TrainingAttendance.venue = value.TrainingRecomendation.venue;

          $scope.data.TrainingAttendance.date_from = value.TrainingRecomendation.date_from;

          $scope.data.TrainingAttendance.date_to = value.TrainingRecomendation.date_to;

          $scope.data.TrainingAttendance.training_recommendation_id = value.TrainingRecomendation.id;
          
          $scope.data.TrainingAttendance.training_title = value.TrainingRecomendation.TrainingTitle.training_title;
          
          $scope.data.TrainingAttendance.resource_person = value.TrainingRecomendation.Resource.resource_person_name;
          
          $scope.data.TrainingAttendance.training_recommendation_id = value.TrainingRecomendation.id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.TrainingAttendanceSub.push({

                employee_id    : values.employee_id,

                employeeNumber : values.employeeNumber,

                employee_name  : values.employee_name,

                position       : values.position,

                approved_by_id : values.approved_by_id,

                disapproved_by_id : values.disapproved_by_id,

                status         : values.status,

                nomination_sub_id : values.id,

                attending      : values.attending,

                contact_no     : values.contact_no,

                email          : values.email,

                food           : values.food,

                images         : values.images

              });

            });

          }

        }

      });

    }

  }

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.TrainingAttendanceSub) {

      $scope.data.TrainingAttendanceSub[i].checked = bool;

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      // Select.get({ code: 'training-attendance-code' }, function(e) {

      //   $scope.data.TrainingAttendance.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingAttendance.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-attendance';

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

app.controller('TrainingAttendanceViewController', function($scope, TrainingAttendance,TrainingRecomendation, $routeParams,Select) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    TrainingAttendance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({ code: 'training-nomination',id : $scope.data.TrainingAttendance.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.TrainingAttendance.nomination_id);

      });

    });

  }

  $scope.load();
  
  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.TrainingRecomendation = value.TrainingRecomendation;
          
          $scope.data.TrainingNominationRequirement = value.TrainingNominationRequirement;
          
          $scope.data.Resource = value.TrainingRecomendation.Resource;
          
          $scope.data.TrainingTitle = value.TrainingRecomendation.TrainingTitle;

          $scope.data.TrainingRecomendationSubAdministrator = value.TrainingRecomendation.TrainingRecomendationSubAdministrator;

          $scope.data.TrainingRecomendationSubSecretariat = value.TrainingRecomendation.TrainingRecomendationSubSecretariat;

          console.log($scope.data.TrainingRecomendationSubAdministrator);

          console.log($scope.data.TrainingRecomendationSubSecretariat);

        }

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingAttendance.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-attendance";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_attendance/' + $scope.id);

  }

});

app.controller('TrainingAttendanceEditController', function($scope, TrainingAttendance,TrainingRecomendation, $routeParams, Select) {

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

    TrainingAttendance: {

      date : $scope.today

    },

    TrainingAttendanceSub : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  $scope.load = function() {

    TrainingAttendance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({ code: 'training-nomination',id : $scope.data.TrainingAttendance.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.TrainingAttendance.nomination_id);

      });

    });

  }

  $scope.load();
  
  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.TrainingRecomendation = value.TrainingRecomendation;

          $scope.data.TrainingAttendance.reference = $scope.data.TrainingRecomendation.reference;
          
          $scope.data.TrainingNominationRequirement = value.TrainingNominationRequirement;
          
          $scope.data.Resource = value.TrainingRecomendation.Resource;
          
          $scope.data.TrainingTitle = value.TrainingRecomendation.TrainingTitle;

          $scope.data.TrainingRecomendationSubAdministrator = value.TrainingRecomendation.TrainingRecomendationSubAdministrator;

          $scope.data.TrainingRecomendationSubSecretariat = value.TrainingRecomendation.TrainingRecomendationSubSecretariat;

          console.log($scope.data.TrainingRecomendationSubAdministrator);

          console.log($scope.data.TrainingRecomendationSubSecretariat);

        }

      });

    }

  }

  $scope.getNomination = function(id){

    $scope.data.TrainingAttendanceSub = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.TrainingRecomendation = value.TrainingRecomendation;
          
          $scope.data.TrainingNominationRequirement = value.TrainingNominationRequirement;
          
          $scope.data.Resource = value.TrainingRecomendation.Resource;
          
          $scope.data.TrainingTitle = value.TrainingRecomendation.TrainingTitle;

          $scope.data.TrainingRecomendationSubAdministrator = value.TrainingRecomendation.TrainingRecomendationSubAdministrator

          $scope.data.TrainingRecomendationSubSecretariat = value.TrainingRecomendation.TrainingRecomendationSubSecretariat

          $scope.data.TrainingAttendance.nominated_by_id = value.main.nominated_by_id;

          $scope.data.TrainingAttendance.nominated_by = value.main.nominated_by;

          $scope.data.TrainingAttendance.officeId = value.main.officeId;

          $scope.data.TrainingAttendance.venue = value.TrainingRecomendation.venue;

          $scope.data.TrainingAttendance.date_from = value.TrainingRecomendation.date_from;

          $scope.data.TrainingAttendance.date_to = value.TrainingRecomendation.date_to;

          $scope.data.TrainingAttendance.training_recommendation_id = value.TrainingRecomendation.id;
          
          $scope.data.TrainingAttendance.training_title = value.TrainingRecomendation.TrainingTitle.training_title;
          
          $scope.data.TrainingAttendance.resource_person = value.TrainingRecomendation.Resource.resource_person_name;
          
          $scope.data.TrainingAttendance.training_recommendation_id = value.TrainingRecomendation.id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.TrainingAttendanceSub.push({

                employee_id    : values.employee_id,

                employeeNumber : values.employeeNumber,

                employee_name  : values.employee_name,

                position       : values.position,

                approved_by_id : values.approved_by_id,

                disapproved_by_id : values.disapproved_by_id,

                status         : values.status,

                nomination_sub_id : values.id,

                attending      : values.attending,

                contact_no     : values.contact_no,

                email          : values.email,

                food           : values.food,

                images         : values.images

              });

            });

          }

        }

      });

    }

  }

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.TrainingAttendanceSub) {

      $scope.data.TrainingAttendanceSub[i].checked = bool;

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingAttendance.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-attendance';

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