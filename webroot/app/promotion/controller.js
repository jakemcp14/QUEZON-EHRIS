app.controller('PromotionController', function($scope, Promotion,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    Promotion.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionPrintPending = e.conditionPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    Promotion.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionPrintApproved = e.conditionPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    Promotion.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionPrintDisapproved = e.conditionPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.disapproved(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.searchTxt = '';

    $scope.load();

  }
 
  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        position_id : $scope.position_id,

        office_id   : $scope.office_id

      });

    }else{

      $scope.load({

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        position_id : $scope.position_id,

        office_id   : $scope.office_id

      });
    
    }

  }

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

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

      $scope.dateToday = Date.parse('today').toString('yyyy-MM-dd');

      $scope.today = Date.parse('today').toString('yyyy-MM-dd');


      $scope.dateToday = $scope.today;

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

    }else if (search.filterBy == 'custom') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate =  Date.parse(search.endDate).toString('yyyy-MM-dd');


    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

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
  
  // remove Leave

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code + '?', function(b) {

      if (b) {

        Promotion.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load({

              page: $scope.paginator.page,

              search: $scope.searchTxt

            });

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });
    
  }

  $scope.print = function(){

    if($scope.conditionPrintPending !== '' && $scope.conditionPrintPending !== null){

      printTable(base + 'print/promotion?print=1' + $scope.conditionPrintPending);

    }else{

      printTable(base + 'print/promotion?print=1');

    }

  } 

  $scope.printApproved = function(){

    if($scope.conditionPrintApproved !== '' && $scope.conditionPrintApproved !== null){

      printTable(base + 'print/promotion?print=1' + $scope.conditionPrintApproved);

    }else{

      printTable(base + 'print/promotion?print=1');

    }

  } 

  $scope.printDisapproved = function(){

    if($scope.conditionPrintDisapproved !== '' && $scope.conditionPrintDisapproved !== null){

      printTable(base + 'print/promotion?print=1' + $scope.conditionPrintDisapproved);

    }else{

      printTable(base + 'print/promotion?print=1');

    }

  } 

});

