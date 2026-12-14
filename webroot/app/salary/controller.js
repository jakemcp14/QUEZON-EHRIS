app.controller('SalaryController', function($scope, Salary) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Salary.query(options, function(e) {

      if (e.ok) {

        $scope.salary = e.data;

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
    

      printTable(base + 'print/salary?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/salary?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Salary.remove({ id: data.id }, function(e) {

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

app.controller('SalaryAddController', function($scope, Salary, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Salary : {

      date : $scope.today

    },

    SalarySub : []

  };

  Select.get({code: 'salary-code'}, function(e) {

    $scope.data.Salary.code = e.data;

  });

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Salary.employee_id = $scope.employee.id;

    $scope.data.Salary.employeeNumber = $scope.employee.code;

    $scope.data.Salary.employee_name = $scope.employee.name;

    Select.get({code: 'get-salary',employee_id : $scope.data.Salary.employee_id}, function(e) {

      $scope.data.Salary.salary_grade = e.data.salary_grade;

      $scope.data.Salary.rate_per_day = e.data.rate_per_day;

      $scope.data.Salary.rate_per_month = e.data.rate_per_month;

    });

  }

  // add Salary

  $scope.addSalary = function() {
    
    if($scope.data.Salary.employee_id !== undefined && $scope.data.Salary.employee_id !== null &&$scope.data.Salary.employee_id !== ""){

      $('#salary_form').validationEngine('attach');
      
      $scope.salary = {};

      $('#select-type-modal').modal('show');

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    }

  }

  $scope.saveSalary = function(salary) {

    valid = $("#salary_form").validationEngine('validate');

    if(valid){

      $scope.data.SalarySub.push({

        type : salary.type,

        net : 0

      });

      $scope.compute();

      $scope.autoCompute();
      
      $('#select-type-modal').modal('hide');

    }

  }
  
  $scope.removeSalary = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalarySub.splice(index,1);

      $scope.compute();

    }

  }

  $scope.compute = function(){

    $scope.data.Salary.amount = 0;

    $scope.data.Salary.gsis = 0;

    $scope.data.Salary.philhealth = 0;

    $scope.data.Salary.tax = 0;

    $scope.data.Salary.pagibig = 0;

    $scope.data.Salary.net = 0;

    if($scope.data.SalarySub.length){

      $.each($scope.data.SalarySub,function(i,value){

        amount = number_format(value.amount, 2, '.', '');

        gsis = number_format(value.gsis, 2, '.', '');

        philhealth = number_format(value.philhealth, 2, '.', '');

        tax = number_format(value.tax, 2, '.', '');

        pagibig = number_format(value.pagibig, 2, '.', '');

        net = parseFloat(amount) - (parseFloat(gsis) + parseFloat(philhealth) + parseFloat(tax) + parseFloat(pagibig));

        $scope.data.SalarySub[i].net = net;

        $scope.data.Salary.amount += parseFloat(amount);

        $scope.data.Salary.gsis += parseFloat(gsis);

        $scope.data.Salary.philhealth += parseFloat(philhealth);

        $scope.data.Salary.tax += parseFloat(tax);

        $scope.data.Salary.pagibig += parseFloat(pagibig);

        $scope.data.Salary.net += parseFloat(net);

      });

    }

  }

  $scope.getBusinessDateCount = function(startDate, endDate) {

    var elapsed, daysBeforeFirstSaturday, daysAfterLastSunday;

    var ifThen = function (a, b, c) {

      return a == b ? c : a;

    };

    elapsed = endDate - startDate;

    elapsed /= 86400000;

    daysBeforeFirstSunday = (7 - startDate.getDay()) % 7;

    daysAfterLastSunday = endDate.getDay();


    elapsed -= (daysBeforeFirstSunday + daysAfterLastSunday);

    elapsed = (elapsed / 7) * 5;

    elapsed += ifThen(daysBeforeFirstSunday - 1, -1, 0) + ifThen(daysAfterLastSunday, 6, 5);

    return Math.ceil(elapsed);

  }

  $scope.autoCompute = function(){
    
    if($scope.data.Salary.date !== undefined && $scope.data.Salary.date !== null && $scope.data.Salary.date !== "" && $scope.data.Salary.date_to !== undefined && $scope.data.Salary.date_to !== null && $scope.data.Salary.date_to !== ""){

      let start = $scope.data.Salary.date,

      end = $scope.data.Salary.date_to,

      result = $scope.getBusinessDateCount(new Date(start), new Date(end));

      net = 0;

      if($scope.data.Salary.rate_per_day > 0 && result > 0){

        net = parseFloat($scope.data.Salary.rate_per_day) * parseFloat(result);

      }

      if($scope.data.SalarySub.length){

        $.each($scope.data.SalarySub,function(i,value){

          if(value.type == 'SALARY'){

            $scope.data.SalarySub[i].amount = net;

            $scope.data.SalarySub[i].gsis = (parseFloat(net) * 9) / 100;

            $scope.data.SalarySub[i].philhealth = (parseFloat(net) * 2) / 100;

            $scope.data.SalarySub[i].pagibig = 100;

          }else if(value.type == 'PERA'){
              
            $scope.data.SalarySub[i].amount = (2000 / 22) * parseFloat(result);

          }

        });

      }

      $scope.compute();

    }

  }

  $scope.convert = function(){

    if($scope.data.SalarySub.length){

      $.each($scope.data.SalarySub,function(i,value){

        $scope.data.SalarySub[i].amount = number_format(value.amount, 2, '.', '');

        $scope.data.SalarySub[i].gsis = number_format(value.gsis, 2, '.', '');

        $scope.data.SalarySub[i].philhealth = number_format(value.philhealth, 2, '.', '');

        $scope.data.SalarySub[i].tax = number_format(value.tax, 2, '.', '');

        $scope.data.SalarySub[i].pagibig = number_format(value.pagibig, 2, '.', '');

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'salary-code'}, function(e) {

        $scope.data.Salary.code = e.data;

        $('#save').attr('disabled', true);

        $scope.convert();

        Salary.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/salary';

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

app.controller('SalaryViewController', function($scope, Salary, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Salary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.print = function(data) {

    printTable(base + 'print/print_salary/'+$scope.data.Salary.id);

  }

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Salary.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/Salarys";

          }

        });

      }

    });

  } 

});

