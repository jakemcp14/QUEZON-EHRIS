app.controller('PreliminaryEvaluationController', function($scope, PreliminaryEvaluation) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PreliminaryEvaluation.query(options, function(e) {

      if (e.ok) {

        $scope.applicants = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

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
    

      printTable(base + 'print/preliminary_evaluations?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/preliminary_evaluations?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        PreliminaryEvaliation.remove({ id: data.id }, function(e) {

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

app.controller('PreliminaryEvaluationAddController', function($scope, PreliminaryEvaluation,PublicationVacantPosition,WalkInApplicant,Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    PreliminaryEvaluation: {

      date : $scope.today

    },

    PreliminaryEvaluationApplicant : []

  };

  Select.get({code: 'pe-code'}, function(e) {

    $scope.data.PreliminaryEvaluation.reference = e.data;

  });

  Select.get({ code: 'vacant-position' }, function(e) {

    $scope.post_title = e.data;

  });

  Select.get({ code: 'applicants-list' }, function(e) {

    $scope.applicants = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        PreliminaryEvaluation: {

          date : $scope.today

        },

        PreliminaryEvaluationApplicant : []

      };

    }

  });

  $(document).ready(function() {

    $scope.data.PreliminaryEvaluation = localStorage.getItem('PreliminaryEvaluation') !== null ? JSON.parse(localStorage.getItem('PreliminaryEvaluation')) : {};

    $scope.data.PreliminaryEvaluationApplicant = localStorage.getItem('PreliminaryEvaluationApplicant') !== null ? JSON.parse(localStorage.getItem('PreliminaryEvaluationApplicant')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("PreliminaryEvaluation",JSON.stringify($scope.data.PreliminaryEvaluation));

    localStorage.setItem("PreliminaryEvaluationApplicant",JSON.stringify($scope.data.PreliminaryEvaluationApplicant));

  });

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title, function(i,val){

        if(val.id == id){

          PublicationVacantPosition.get({ id: id }, function(e) {

            $scope.data.PreliminaryEvaluation.education = e.data.PublicationVacantPosition.education;

            $scope.data.PreliminaryEvaluation.training = e.data.PublicationVacantPosition.training;

            $scope.data.PreliminaryEvaluation.experience = e.data.PublicationVacantPosition.experience;

            $scope.data.PreliminaryEvaluation.eligibility = e.data.PublicationVacantPosition.eligibility;

            $scope.data.PreliminaryEvaluation.item_num = e.data.PlantillaItem.item_num;

            $scope.data.PreliminaryEvaluation.position_name = e.data.PlantillaPosition.name;

            $scope.data.PreliminaryEvaluation.office_name = e.data.PlantillaOffice.name;

            $scope.data.PreliminaryEvaluation.salary_grade = e.data.PlantillaSalarySchedule.step;
 
          });

        }

      });

    }

  }

  $scope.addApplicant = function() {

    $('#applicant_form').validationEngine('attach');
    
    $scope.applicant = {};

    $('#add-applicant-modal').modal('show');

  }
  
  $scope.saveApplicant = function(data) {

    valid = $("#applicant_form").validationEngine('validate');

    if(valid){

      $scope.data.PreliminaryEvaluationApplicant.push(data);
      
      $('#add-applicant-modal').modal('hide');

    }

  }

  $scope.editApplicant = function(index,data) {

    $('#edit_applicant_form').validationEngine('attach');
    
    data.index = index;

    $scope.applicant = {

      index          : index,
      
      applicant_id   : data.applicant_id,
      
      applicant_name : data.applicant_name,
      
      reference      : data.reference,
  
      position_name  : data.position_name,

      email          : data.email,

      contact_number : data.contact_number,

      date           : data.date,

      education      : data.education,
  
      training       : data.training,

      experience     : data.experience,

      eligibility    : data.eligibility,

      mode_submission : data.mode_submission,

      qualification  : data.qualification,

      final          : data.final,

    };

    $('#edit-applicant-modal').modal('show');

  }
  
  $scope.updateApplicant = function(data) {

    valid = $("#edit_applicant_form").validationEngine('validate');

    if(valid){

      $scope.data.PreliminaryEvaluationApplicant[data.index] = data;
      
      $('#edit-applicant-modal').modal('hide');

    }

  }
  
  $scope.removeApplicant = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PreliminaryEvaluationApplicant.splice(index,1);

    }

  }

  $scope.getApplicant = function(id = null){

    if($scope.applicants.length > 0){

      $.each($scope.applicants, function(i,val){

        if(val.id == id){

          WalkInApplicant.get({ id: id }, function(e) {
            
            $scope.applicant.applicant_name = e.data.WalkInApplicant.full_name;
            
            $scope.applicant.reference = e.data.WalkInApplicant.reference;

            $scope.applicant.position_name = e.data.WalkInApplicant.position_name;

            $scope.applicant.email = e.data.WalkInApplicant.email;

            $scope.applicant.contact_number = e.data.WalkInApplicant.contact_number;

            $scope.applicant.date = e.data.WalkInApplicant.date;

            $scope.applicant.education = e.data.WalkInApplicant.education;

            $scope.applicant.training = e.data.WalkInApplicant.training;

            $scope.applicant.experience = e.data.WalkInApplicant.experience;

            $scope.applicant.eligibility = e.data.WalkInApplicant.eligibility;


          });

        }

      });

    }

  }

  $scope.btnStatus = 0;

  $scope.saveImages = function (files) {

    if(files !== undefined){

      if(files.length > 0){

        $scope.data.PreliminaryEvaliationImage.push({

          images  : $scope.files,

        });  

      }

    }

  } 

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({code: 'pe-code'}, function(e) {

        $scope.data.PreliminaryEvaluation.reference = e.data;

        PreliminaryEvaluation.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            localStorage.setItem("PreliminaryEvaluation",JSON.stringify({}));

            localStorage.setItem("PreliminaryEvaluationApplicant",JSON.stringify({}));

            window.location = '#/preliminary-evaluations';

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

app.controller('PreliminaryEvaluationViewController', function($scope, PreliminaryEvaluation, WalkInApplicationShortlist, $routeParams) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    PreliminaryEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PreliminaryEvaluation.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/preliminary-evaluations';

          }

        });

      }

    });

  }

});

