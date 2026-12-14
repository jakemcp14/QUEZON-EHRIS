app.controller('TrainingTitleController', function($scope,TrainingTitle,ResourcePeople,TrainingRecomendation,TrainingActivity) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.getTitle = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingTitle.query(options, function(e) {

      if (e.ok) {

        $scope.titles = e.data;

        $scope.conditionsPrintTitle = e.conditionsPrint;

        $scope.paginatorTitle = e.paginator;

        $scope.pagesTitle = paginator($scope.paginatorTitle, 5);

      }

    });

  }

  $scope.getResource = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ResourcePeople.query(options, function(e) {

      if (e.ok) {

        $scope.resource_person = e.data;

        $scope.conditionsPrintResource = e.conditionsPrint;

        $scope.paginatorResource = e.paginator;

        $scope.pagesResource = paginator($scope.paginatorResource, 5);

      }

    });

  }

  $scope.getProposal = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingRecomendation.query(options, function(e) {

      if (e.ok) {

        $scope.proposals = e.data;

        $scope.conditionsPrintProposal = e.conditionsPrint;

        $scope.paginatorProposal = e.paginator;

        $scope.pagesProposal = paginator($scope.paginatorProposal, 5);

      }

    });

  }

  $scope.getActivity = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingActivity.query(options, function(e) {

      if (e.ok) {

        $scope.activity = e.data;

        $scope.conditionsPrintActivity = e.conditionsPrint;

        $scope.paginatorActivity = e.paginator;

        $scope.pagesActivity = paginator($scope.paginatorActivity, 5);

      }

    });

  }

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    $scope.getTitle(options);

    $scope.getResource(options);

    $scope.getProposal(options);

    $scope.getActivity(options);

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

  $scope.printTitle = function(){

    date = "";
    
    if ($scope.conditionsPrintTitle !== '') {
    

      printTable(base + 'print/training_title?print=1' + $scope.conditionsPrintTitle);

    }else{

      printTable(base + 'print/training_title?print=1');

    }

  }

  $scope.printResource = function(){

    date = "";
    
    if ($scope.conditionsPrintResource !== '') {
    

      printTable(base + 'print/resource_people?print=1' + $scope.conditionsPrintResource);

    }else{

      printTable(base + 'print/resource_people?print=1');

    }

  }

  $scope.printProposal = function(){

    date = "";
    
    if ($scope.conditionsPrintProposal !== '') {
    

      printTable(base + 'print/training_recomendation?print=1' + $scope.conditionsPrintProposal);

    }else{

      printTable(base + 'print/training_recomendation?print=1');

    }

  }

  $scope.printActivity = function(){

    date = "";
    
    if ($scope.conditionsPrintActivity !== '') {
    

      printTable(base + 'print/training_activity?print=1' + $scope.conditionsPrintActivity);

    }else{

      printTable(base + 'print/training_activity?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        TrainingTitle.remove({ id: data.id }, function(e) {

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

  $scope.removeSponsor = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        ResourcePeople.remove({ id: data.id }, function(e) {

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

  $scope.removeProposal = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingRecomendation.remove({ id: data.id }, function(e) {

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

  $scope.removeActivity = function(data) {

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

app.controller('TrainingTitleAddController', function($scope, TrainingTitle, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingTitle : {

      date : $scope.today

    },

  };

  // Select.get({code: 'training-title-code'}, function(e) {

  //   $scope.data.TrainingTitle.code = e.data;

  // });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        TrainingTitle : {

          date : $scope.today

        },

      };

    }

  });

  $(document).ready(function() {

    $scope.data.TrainingTitle = localStorage.getItem('TrainingTitle') !== null ? JSON.parse(localStorage.getItem('TrainingTitle')) : {};

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("TrainingTitle",JSON.stringify($scope.data.TrainingTitle));

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      // Select.get({code: 'training-title-code'}, function(e) {

      //   $scope.data.TrainingTitle.code = e.data;

        TrainingTitle.save($scope.data, function(e) {

          if (e.ok) {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-title';

          } else {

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

app.controller('TrainingTitleViewController', function($scope, TrainingTitle, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    TrainingTitle.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.training_title +' ?', function(c) {

      if (c) {

        TrainingTitle.remove({ id: data.id }, function(e) {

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

 ;

});

app.controller('TrainingTitleEditController', function($scope, TrainingTitle, $routeParams) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingTitle : {

      date : $scope.today

    },

  };

  $scope.load = function() {

    TrainingTitle.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingTitle.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-title';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

}); 

