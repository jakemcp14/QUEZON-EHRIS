app.controller('NewsAndEventsController', function($scope, NewsAndEvents, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'tbl-categories' },function(e) {

    $scope.categories = e.data;

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    NewsAndEvents.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.recent = e.recent;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        category_id : $scope.category_id

      });

    }else{

      $scope.load({

        category_id : $scope.category_id

      });
    
    }

  }

  $scope.searchCategory = function(category_id) {

    category_id = typeof category_id !== 'undefined' ? category_id : '';

    $scope.category_id = category_id;

    if (category_id.length > 0){

      $scope.load({

        category_id : category_id,

        search : $scope.searchTxt

      });

    }else{

      $scope.load({

        search : $scope.searchTxt

      });
    
    }

  }
  

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        TypeOfAllowance.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.advanceSearch = false;

  $scope.calendarView = 'full';
  
  $scope.filter_calendar = function() {

    $('#filterCalendar').validationEngine('attach');
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.yearfilter').datepicker({

      format: "yyyy", 

      minViewMode: "years", 

      autoclose: true, 

      pickTime: false

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {

    valid = $("#filterCalendar").validationEngine('validate');

    if(valid){

      $scope.filter = false;
   
      $scope.advanceSearch = true;

      if (search.filterBy == 'annual') {
       
        Select.get({ code: 'get-year-calendar', year : $scope.search.year },function(e) {

          $scope.months = e.data;

          $scope.header = e.header;

        });

        $scope.year = $scope.search.year

        $scope.calendarView = 'annual';

      }else if (search.filterBy == 'full') {
      
        $scope.calendarView = 'full';

      }

      $('#advance-search-modal').modal('hide');

    }
  
  }

});

app.controller('TypeOfAllowanceAddController', function($scope, TypeOfAllowance, Select) {

 $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');


  $scope.save = function() {


    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      TypeOfAllowance.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/type-of-allowances';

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

app.controller('NewsAndEventsViewController', function($scope, $routeParams,Select, NewsAndEvents) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.data = {};

  Select.get({ code: 'tbl-categories' },function(e) {

    $scope.categories = e.data;

  });

  // load 
  $scope.load = function() {

    NewsAndEvents.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.recent = e.recent;

      $scope.commentCount = e.commentCount;

      console.log(e.data);

    });

  }

  $scope.load();  


  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.Comment.postId = $scope.id;
      
      NewsAndEvents.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          $scope.load();

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

          $scope.load();

        }

      });

    }  

  }

});

app.controller('TypeOfAllowanceEditController', function($scope, $routeParams, TypeOfAllowance, Select) {
  
  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    TypeOfAllowance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

        TypeOfAllowance.update({id:$scope.id}, $scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/type-of-allowances';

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