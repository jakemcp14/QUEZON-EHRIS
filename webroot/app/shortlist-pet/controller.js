app.controller('ShortlistPetController', function($scope, ShortlistPet) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    ShortlistPet.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.passed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    ShortlistPet.query(options, function(e) {

      if (e.ok) {

        $scope.datasPassed = e.data;

        $scope.conditionsPrintPassed = e.conditionsPrint;

        // paginator

        $scope.paginatorPassed  = e.paginator;

        $scope.pagesPassed = paginator($scope.paginatorPassed, 5);

      }

    });

  }

  $scope.failed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    ShortlistPet.query(options, function(e) {

      if (e.ok) {

        $scope.datasFailed = e.data;

        $scope.conditionsPrintFailed = e.conditionsPrint;

        // paginator

        $scope.paginatorFailed  = e.paginator;

        $scope.pagesFailed = paginator($scope.paginatorFailed, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.passed(options);

    $scope.failed(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.searching = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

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
    
    if ($scope.conditionsPrintPending !== '') {
    

      printTable(base + 'print/shortlist_pet?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/shortlist_pet?print=1');

    }

  }

  $scope.print_pass = function(){

    date = "";
    
    if ($scope.conditionsPrintPassed !== '') {
    

      printTable(base + 'print/shortlist_pet?print=1' + $scope.conditionsPrintPassed);

    }else{

      printTable(base + 'print/shortlist_pet?print=1');

    }

  }

  $scope.print_fail = function(){

    date = "";
    
    if ($scope.conditionsPrintFailed !== '') {
    

      printTable(base + 'print/shortlist_pet?print=1' + $scope.conditionsPrintFailed);

    }else{

      printTable(base + 'print/shortlist_pet?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        ShortlistPet.remove({ id: data.id }, function(e) {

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

app.controller('ShortlistPetAddController', function($scope, ShortlistPet,PreliminaryEvaluation, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    ShortlistPet: {

      date : $scope.today

    },

  };

  Select.get({code: 'spet-code'}, function(e) {

    $scope.data.ShortlistPet.reference = e.data;

  });

  Select.get({code: 'preliminary-evaluation-data'}, function(e) {

    $scope.preliminaries = e.data;

  });

  $scope.getPe = function(id){

    $scope.applicants = [];

    if($scope.preliminaries.length > 0){

      $.each($scope.preliminaries, function(i,val){

        if(val.id == id){

          PreliminaryEvaluation.get({ id: id }, function(e) {
            
            $scope.data.ShortlistPet.pe_code = e.data.PreliminaryEvaluation.reference;

            if(e.data.PreliminaryEvaluationApplicant.length > 0){

              $.each(e.data.PreliminaryEvaluationApplicant, function(ii,vall){

                $scope.applicants.push({

                  id    : vall.id,

                  value : vall.reference + ' - ' + vall.applicant_name,

                  applicant_id  : vall.applicant_id,

                  name  : vall.applicant_name,

                });

              });

            }

          });

        }

      });

    }

  }

  $scope.getApplicant = function(id){

    if($scope.applicants.length > 0){

      $.each($scope.applicants, function(i,val){

        if(val.id == id){

          $scope.data.ShortlistPet.applicant_id = val.applicant_id;

          $scope.data.ShortlistPet.applicant_name = val.name;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({code: 'spet-code'}, function(e) {

        $scope.data.ShortlistPet.reference = e.data;

        ShortlistPet.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/shortlist-pet';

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

app.controller('ShortlistPetViewController', function($scope, ShortlistPet, ShortlistPetPass,ShortlistPetFailed, $routeParams) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    ShortlistPet.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.applicantImage = e.applicantImage;

    });

  }

  $scope.load();

  $scope.passed = function(data){

    bootbox.confirm('Are you sure you want to pass this applicant ' +  data.reference + '?', function(e){

      if(e) {

        ShortlistPetPass.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/shortlist-pet';

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.failed = function(data){

    bootbox.confirm('Are you sure you want to fail this applicant ' +  data.reference + '?', function(e){

      if(e) {

        ShortlistPetFailed.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/shortlist-pet';

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        ShortlistPet.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/shortlist-pet';

          }

        });

      }

    });

  }

});

app.controller('ShortlistPetEditController', function($scope, ShortlistPet,ApplicantImage,PreliminaryEvaluation,Select,$routeParams) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    ShortlistPet: {},

  };

  Select.get({code: 'preliminary-evaluation-data'}, function(e) {

    $scope.preliminaries = e.data;

  });

  // load 

  $scope.load = function() {

    ShortlistPet.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getPe($scope.data.ShortlistPet.pe_id);

    });

  }

  $scope.load();

  $scope.getPe = function(id){

    $scope.applicants = [];

    if($scope.preliminaries.length > 0){

      $.each($scope.preliminaries, function(i,val){

        if(val.id == id){

          PreliminaryEvaluation.get({ id: id }, function(e) {
            
            $scope.data.ShortlistPet.pe_code = e.data.PreliminaryEvaluation.reference;

            if(e.data.PreliminaryEvaluationApplicant.length > 0){

              $.each(e.data.PreliminaryEvaluationApplicant, function(ii,vall){

                $scope.applicants.push({

                  id    : vall.id,

                  value : vall.reference + ' - ' + vall.applicant_name,

                  applicant_id  : vall.applicant_id,

                  name  : vall.applicant_name,

                });

              });

            }

          });

        }

      });

    }

  }

  $scope.getApplicant = function(id){

    if($scope.applicants.length > 0){

      $.each($scope.applicants, function(i,val){

        if(val.id == id){

          $scope.data.ShortlistPet.applicant_id = val.applicant_id;

          $scope.data.ShortlistPet.applicant_name = val.name;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      ShortlistPet.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/shortlist-pet';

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