app.controller('SalaryEditController', function($scope, Salary, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Salary : {

      date : $scope.today

    },

    SalarySub : []

  };


  $scope.load = function() {

    Salary.get({ id: $scope.id }, function(e) {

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
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Salary.employee_id = $scope.employee.id;

    $scope.data.Salary.employeeNumber = $scope.employee.code;

    $scope.data.Salary.employee_name = $scope.employee.name;

    Select.get({code: 'get-salary',employee_id : $scope.data.Salary.employee_id}, function(e) {

      $scope.data.Salary.salary_grade = e.data.salary_grade;

      $scope.data.Salary.rate_per_day = e.data.rate_per_day;

      $scope.data.Salary.rate_per_month = e.data.rate_per_month;

    });

  }

  // add Salary

  $scope.addSalary = function() {
    
    if($scope.data.Salary.employee_id !== undefined && $scope.data.Salary.employee_id !== null &&$scope.data.Salary.employee_id !== ""){

      $('#salary_form').validationEngine('attach');
      
      $scope.salary = {};

      $('#select-type-modal').modal('show');

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    }

  }

  $scope.saveSalary = function(salary) {

    valid = $("#salary_form").validationEngine('validate');

    if(valid){

      $scope.data.SalarySub.push({

        type : salary.type,

        net : 0

      });

      $scope.compute();

      $scope.autoCompute();
      
      $('#select-type-modal').modal('hide');

    }

  }
  
  $scope.removeSalary = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalarySub.splice(index,1);

      $scope.compute();

    }

  }

  $scope.compute = function(){

    $scope.data.Salary.amount = 0;

    $scope.data.Salary.gsis = 0;

    $scope.data.Salary.philhealth = 0;

    $scope.data.Salary.tax = 0;

    $scope.data.Salary.pagibig = 0;

    $scope.data.Salary.net = 0;

    if($scope.data.SalarySub.length){

      $.each($scope.data.SalarySub,function(i,value){

        amount = number_format(value.amount, 2, '.', '');

        gsis = number_format(value.gsis, 2, '.', '');

        philhealth = number_format(value.philhealth, 2, '.', '');

        tax = number_format(value.tax, 2, '.', '');

        pagibig = number_format(value.pagibig, 2, '.', '');

        net = parseFloat(amount) - (parseFloat(gsis) + parseFloat(philhealth) + parseFloat(tax) + parseFloat(pagibig));

        $scope.data.SalarySub[i].net = net;

        $scope.data.Salary.amount += parseFloat(amount);

        $scope.data.Salary.gsis += parseFloat(gsis);

        $scope.data.Salary.philhealth += parseFloat(philhealth);

        $scope.data.Salary.tax += parseFloat(tax);

        $scope.data.Salary.pagibig += parseFloat(pagibig);

        $scope.data.Salary.net += parseFloat(net);

      });

    }
    
  }

  $scope.getBusinessDateCount = function(startDate, endDate) {

    var elapsed, daysBeforeFirstSaturday, daysAfterLastSunday;

    var ifThen = function (a, b, c) {

      return a == b ? c : a;

    };

    elapsed = endDate - startDate;

    elapsed /= 86400000;

    daysBeforeFirstSunday = (7 - startDate.getDay()) % 7;

    daysAfterLastSunday = endDate.getDay();


    elapsed -= (daysBeforeFirstSunday + daysAfterLastSunday);

    elapsed = (elapsed / 7) * 5;

    elapsed += ifThen(daysBeforeFirstSunday - 1, -1, 0) + ifThen(daysAfterLastSunday, 6, 5);

    return Math.ceil(elapsed);

  }

  $scope.autoCompute = function(){
    
    if($scope.data.Salary.date !== undefined && $scope.data.Salary.date !== null && $scope.data.Salary.date !== "" && $scope.data.Salary.date_to !== undefined && $scope.data.Salary.date_to !== null && $scope.data.Salary.date_to !== ""){

      let start = $scope.data.Salary.date,

      end = $scope.data.Salary.date_to,

      result = $scope.getBusinessDateCount(new Date(start), new Date(end));

      net = 0;

      if($scope.data.Salary.rate_per_day > 0 && result > 0){

        net = parseFloat($scope.data.Salary.rate_per_day) * parseFloat(result);

      }

      if($scope.data.SalarySub.length){

        $.each($scope.data.SalarySub,function(i,value){

          if(value.type == 'SALARY'){

            $scope.data.SalarySub[i].amount = net;

            $scope.data.SalarySub[i].gsis = (parseFloat(net) * 9) / 100;

            $scope.data.SalarySub[i].philhealth = (parseFloat(net) * 2) / 100;

            $scope.data.SalarySub[i].pagibig = 100;

          }else if(value.type == 'PERA'){
              
            $scope.data.SalarySub[i].amount = (2000 / 22) * parseFloat(result);

          }

        });

      }

      $scope.compute();

    }

  }

  $scope.convert = function(){

    if($scope.data.SalarySub.length){

      $.each($scope.data.SalarySub,function(i,value){

        $scope.data.SalarySub[i].amount = number_format(value.amount, 2, '.', '');

        $scope.data.SalarySub[i].gsis = number_format(value.gsis, 2, '.', '');

        $scope.data.SalarySub[i].philhealth = number_format(value.philhealth, 2, '.', '');

        $scope.data.SalarySub[i].tax = number_format(value.tax, 2, '.', '');

        $scope.data.SalarySub[i].pagibig = number_format(value.pagibig, 2, '.', '');

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.convert();

      Salary.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/salary';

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