app.controller('PreliminaryEvaluationEditController', function($scope, PreliminaryEvaluation,ApplicantImage,ApplicantRemoveImage,WalkInApplicant,Select,$routeParams) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PreliminaryEvaluation: {}

  };

  Select.get({ code: 'vacant-position' }, function(e) {

    $scope.post_title = e.data;

  });

  Select.get({ code: 'applicants-list' }, function(e) {

    $scope.applicants = e.data;

  });

  // load 

  $scope.load = function() {

    PreliminaryEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title, function(i,val){

        if(val.id == id){

          PublicationVacantPosition.get({ id: id }, function(e) {

            $scope.data.PreliminaryEvaluation.education = e.data.PublicationVacantPosition.education;

            $scope.data.PreliminaryEvaluation.training = e.data.PublicationVacantPosition.training;

            $scope.data.PreliminaryEvaluation.experience = e.data.PublicationVacantPosition.experience;

            $scope.data.PreliminaryEvaluation.eligibility = e.data.PublicationVacantPosition.eligibility;

            $scope.data.PreliminaryEvaluation.item_num = e.data.PlantillaItem.item_num;

            $scope.data.PreliminaryEvaluation.position_name = e.data.PlantillaPosition.name;

            $scope.data.PreliminaryEvaluation.office_name = e.data.PlantillaOffice.name;

            $scope.data.PreliminaryEvaluation.salary_grade = e.data.PlantillaSalarySchedule.step;
 
          });

        }

      });

    }

  }

  $scope.addApplicant = function() {

    $('#applicant_form').validationEngine('attach');
    
    $scope.applicant = {};

    $('#add-applicant-modal').modal('show');

  }
  
  $scope.saveApplicant = function(data) {

    valid = $("#applicant_form").validationEngine('validate');

    if(valid){

      $scope.data.PreliminaryEvaluationApplicant.push(data);
      
      $('#add-applicant-modal').modal('hide');

    }

  }

  $scope.editApplicant = function(index,data) {

    $('#edit_applicant_form').validationEngine('attach');
    
    data.index = index;

    $scope.applicant = {

      index          : index,
      
      applicant_id   : data.applicant_id,
      
      applicant_name : data.applicant_name,
      
      reference      : data.reference,
  
      position_name  : data.position_name,

      email          : data.email,

      contact_number : data.contact_number,

      date           : data.date,

      education      : data.education,
  
      training       : data.training,

      experience     : data.experience,

      eligibility    : data.eligibility,

      mode_submission : data.mode_submission,

      qualification  : data.qualification,

      final          : data.final,

    };

    $('#edit-applicant-modal').modal('show');

  }
  
  $scope.updateApplicant = function(data) {

    valid = $("#edit_applicant_form").validationEngine('validate');

    if(valid){

      $scope.data.PreliminaryEvaluationApplicant[data.index] = data;
      
      $('#edit-applicant-modal').modal('hide');

    }

  }
  
  $scope.removeApplicant = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PreliminaryEvaluationApplicant.splice(index,1);

    }

  }

  $scope.getApplicant = function(id = null){

    if($scope.applicants.length > 0){

      $.each($scope.applicants, function(i,val){

        if(val.id == id){

          WalkInApplicant.get({ id: id }, function(e) {
            
            $scope.applicant.applicant_name = e.data.WalkInApplicant.full_name;
            
            $scope.applicant.reference = e.data.WalkInApplicant.reference;

            $scope.applicant.position_name = e.data.WalkInApplicant.position_name;

            $scope.applicant.email = e.data.WalkInApplicant.email;

            $scope.applicant.contact_number = e.data.WalkInApplicant.contact_number;

            $scope.applicant.date = e.data.WalkInApplicant.date;

            $scope.applicant.education = e.data.WalkInApplicant.education;

            $scope.applicant.training = e.data.WalkInApplicant.training;

            $scope.applicant.experience = e.data.WalkInApplicant.experience;

            $scope.applicant.eligibility = e.data.WalkInApplicant.eligibility;


          });

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PreliminaryEvaluation.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/preliminary-evaluations';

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

