app.controller('ApprovalApplicantController', function($scope, ApprovalApplicant, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ApprovalApplicant.query(options, function(e) {

      if (e.ok) {

        $scope.applicants = e.data;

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
    

      printTable(base + 'print/approved_applicants?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/approved_applicants?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        ApprovalApplicant.remove({ id: data.id }, function(e) {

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

app.controller('ApprovalApplicantAddController', function($scope, ApprovalApplicant,WalkInApplicant,OnlineJobApplicant, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    ApprovalApplicant: {

      date : $scope.today

    },

    ApprovalApplicantSub : []

  };

  Select.get({ code: 'approval-applicant-code' }, function(e) {

    $scope.data.ApprovalApplicant.reference = e.data;

  });

  Select.get({ code: 'approval-applicant-walk' }, function(e) {

    $scope.walk_applicants = e.data;

  });

  Select.get({ code: 'approval-applicant-online' }, function(e) {

    $scope.online_applicants = e.data;

  });

  $scope.clearData = function(){

    $scope.data.ApprovalApplicant.applicant_id = undefined;

  }

  $scope.getWalk = function(id){

    if(id !== undefined && id !== ""){

      WalkInApplicant.get({ id: id }, function(e) {

        $scope.data.ApprovalApplicant.position = e.data.WalkInApplicant.position_name;

        $scope.data.WalkInApplicant = e.data.WalkInApplicant;

        $scope.data.WalkInApplicantPds = e.data.WalkInApplicantPds;

        $scope.data.WalkInApplicantEmployer = e.data.WalkInApplicantEmployer;

        $scope.data.WalkInApplicantLearning = e.data.WalkInApplicantLearning;

        $scope.data.WalkInApplicantService = e.data.WalkInApplicantService;

        $scope.applicantImage = e.applicantImage;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({ code: 'approval-applicant-code' }, function(e) {

        $scope.data.ApprovalApplicant.reference = e.data;

        ApprovalApplicant.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/approval-applicants';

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

app.controller('ApprovalApplicantViewController', function($scope, ApprovalApplicant,WalkInApplicant,OnlineJobApplicant, $routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  ApprovalApplicantSubEployee : [];

  ApprovalApplicantSubProvider : [];

  // load 
  $scope.load = function() {

    ApprovalApplicant.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      if($scope.data.ApprovalApplicant.type == 'WALK-IN APPLICANT'){

        $scope.getWalk($scope.data.ApprovalApplicant.applicant_id);

      }else{

        $scope.getOnline($scope.data.ApprovalApplicant.applicant_id);

      }

    });

  }

  

  $scope.getWalk = function(id){

    if(id !== undefined && id !== ""){

      WalkInApplicant.get({ id: id }, function(e) {

        $scope.data.WalkInApplicant = e.data.WalkInApplicant;

        $scope.data.WalkInApplicantPds = e.data.WalkInApplicantPds;

        $scope.data.WalkInApplicantEmployer = e.data.WalkInApplicantEmployer;

        $scope.applicantImage = e.applicantImage;

      });

    }

  }

  $scope.getOnline = function(id){

    if(id !== undefined && id !== ""){

      OnlineJobApplicant.get({ id: id }, function(e) {

        $scope.data.OnlineJobApplicant = e.data.OnlineJobApplicant;

        $scope.data.OnlineJobApplicantPds = e.data.OnlineJobApplicantPds;

        $scope.data.OnlineJobApplicantEmployer = e.data.OnlineJobApplicantEmployer;

        $scope.onlineImage = e.onlineImage;

      });

    }

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        ApprovalApplicant.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/approval-applicants";

          }

        });

      }

    });

  } 

});

app.controller('ApprovalApplicantEditController', function($scope, ApprovalApplicant,WalkInApplicant,OnlineJobApplicant, $routeParams, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    ApprovalApplicant: {

      date : $scope.today

    },

    ApprovalApplicantSub : []

  };

  Select.get({ code: 'approval-applicant-walk' }, function(e) {

    $scope.walk_applicants = e.data;

  });

  Select.get({ code: 'approval-applicant-online' }, function(e) {

    $scope.online_applicants = e.data;

  });

  // load 

  $scope.load = function() {

    ApprovalApplicant.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getWalk($scope.data.ApprovalApplicant.applicant_id);

    });

  }

  $scope.load();

  $scope.clearData = function(){

    $scope.data.ApprovalApplicant.applicant_id = undefined;

  }

  $scope.getWalk = function(id){

    if(id !== undefined && id !== ""){

      WalkInApplicant.get({ id: id }, function(e) {

        $scope.data.ApprovalApplicant.position = e.data.WalkInApplicant.position_name;

        $scope.data.WalkInApplicant = e.data.WalkInApplicant;

        $scope.data.WalkInApplicantPds = e.data.WalkInApplicantPds;

        $scope.data.WalkInApplicantEmployer = e.data.WalkInApplicantEmployer;

        $scope.data.WalkInApplicantLearning = e.data.WalkInApplicantLearning;

        $scope.data.WalkInApplicantService = e.data.WalkInApplicantService;

        $scope.applicantImage = e.applicantImage;

      });

    }

  }

  $scope.getOnline = function(id){

    if(id !== undefined && id !== ""){

      OnlineJobApplicant.get({ id: id }, function(e) {

        $scope.data.OnlineJobApplicant = e.data.OnlineJobApplicant;

        $scope.data.OnlineJobApplicantPds = e.data.OnlineJobApplicantPds;

        $scope.data.OnlineJobApplicantEmployer = e.data.OnlineJobApplicantEmployer;

        $scope.onlineImage = e.onlineImage;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      ApprovalApplicant.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/approval-applicants';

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