app.controller('PromotionAddController', function($scope, Promotion,Employee,PlantillaPosition, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    Promotion : {

      date_today : $scope.today

    }

  };

  Select.get({code: 'promotion-code'}, function(e) {

    $scope.data.Promotion.code = e.data;

  });

  Select.get({code: 'salary_grade'}, function(e) {

    $scope.salary_grade = e.data;

  });

  Select.get({ code: 'plantilla-positions' }, function(e) {

    $scope.post_title = e.data;

  });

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

    $scope.data.Promotion.employee_id = $scope.employee.id;

    $scope.data.Promotion.employeeNumber = $scope.employee.code;

    $scope.data.Promotion.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Promotion.employee_id }, function(response) {

      $scope.data.Promotion.office_id = response.data.Employee.officeId;

      $scope.data.Promotion.office_name = response.data.PlantillaOffice.name;

      $scope.data.Promotion.position_id = response.data.Employee.PlantillaPositionId;

      $scope.data.Promotion.position_name = response.data.PlantillaPosition.name;

      $scope.data.Promotion.item_number_id = response.data.PlantillaPosition.item_number_id;

      $scope.data.Promotion.item_number = response.data.PlantillaPosition.item_number;

      $scope.data.Promotion.employee_status = response.data.EmploymentStatus.name; 

      console.log(response.data.EmploymentStatus.name);

      if(response.data.EmploymentStatus.name == 'Regular'){

        Select.get({code: 'employee-plantilla-salary' , employee_id : $scope.employee.id }, function(e) {

          $scope.data.Promotion.salary_grade = e.data.salary_grade;

          $scope.data.Promotion.salary_grade_id = e.data.salary_grade_id;

          $scope.data.Promotion.step = e.data.step;

          $scope.data.Promotion.monthly_salary = e.data.monthly_salary;

          $scope.data.Promotion.authorized = e.data.authorized;

          $scope.data.Promotion.actual = e.data.actual;

        });

      }else{

        Select.get({code: 'employee-casual-salary' , employee_id : $scope.employee.id}, function(e) {

          $scope.data.Promotion.salary_grade = e.data.salary_grade;

          $scope.data.Promotion.salary_grade_id = e.data.salary_grade_id;

          $scope.data.Promotion.monthly_salary = e.data.monthly_salary;

        });

      }

    });

  }

  $scope.getSalary = function (){

    if($scope.salary_grade.length > 0){

      $.each($scope.salary_grade,function(i,value){

        if($scope.data.Promotion.new_salary_grade_id == value.id){

          $scope.data.Promotion.new_salary_grade = value.value;

          if($scope.data.Promotion.new_step == '1'){

            $scope.data.Promotion.new_monthly_salary = value.level1;

          }else if($scope.data.Promotion.new_step == '2'){

            $scope.data.Promotion.new_monthly_salary = value.level2;

          }else if($scope.data.Promotion.new_step == '3'){

            $scope.data.Promotion.new_monthly_salary = value.level3;

          }else if($scope.data.Promotion.new_step == '4'){

            $scope.data.Promotion.new_monthly_salary = value.level4;

          }else if($scope.data.Promotion.new_step == '5'){

            $scope.data.Promotion.new_monthly_salary = value.level5;

          }else if($scope.data.Promotion.new_step == '6'){

            $scope.data.Promotion.new_monthly_salary = value.level6;

          }else if($scope.data.Promotion.new_step == '7'){

            $scope.data.Promotion.new_monthly_salary = value.level7;

          }else if($scope.data.Promotion.new_step == '8'){

            $scope.data.Promotion.new_monthly_salary = value.level8;

          }

        }

      });

    }

  }

  $scope.getData = function(id = null){

    if(id !== null){

      PlantillaPosition.get({ id: id }, function(e) {

        position = e.data.PlantillaPosition;

        schedule = e.data.PlantillaSalarySchedule;

        $scope.data.Promotion.new_position_name = position.name;

        $scope.data.Promotion.new_item_number_id = position.item_number_id;

        $scope.data.Promotion.new_item_number = position.item_number;

        $scope.data.Promotion.new_salary_grade = e.data.PlantillaSalarySchedule.step;

        $scope.data.Promotion.new_salary_grade_id = position.salary_grade_id;

        $scope.data.Promotion.new_step = position.step;

        if(position.step == 1){

          $scope.data.Promotion.new_monthly_salary = schedule.level1;

        }else if(position.step == 2){

          $scope.data.Promotion.new_monthly_salary = schedule.level2;

        }else if(position.step == 3){

          $scope.data.Promotion.new_monthly_salary = schedule.level3;
          
        }else if(position.step == 4){

          $scope.data.Promotion.new_monthly_salary = schedule.level4;
          
        }else if(position.step == 5){

          $scope.data.Promotion.new_monthly_salary = schedule.level5;
          
        }else if(position.step == 6){

          $scope.data.Promotion.new_monthly_salary = schedule.level6;
          
        }else if(position.step == 7){

          $scope.data.Promotion.new_monthly_salary = schedule.level7;
          
        }else if(position.step == 8){

          $scope.data.Promotion.new_monthly_salary = schedule.level8;
          
        }

        $scope.data.Promotion.new_authorized = $scope.data.Promotion.new_monthly_salary * 12;

        $scope.data.Promotion.new_actual = $scope.data.Promotion.new_monthly_salary * 12;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.Promotion.employee_id == null || $scope.data.Promotion.employee_id == '' || $scope.data.Promotion.employee_id == undefined){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed',

      });

    }else if($scope.data.Promotion.new_position_id == null || $scope.data.Promotion.new_position_id == '' || $scope.data.Promotion.new_position_id == undefined){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select new position to proceed',

      });

    }else if (valid) {

      Select.get({code: 'promotion-code'}, function(e) {

        $scope.data.Promotion.code = e.data;
    
        Promotion.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/promotion';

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

app.controller('PromotionViewController', function($scope, Promotion, $routeParams, PromotionApprove,PromotionDisapprove) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.code + '?', function(e){

      if(e) {

        PromotionApprove.get({id:data.id}, function(e){

          if(e.response) $scope.load();

          $.gritter.add({

            title: 'Successful',

            text:  'Promotion has been approved.',

          });

          window.location = "#/promotion";

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.code + '?', function(e){

      if(e) {

        PromotionDisapprove.get({id:data.id}, function(e){

          if(e.response) $scope.load();

            $.gritter.add({

              title: 'Successful',

              text:  'Promotion has been disapproved.',

            });

            window.location = "#/promotion";

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/promotion_view/'+id);

  }
  
  $scope.load = function() {

    Promotion.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        Promotion.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/promotion";

          }

        });

      }

    });

  } 

 ;

});

app.controller('PromotionEditController', function($scope, Promotion,Employee, $routeParams,PlantillaPosition, Select) {

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    Promotion : {

      date_today : $scope.today

    }

  };

  Select.get({code: 'step_increments'}, function(e) {

    $scope.data.Promotion.code = e.data;

  });

  Select.get({code: 'salary_grade'}, function(e) {

    $scope.salary_grade = e.data;

  });

  Select.get({ code: 'plantilla-positions' }, function(e) {

    $scope.post_title = e.data;

  });
  
  $scope.load = function() {

    Promotion.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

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

    $scope.data.Promotion.employee_id = $scope.employee.id;

    $scope.data.Promotion.employeeNumber = $scope.employee.code;

    $scope.data.Promotion.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Promotion.employee_id }, function(response) {

      $scope.data.Promotion.office_id = response.data.Employee.officeId;

      $scope.data.Promotion.office_name = response.data.PlantillaOffice.name;

      $scope.data.Promotion.position_id = response.data.Employee.PlantillaPositionId;

      $scope.data.Promotion.position_name = response.data.PlantillaPosition.name;

      $scope.data.Promotion.item_number_id = response.data.PlantillaPosition.item_number_id;

      $scope.data.Promotion.item_number = response.data.PlantillaPosition.item_number;

      $scope.data.Promotion.employee_status = response.data.EmploymentStatus.name; 

      if(response.data.EmploymentStatus.name == 'Regular'){

        Select.get({code: 'employee-plantilla-salary' , employee_id : $scope.employee.id }, function(e) {

          $scope.data.Promotion.salary_grade = e.data.salary_grade;

          $scope.data.Promotion.salary_grade_id = e.data.salary_grade_id;

          $scope.data.Promotion.step = e.data.step;

          $scope.data.Promotion.monthly_salary = e.data.monthly_salary;

          $scope.data.Promotion.authorized = e.data.authorized;

          $scope.data.Promotion.actual = e.data.actual;

        });

      }else{

        Select.get({code: 'employee-casual-salary' , employee_id : $scope.employee.id}, function(e) {

          $scope.data.Promotion.salary_grade = e.data.salary_grade;

          $scope.data.Promotion.salary_grade_id = e.data.salary_grade_id;

          $scope.data.Promotion.monthly_salary = e.data.monthly_salary;

        });

      }

    });

  }

  $scope.getSalary = function (){

    if($scope.salary_grade.length > 0){

      $.each($scope.salary_grade,function(i,value){

        if($scope.data.Promotion.new_salary_grade_id == value.id){

          $scope.data.Promotion.new_salary_grade = value.value;

          if($scope.data.Promotion.new_step == '1'){

            $scope.data.Promotion.new_monthly_salary = value.level1;

          }else if($scope.data.Promotion.new_step == '2'){

            $scope.data.Promotion.new_monthly_salary = value.level2;

          }else if($scope.data.Promotion.new_step == '3'){

            $scope.data.Promotion.new_monthly_salary = value.level3;

          }else if($scope.data.Promotion.new_step == '4'){

            $scope.data.Promotion.new_monthly_salary = value.level4;

          }else if($scope.data.Promotion.new_step == '5'){

            $scope.data.Promotion.new_monthly_salary = value.level5;

          }else if($scope.data.Promotion.new_step == '6'){

            $scope.data.Promotion.new_monthly_salary = value.level6;

          }else if($scope.data.Promotion.new_step == '7'){

            $scope.data.Promotion.new_monthly_salary = value.level7;

          }else if($scope.data.Promotion.new_step == '8'){

            $scope.data.Promotion.new_monthly_salary = value.level8;

          }

        }

      });

    }

  }

  $scope.getData = function(id = null){

    if(id !== null){

      PlantillaPosition.get({ id: id }, function(e) {

        position = e.data.PlantillaPosition;

        schedule = e.data.PlantillaSalarySchedule;

        $scope.data.Promotion.new_position_name = position.name;

        $scope.data.Promotion.new_item_number_id = position.item_number_id;

        $scope.data.Promotion.new_item_number = position.item_number;

        $scope.data.Promotion.new_salary_grade = e.data.PlantillaSalarySchedule.step;

        $scope.data.Promotion.new_salary_grade_id = position.salary_grade_id;

        $scope.data.Promotion.new_step = position.step;

        if(position.step == 1){

          $scope.data.Promotion.new_monthly_salary = schedule.level1;

        }else if(position.step == 2){

          $scope.data.Promotion.new_monthly_salary = schedule.level2;

        }else if(position.step == 3){

          $scope.data.Promotion.new_monthly_salary = schedule.level3;
          
        }else if(position.step == 4){

          $scope.data.Promotion.new_monthly_salary = schedule.level4;
          
        }else if(position.step == 5){

          $scope.data.Promotion.new_monthly_salary = schedule.level5;
          
        }else if(position.step == 6){

          $scope.data.Promotion.new_monthly_salary = schedule.level6;
          
        }else if(position.step == 7){

          $scope.data.Promotion.new_monthly_salary = schedule.level7;
          
        }else if(position.step == 8){

          $scope.data.Promotion.new_monthly_salary = schedule.level8;
          
        }

        $scope.data.Promotion.new_authorized = $scope.data.Promotion.new_monthly_salary * 12;

        $scope.data.Promotion.new_actual = $scope.data.Promotion.new_monthly_salary * 12;

      });

    }

  }
 
  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if($scope.data.Promotion.employee_id == null || $scope.data.Promotion.employee_id == '' || $scope.data.Promotion.employee_id == undefined){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed',

      });

    }else if($scope.data.Promotion.new_position_id == null || $scope.data.Promotion.new_position_id == '' || $scope.data.Promotion.new_position_id == undefined){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select new position to proceed',

      });

    }else if (valid) {

      Promotion.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/promotion';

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
