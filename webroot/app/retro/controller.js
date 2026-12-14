app.controller('RetroIndexController', function($scope, Retro, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load payroll
  
  $scope.load = function(options) {
   
    options = typeof options !== 'undefined' ?  options : {};
  
    Retro.query(options, function(e) {
    
      if (e.ok) {
     
        $scope.data = e.data;
     
        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        console.log(e)
     
        $scope.paginator  = e.paginator;
     
        $scope.pages = paginator($scope.paginator, 5);
    
      }
  
    });
 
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

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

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

  // remove employee

  $scope.remove = function(data) {
  
    bootbox.confirm('Are you sure you want to delete ' + data.code + '?', function(b) {

      if (b) {

        Retro.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load({

              page: $scope.paginator.page,

              search: $scope.searchTxt

            });

          }

        });

      }

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/retro?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/retro?print=1');

    }

  }

});

app.controller('RetroAddController', function($scope, $routeParams,Retro, Employee, Select) {

  $('#form').validationEngine('attach');
  
  $('.datepicker').datepicker({

    format : 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  })

  $('.monthpicker').datepicker({

    format: "yyyy-mm", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });



  $scope.data = {

    Retro : {}

  }


  Select.get({ code: "salary_grade" }, function (e) {

    $scope.grade = e.data;

  });


  Select.get({ code: "item_number" }, function (e) {

    $scope.items = e.data;

  });


    $scope.getSalaryGrade = function (id) {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, val) {
          if (id == val.id) {
            $scope.data.Retro.salary_grade = val.value;
          }
        });
      }
    };

    $scope.getSalary = function () {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, value) {
          if ($scope.data.Retro.past_salary_grade == value.id) {
            $scope.data.Retro.salary_grade = value.value;

            if ($scope.data.Retro.past_step == "1") {
              $scope.data.Retro.past_rate = value.level1 
              // $scope.data.Retro.authorized = value.level1 
            } else if ($scope.data.Retro.past_step == "2") {
              $scope.data.Retro.past_rate = value.level2 
              // $scope.data.Retro.authorized = value.level2 
            } else if ($scope.data.Retro.past_step == "3") {
              $scope.data.Retro.past_rate = value.level3 
              // $scope.data.Retro.authorized = value.level3 
            } else if ($scope.data.Retro.past_step == "4") {
              $scope.data.Retro.past_rate = value.level4 
              // $scope.data.Retro.authorized = value.level4 
            } else if ($scope.data.Retro.past_step == "5") {
              $scope.data.Retro.past_rate = value.level5 
              // $scope.data.Retro.authorized = value.level5 
            } else if ($scope.data.Retro.past_step == "6") {
              $scope.data.Retro.past_rate = value.level6 
              // $scope.data.Retro.authorized = value.level6 
            } else if ($scope.data.Retro.past_step == "7") {
              $scope.data.Retro.past_rate = value.level7 
              // $scope.data.Retro.authorized = value.level7 
            } else if ($scope.data.Retro.past_step == "8") {
              $scope.data.Retro.past_rate = value.level8 
              // $scope.data.Retro.authorized = value.level1 
            }

            // $scope.data.Retro.compensation = $scope.data.Retro.past_rate
          }
        });
      }else{
        $scope.data.Retro.compensation = 0;
      }
    };










  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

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


    $scope.data.Retro.employee_id = $scope.employee.id;

    $scope.data.Retro.employee_name = $scope.employee.name;

    $scope.data.Retro.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.employee.id }, function(response) {

      console.log(response);

      $scope.data.Retro.grade = response.data.PlantillaPersonnel.salary_grade
      
      $scope.data.Retro.step = response.data.PlantillaPersonnel.step
      
      $scope.data.Retro.current_rate = response.data.Employee.rate;
      
      // $scope.data.Retro.contact = response.data.Employee.contact_no; 

      $scope.data.Retro.position = response.data.PlantillaPosition.name;

      // $scope.data.Retro.designation = response.data.Employee.designation;

      $scope.clearData();

    });

  }

  $scope.clearData = function(){

    $scope.data.Retro.past_salary_grade = ""

    $scope.data.Retro.past_step = ""

    $scope.data.Retro.past_rate = ""

    $scope.data.Retro.promotion_date = ""

    $scope.data.Retro.date_until = ""

    $scope.data.Retro.compensation = ""

  }


  $scope.calculateCompensation = function(start, end){

      const startDate = parseDate(start); // Parse date

      const endDate = parseDate(end); // Parse date

      if(startDate != "" &&  endDate != ""){


        const startYear = startDate.getFullYear();
        const startMonth = startDate.getMonth();
        const endYear = endDate.getFullYear();
        const endMonth = endDate.getMonth();
      
        // Calculate month difference
        monthDifference = (endYear - startYear) * 12 + (endMonth - startMonth);

        

        console.log(Math.abs((monthDifference + 1) * ( $scope.data.Retro.current_rate - $scope.data.Retro.past_rate)))

        function convertToNumber(formattedString) {

        return Number(formattedString.replace(/,/g, ''));

        
      }

      $scope.data.Retro.compensation = Math.abs((monthDifference + 1) * ( $scope.data.Retro.current_rate - $scope.data.Retro.past_rate))


      // Convert formatted strings to numbers3

      $scope.data.Retro.current_rate = convertToNumber($scope.data.Retro.current_rate);

      $scope.data.Retro.past_rate = convertToNumber($scope.data.Retro.past_rate);

      


      }else{

        $scope.data.Retro.compensation = ""

      }


  }

  function parseDate(input) {
    // Expecting input format as YYYY-MM
    const [year, month] = input.split('-').map(Number); // Extract year and month
    return new Date(year, month - 1); // Create a Date object for the first day of the month
  }

  $scope.save = function(data) {

    valid = $("#form").validationEngine('validate');


    if (valid) {

      Retro.save($scope.data, function(e) {

        console.log(e)

        if (e.ok) {

          $.gritter.add({

            title : 'Successful!',

            text  :  'Retro has been save',

          });

          window.location = '#/retro'

        } else {

          $.gritter.add({

            title : 'Warning!',

            text  :  e.msg

          });
        }

    });

  }else {

    $.gritter.add({

      title: 'Warning!',

      text: 'Missing fields'

    });   



  }

  
    }
})

