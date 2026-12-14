app.controller('PlantillaOfiiceController', function($scope, PlantillaOffice) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  // load data
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaOffice.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaoffice = e.data;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  //search

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

      $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
     
      $scope.load({
     
        date: $scope.dateToday
     
      });
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
    
      $scope.load({
    
        date: $scope.dateToday
    
      });
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({
      
        startDate: $scope.startDate,
      
        endDate: $scope.endDate
      
      });
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({
    
        startDate: $scope.startDate,
    
        endDate: $scope.endDate
    
      });
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

      $scope.load({
       
        startDate: $scope.startDate,
       
        endDate: $scope.endDate
      
      });
    
    }

    $('#advance-search-modal').modal('hide');
  
  }

  $scope.print = function(){

    date = "";
    
    if ($scope.advanceSearch) {

      if ($scope.search.filterBy == 'today') {

        date = '&date='+ $scope.dateToday;

      } else if ($scope.search.filterBy == 'date') {

        date = '&date='+ $scope.dateToday;

      } else if ($scope.search.filterBy == 'month') {

        date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        date = '&startDate='+ $scope.search.startDate +'&endDate='+$scope.search.endDate;

      }

    }
    
    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== ''){

      printTable(base + 'print/plantilla_office?search=' + $scope.strSearch + date);

    }else{

      printTable(base + 'print/plantilla_office?print=1' + date);

    }

  }


  $scope.load();


  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.strSearch = '';

    $scope.load();

  }
    
  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaOffice.remove({ id: data.id }, function(e) {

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

});

app.controller('PlantillaOfficeAddController', function($scope, PlantillaOffice, Select) {

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  $scope.searchApprover = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selectedApprover = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataApprover = function(id) {

    $scope.data.PlantillaOffice.approver_id = $scope.employee.id;

    $scope.data.PlantillaOffice.approver = $scope.employee.name;

  }

  $scope.searchConfirmee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedConfirmee = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataConfirmee = function(id) {

    $scope.data.PlantillaOffice.confirmee_id = $scope.employee.id;

    $scope.data.PlantillaOffice.confirmee = $scope.employee.name;

  }

  $scope.searchCertify = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee2-modal").modal('show');

    });

  }

  $scope.selectedCertify = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCertify = function(id) {

    $scope.data.PlantillaOffice.certify_id = $scope.employee.id;

    $scope.data.PlantillaOffice.certify = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      PlantillaOffice.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/partitions';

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

app.controller('PlantillaOfficeViewController', function($scope, $routeParams, DeleteSelected, PlantillaOffice, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    PlantillaOffice.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      // console.log($scope.data);  
    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PlantillaOffice.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/partitions";

          }

        });

      }

    });

  } 

});

app.controller('PlantillaOfficeEditController', function($scope, $routeParams, PlantillaOffice, Select) {

  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    PlantillaOffice.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.PlantillaOffice.date = e.data.PlantillaOffice.date;

      $scope.data.PlantillaOffice.time = e.data.PlantillaOffice.time;

    });

  }

  $scope.load();

  $scope.searchCertify = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee2-modal").modal('show');

    });

  }

  $scope.selectedCertify = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCertify = function(id) {

    $scope.data.PlantillaOffice.certify_id = $scope.employee.id;

    $scope.data.PlantillaOffice.certify = $scope.employee.name;

  }


  $scope.searchApprover = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selectedApprover = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataApprover = function(id) {

    $scope.data.PlantillaOffice.approver_id = $scope.employee.id;

    $scope.data.PlantillaOffice.approver = $scope.employee.name;

  }

  $scope.searchConfirmee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedConfirmee = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataConfirmee = function(id) {

    $scope.data.PlantillaOffice.confirmee_id = $scope.employee.id;

    $scope.data.PlantillaOffice.confirmee = $scope.employee.name;

  }
  
  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      PlantillaOffice.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/partitions';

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
