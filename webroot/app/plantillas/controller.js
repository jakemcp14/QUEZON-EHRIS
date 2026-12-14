app.controller('PlantillasController', function($scope, Plantillas, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });
  
  // load data
  
  $scope.load = function(options) {
  
    options = typeof options !== 'undefined' ?  options : {};
  
    Plantillas.query(options, function(e) {
 
      if (e.ok) {
 
        $scope.plantillas = e.data;

        $scope.printCondition = e.printCondition;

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

  $scope.load();


  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.strSearch = '';

    $scope.office_id = null;

    $scope.load();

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

      // $scope.load({
     
      //   date: $scope.dateToday
     
      // });

     
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      // $scope.load({
  
      //   date: $scope.dateToday
    
      // });
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      // $scope.load({
      
      //   startDate: $scope.startDate,
      
      //   endDate: $scope.endDate
      
      // });

    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      // $scope.load({
      
      //   startDate: $scope.startDate,
      
      //   endDate: $scope.endDate
      
      // });
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

      // $scope.load({
      
      //   startDate: $scope.startDate,
      
      //   endDate: $scope.endDate
      
      // });

    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        Plantillas.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

            window.location = "#/plantillas";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    // date = "";
    
    // if ($scope.advanceSearch) {

    //   if ($scope.search.filterBy == 'today') {

    //     date = '&date='+ $scope.dateToday;

    //   } else if ($scope.search.filterBy == 'date') {

    //     date = '&date='+ $scope.dateToday;
       
    //   } else if ($scope.search.filterBy == 'month') {

    //     date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

    //   }else if ($scope.search.filterBy == 'this-month') {

    //     date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

    //   }else if ($scope.search.filterBy == 'custom-range') {

    //     date = '&startDate='+ $scope.search.startDate +'&endDate='+$scope.search.endDate;

    //   }

    // }
    
    // if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== ''){

    //   printTable(base + 'print/plantillas?search=' + $scope.strSearch + date);

    // }else{

    //   printTable(base + 'print/plantillas?print=1' + date);

    // }

    if ($scope.printCondition !== ''){

      printTable(base + 'print/plantillas?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/plantillas');

    }

  }

});

app.controller('PlantillasAddController', function($scope, Plantillas,Employee, Select) {

  $('.monthpicker').datepicker({

    format: "yyyy-MM", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Plantilla:{},

  };

  $('#form').validationEngine('attach');

  // get plantilla_office

  Select.query({code: 'plantilla_office'},function(e){

    $scope.plantillaoffice = e.data;

  });

  // get plantilla_division

  Select.query({code: 'plantilla_division'},function(e){

    $scope.plantilladivision = e.data;

  });

  // get plantilla_section

  Select.query({code: 'plantilla_section'},function(e){

    $scope.plantillasection = e.data;

  });

  // get plantilla_item

  Select.query({code: 'plantilla_item'},function(e){

    $scope.plantillaitem = e.data;

  });

  // get plantilla_item
  Select.query({code: 'post_title'},function(e){

    $scope.post_title = e.data;

  });

  Select.get({ code: 'plantillas' }, function(e) {
 
    $scope.data.Plantilla.reference = e.data;

  });

  Select.get({ code: 'employees' },function(e) {

    $scope.employees = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

      $scope.grade = e.data;

  });

  Select.get({ code: 'item_number' }, function(e) {

      $scope.item_no = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.position_name = val.value;

        }

      });

    }

  }

  $scope.getSalaryGradeCurrent = function(){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if($scope.data.Plantilla.PlantillaCurrentSalaryScheduleId == val.id){

          $scope.data.Plantilla.salary_current_grade = val.value;

          if($scope.data.Plantilla.new_step == '1'){

            $scope.data.Plantilla.monthly_amount1 = val.level1;

          }else if($scope.data.Plantilla.new_step == '2'){

            $scope.data.Plantilla.monthly_amount1 = val.level2;

          }else if($scope.data.Plantilla.new_step == '3'){

            $scope.data.Plantilla.monthly_amount1 = val.level3;

          }else if($scope.data.Plantilla.new_step == '4'){

            $scope.data.Plantilla.monthly_amount1 = val.level4;

          }else if($scope.data.Plantilla.new_step == '5'){

            $scope.data.Plantilla.monthly_amount1 = val.level5;

          }else if($scope.data.Plantilla.new_step == '6'){

            $scope.data.Plantilla.monthly_amount1 = val.level6;

          }else if($scope.data.Plantilla.new_step == '7'){

            $scope.data.Plantilla.monthly_amount1 = val.level7;

          }else if($scope.data.Plantilla.new_step == '8'){

            $scope.data.Plantilla.monthly_amount1 = val.level8;

          }

        }

      });

    }

  }

  $scope.getSalaryGradeBudget = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if($scope.data.Plantilla.PlantillaBudgetSalaryScheduleId == val.id){

          $scope.data.Plantilla.salary_budget_grade = val.value;

          if($scope.data.Plantilla.new_step1 == '1'){

            $scope.data.Plantilla.monthly_amount2 = val.level1;

          }else if($scope.data.Plantilla.new_step1 == '2'){

            $scope.data.Plantilla.monthly_amount2 = val.level2;

          }else if($scope.data.Plantilla.new_step1 == '3'){

            $scope.data.Plantilla.monthly_amount2 = val.level3;

          }else if($scope.data.Plantilla.new_step1 == '4'){

            $scope.data.Plantilla.monthly_amount2 = val.level4;

          }else if($scope.data.Plantilla.new_step1 == '5'){

            $scope.data.Plantilla.monthly_amount2 = val.level5;

          }else if($scope.data.Plantilla.new_step1 == '6'){

            $scope.data.Plantilla.monthly_amount2 = val.level6;

          }else if($scope.data.Plantilla.new_step1 == '7'){

            $scope.data.Plantilla.monthly_amount2 = val.level7;

          }else if($scope.data.Plantilla.new_step1 == '8'){

            $scope.data.Plantilla.monthly_amount2 = val.level8;

          }

        }

      });

    }

  }

  $scope.getItemOld = function(id){

    if($scope.item_no.length > 0){

      $.each($scope.item_no,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.item_old_number = val.value;

        }

      });

    }

  }

  $scope.getItemNew = function(id){

    if($scope.item_no.length > 0){

      $.each($scope.item_no,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.item_new_number = val.value;

        }

      });

    }

  }


  $scope.searchEmployee = function(options) {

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

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.Plantilla.employee_id = $scope.employee.id;

    $scope.data.Plantilla.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Plantilla.employee_id }, function(response) {

      $scope.data.Plantilla.PlantillaPositionId = response.data.Employee.PlantillaPositionId;

      $scope.getPosition($scope.data.Plantilla.PlantillaPositionId);

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'plantillas' }, function(e) {
     
        $scope.data.Plantilla.reference = e.data;

        $scope.data.Plantilla.amount1 = number_format($scope.data.Plantilla.amount1, 2, '.', '');

        $scope.data.Plantilla.amount2 = number_format($scope.data.Plantilla.amount2, 2, '.', '');

        $scope.data.Plantilla.monthly_amount1 = number_format($scope.data.Plantilla.monthly_amount1, 2, '.', '');

        $scope.data.Plantilla.monthly_amount2 = number_format($scope.data.Plantilla.monthly_amount2, 2, '.', '');

        $scope.data.Plantilla.increase = number_format($scope.data.Plantilla.increase, 2, '.', '');
      
        Plantillas.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/plantillas';

          } else {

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

app.controller('PlantillasViewController', function($scope, Plantillas, $routeParams, DeleteSelected, Select) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.data.Guest = [];

  // load 

  $scope.load = function() {

    Plantillas.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

       // console.log($scope.data);

    });

  }

  $scope.load();

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        Plantillas.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/plantillas";

          }
        });
      }
    });
  } 