app.controller('RetroViewController', function($scope, $routeParams,Retro, PayrollRecord,RetroApprove, RetroDisapproved, Select) {

  $('#form').validationEngine('attach');

  // parameter

  $scope.id = $routeParams.id;

  // load project

  $scope.load = function() {

    Retro.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      console.log(e)

      $scope.data.Retro.promotion_date = $scope.data.Retro.promotion_date.substring(0, 7);

      $scope.data.Retro.date_until = $scope.data.Retro.date_until.substring(0, 7);

    });

  }

  $scope.load();

  $scope.approved = function(data){
    
    RetroApprove.save({id:$scope.id, data:data}, function(e){

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/retro';

          }

    })

  }

  $scope.disapproved = function(data){
    
    RetroDisapproved.save({id:$scope.id, data:data}, function(e){

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/retro';

          }

    })

  }



  // remove employee

  $scope.remove = function(data) {
  
    bootbox.confirm('Are you sure you want to delete ' + data.Retro.id + '?', function(b) {

      if (b) {

        Retro.remove({ id: data.Retro.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/retro';

          }

        });

      }

    });

  }

});

app.controller('RetroEditController', function($scope, $routeParams, Retro,Employee ,PayrollRecord,DailyTimeRecord, Select) {

  $('#form').validationEngine('attach');
  
  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format : 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  })
    
  $('.monthpicker').datepicker({

    format: "yyyy-mm", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');


  // get plantilla_office



  $scope.clearData = function(){

    $scope.data.Retro.past_salary_grade = ""

    $scope.data.Retro.past_step = ""

    $scope.data.Retro.past_rate = ""

    $scope.data.Retro.promotion_date = ""

    $scope.data.Retro.date_until = ""

    $scope.data.Retro.compensation = ""

  }


  $scope.load = function() {
 
    Retro.get({ id: $scope.id }, function(e) {

      pdate = new Date(e.data.Retro.promotion_date);
    
      // Extract the year and month, and format it
      pyear = pdate.getFullYear();
      pmonth = String(pdate.getMonth() + 1).padStart(2, '0');
      

      udate = new Date(e.data.Retro.date_until);
    
      // Extract the year and month, and format it
      uyear = pdate.getFullYear();
      umonth = String(udate.getMonth() + 1).padStart(2, '0');
 
      $scope.data = e.data;

      $scope.data.Retro.promotion_date =  `${pyear}-${pmonth}`;

      $scope.data.Retro.date_until	=  `${uyear}-${umonth}`;

      Employee.get({ id: e.data.Retro.employee_id }, function(response) {
      
        $scope.data.Retro.employee_id = e.data.Retro.employee_id;

        $scope.data.Retro.employee_name = response.data.Employee.full_name;

        $scope.data.Retro.position = response.data.PlantillaPosition.name;

        $scope.data.Retro.step = response.data.PlantillaPosition.step
      
        $scope.data.Retro.current_rate = response.data.Employee.rate;

        $scope.data.Retro.grade = response.data.PlantillaPersonnel.salary_grade




        // $scope.data.Retro.grade = response.data.PlantillaPosition.salary_grade_id
      

      
      // $scope.data.Retro.contact = response.data.Employee.contact_no; 

      // $scope.data.Retro.position = response.data.PlantillaPosition.name;
  
        // $scope.data.Retro.designation = response.data.Employee.designation;

        

  
      });
 

    });
 
  }

  $scope.deleteCredentials = function(){

    $scope.data = {};

  }
  
  $scope.load();

  $scope.calculateCompensation = function(start, end){

    const startDate = parseDate(start); // Parse date

    const endDate = parseDate(end); // Parse date

    if(startDate != "" &&  endDate != ""){


      const startYear = startDate.getFullYear();
      const startMonth = startDate.getMonth();
      const endYear = endDate.getFullYear();
      const endMonth = endDate.getMonth();
    
      // Calculate month difference
      monthDifference = (endYear - startYear) * 12 + (endMonth - startMonth);

      

      // console.log(Math.abs((monthDifference + 1) * ( $scope.data.Retro.current_rate - $scope.data.Retro.past_rate)))

      function convertToNumber(formattedString) {

        return Number(formattedString.replace(/,/g, ''));

      
      }

      $scope.data.Retro.compensation = Math.abs((monthDifference + 1) * ( $scope.data.Retro.current_rate - $scope.data.Retro.past_rate))


    // Convert formatted strings to numbers3

    $scope.data.Retro.current_rate = convertToNumber($scope.data.Retro.current_rate);

    $scope.data.Retro.past_rate = convertToNumber($scope.data.Retro.past_rate);



   
    console.log($scope.data.Retro.compensation )

    }else{

      $scope.data.Retro.compensation = ""

    }


}

Select.get({ code: "salary_grade" }, function (e) {

  $scope.grade = e.data;

});


Select.get({ code: "item_number" }, function (e) {

  $scope.items = e.data;

});


  $scope.getSalaryGrade = function (id) {
    if ($scope.grade.length > 0) {
      $.each($scope.grade, function (i, val) {
        if (id == val.id) {
          $scope.data.Retro.salary_grade = val.value;
        }
      });
    }
  };

  $scope.getSalary = function () {
    if ($scope.grade.length > 0) {
      $.each($scope.grade, function (i, value) {
        if ($scope.data.Retro.past_salary_grade == value.id) {
          $scope.data.Retro.salary_grade = value.value;

          if ($scope.data.Retro.past_step == "1") {
            $scope.data.Retro.past_rate = value.level1 
            // $scope.data.Retro.authorized = value.level1 
          } else if ($scope.data.Retro.past_step == "2") {
            $scope.data.Retro.past_rate = value.level2 
            // $scope.data.Retro.authorized = value.level2 
          } else if ($scope.data.Retro.past_step == "3") {
            $scope.data.Retro.past_rate = value.level3 
            // $scope.data.Retro.authorized = value.level3 
          } else if ($scope.data.Retro.past_step == "4") {
            $scope.data.Retro.past_rate = value.level4 
            // $scope.data.Retro.authorized = value.level4 
          } else if ($scope.data.Retro.past_step == "5") {
            $scope.data.Retro.past_rate = value.level5 
            // $scope.data.Retro.authorized = value.level5 
          } else if ($scope.data.Retro.past_step == "6") {
            $scope.data.Retro.past_rate = value.level6 
            // $scope.data.Retro.authorized = value.level6 
          } else if ($scope.data.Retro.past_step == "7") {
            $scope.data.Retro.past_rate = value.level7 
            // $scope.data.Retro.authorized = value.level7 
          } else if ($scope.data.Retro.past_step == "8") {
            $scope.data.Retro.past_rate = value.level8 
            // $scope.data.Retro.authorized = value.level1 
          }

          // $scope.data.Retro.compensation = $scope.data.Retro.past_rate
        }
      });
    }else{
      $scope.data.Retro.compensation = 0;
    }
  };
  function parseDate(input) {
    // Expecting input format as YYYY-MM
    const [year, month] = input.split('-').map(Number); // Extract year and month
    return new Date(year, month - 1); // Create a Date object for the first day of the month
  }

  function convertToNumber(formattedString) {

        // Check if the input is a string
      if (typeof formattedString !== 'string') {
          console.error('Input is not a string:', formattedString);
          return formattedString; // or handle it according to your logic
      }
      
      if(formattedString == 0 || formattedString == "0"){

        $scope.data.Retro.compensation = 0
        
      }
      // Proceed with the conversion
      return Number(formattedString.replace(/,/g, ''));
  }

  // $scope.searchEmployee = function(options) {

  //   options = typeof options !== 'undefined' ?  options : {};

  //   options['code'] = 'search-employees';

  //   Select.query(options, function(e) {

  //     $scope.employees = e.data.result;

  //     $scope.employee = {};

  //     $scope.paginator  = e.data.paginator;

  //     $scope.pages = paginator($scope.paginator, 10);

  //     $("#searched-employee-modal").modal('show');

  //   });

  // }

  // $scope.selected = function(employee) { 

  //   $scope.employee = {

  //     id   : employee.id,

  //     code : employee.code,

  //     name : employee.name

  //   };

  // }

  // $scope.employeeData = function(id) {

  //   $scope.data.Retro.employee_id = $scope.employee.id;

  //   $scope.data.Retro.employee_name = $scope.employee.name;

  //   $scope.data.Retro.emp_num = $scope.employee.code;

  //   Employee.get({ id: $scope.employee.id }, function(response) {

  //     console.log(response);
  //     // $scope.data.Retro.contact = response.data.Employee.contact_no; 

  //     $scope.data.Retro.position = response.data.PlantillaPosition.name;

  //     // $scope.data.Retro.designation = response.data.Employee.designation;

  //   });

  // }

  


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


    $scope.data.Retro.employee_id = $scope.employee.id;

    $scope.data.Retro.employee_name = $scope.employee.name;

    $scope.data.Retro.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.employee.id }, function(response) {

      console.log(response);

      $scope.data.Retro.current_rate = response.data.Employee.rate;
      
      // $scope.data.Retro.contact = response.data.Employee.contact_no; 

      $scope.data.Retro.position = response.data.PlantillaPosition.name;

      $scope.clearData();
      // $scope.data.Retro.designation = response.data.Employee.designation;

    });

  }








  $scope.save = function(data) {

    valid = $("#form").validationEngine('validate');



    if (valid) {

      Retro.save($scope.data, function(e) {

        console.log(e)

        if (e.ok) {

          $.gritter.add({

            title : 'Successful!',

            text  :  'Retro has been save',

          });

         window.location = '#/retro'

        } else {

          $.gritter.add({

            title : 'Warning!',

            text  :  e.msg

          });
        }

    });

  }else {

    $.gritter.add({

      title: 'Warning!',

      text: 'missing fields'

    });   



  }

   

  }

});