;
});

app.controller('PlantillasEditController', function($scope, Plantillas, $routeParams,Employee, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {

    Plantilla:{}

  };

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.monthpicker').datepicker({

    format: "yyyy-MM", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  $("#form").validationEngine('attach');

  Select.query({code: 'plantilla_office'},function(e){

    $scope.plantillaoffice = e.data;

  });

    // get plantilla_division
  Select.query({code: 'plantilla_division'},function(e){

    $scope.plantilladivision = e.data;

  });

    // get plantilla_section
  Select.query({code: 'plantilla_section'},function(e){

    $scope.plantillasection = e.data;

  });

    // get plantilla_item
  Select.query({code: 'plantilla_item'},function(e){

    $scope.plantillaitem = e.data;

  });

    // get plantilla_item
  Select.query({code: 'post_title'},function(e){

    $scope.post_title = e.data;

  });

  Select.get({ code: 'employees' },function(e) {

    $scope.employees = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

    $scope.grade = e.data;

  });

  Select.get({ code: 'item_number' }, function(e) {

    $scope.item_no = e.data;

  });

  $scope.load = function() {

    Plantillas.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.position_name = val.value;

        }

      });

    }

  }

  $scope.getSalaryGradeCurrent = function(){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if($scope.data.Plantillas.PlantillaCurrentSalaryScheduleId == val.id){

          $scope.data.Plantillas.salary_current_grade = val.value;

          if($scope.data.Plantillas.new_step == '1'){

            $scope.data.Plantillas.monthly_amount1 = val.level1;

          }else if($scope.data.Plantillas.new_step == '2'){

            $scope.data.Plantillas.monthly_amount1 = val.level2;

          }else if($scope.data.Plantillas.new_step == '3'){

            $scope.data.Plantillas.monthly_amount1 = val.level3;

          }else if($scope.data.Plantillas.new_step == '4'){

            $scope.data.Plantillas.monthly_amount1 = val.level4;

          }else if($scope.data.Plantillas.new_step == '5'){

            $scope.data.Plantillas.monthly_amount1 = val.level5;

          }else if($scope.data.Plantillas.new_step == '6'){

            $scope.data.Plantillas.monthly_amount1 = val.level6;

          }else if($scope.data.Plantillas.new_step == '7'){

            $scope.data.Plantillas.monthly_amount1 = val.level7;

          }else if($scope.data.Plantillas.new_step == '8'){

            $scope.data.Plantillas.monthly_amount1 = val.level8;

          }

        }

      });

    }

  }

  $scope.getSalaryGradeBudget = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if($scope.data.Plantillas.PlantillaBudgetSalaryScheduleId == val.id){

          $scope.data.Plantillas.salary_budget_grade = val.value;

          if($scope.data.Plantillas.new_step1 == '1'){

            $scope.data.Plantillas.monthly_amount2 = val.level1;

          }else if($scope.data.Plantillas.new_step1 == '2'){

            $scope.data.Plantillas.monthly_amount2 = val.level2;

          }else if($scope.data.Plantillas.new_step1 == '3'){

            $scope.data.Plantillas.monthly_amount2 = val.level3;

          }else if($scope.data.Plantillas.new_step1 == '4'){

            $scope.data.Plantillas.monthly_amount2 = val.level4;

          }else if($scope.data.Plantillas.new_step1 == '5'){

            $scope.data.Plantillas.monthly_amount2 = val.level5;

          }else if($scope.data.Plantillas.new_step1 == '6'){

            $scope.data.Plantillas.monthly_amount2 = val.level6;

          }else if($scope.data.Plantillas.new_step1 == '7'){

            $scope.data.Plantillas.monthly_amount2 = val.level7;

          }else if($scope.data.Plantillas.new_step1 == '8'){

            $scope.data.Plantillas.monthly_amount2 = val.level8;

          }

        }

      });

    }

  }

  $scope.getSalaryGradeCurrent = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.salary_current_grade = val.value;

        }

      });

    }

  }

  $scope.getSalaryGradeBudget = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.salary_budget_grade = val.value;

        }

      });

    }

  }

  $scope.getItemOld = function(id){

    if($scope.item_no.length > 0){

      $.each($scope.item_no,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.item_old_number = val.value;

        }

      });

    }

  }

  $scope.getItemNew = function(id){

    if($scope.item_no.length > 0){

      $.each($scope.item_no,function(i,val){

        if(id == val.id){

          $scope.data.Plantilla.item_new_number = val.value;

        }

      });

    }

  }

  $scope.searchEmployee = function(options) {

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

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.Plantilla.employee_id = $scope.employee.id;

    $scope.data.Plantilla.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Plantilla.employee_id }, function(response) {

      $scope.data.Plantilla.PlantillaPositionId = response.data.Employee.PlantillaPositionId;

      $scope.getPosition($scope.data.Plantilla.PlantillaPositionId);

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.Plantilla.amount1 = number_format($scope.data.Plantilla.amount1, 2, '.', '');

      $scope.data.Plantilla.amount2 = number_format($scope.data.Plantilla.amount2, 2, '.', '');

      $scope.data.Plantilla.monthly_amount1 = number_format($scope.data.Plantilla.monthly_amount1, 2, '.', '');

      $scope.data.Plantilla.monthly_amount2 = number_format($scope.data.Plantilla.monthly_amount2, 2, '.', '');

      $scope.data.Plantilla.increase = number_format($scope.data.Plantilla.increase, 2, '.', '');

      Plantillas.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/plantillas';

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
