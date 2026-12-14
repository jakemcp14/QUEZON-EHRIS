app.controller('CasualsController', function($scope, Casual, Select) {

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
  
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['appointment_status'] = 'CASUAL';

    Casual.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionPrint = e.conditionPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }
  
  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }
 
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

  $scope.print = function(){

    if($scope.conditionPrint !== '' && $scope.conditionPrint !== null){

      printTable(base + 'print/casuals?print=1' + $scope.conditionPrint);

    }else{

      printTable(base + 'print/casuals?print=1');

    }


  } 
  
  // remove Leave

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.lastName + ', ' + data.firstName + '?', function(b) {

      if (b) {

        Casual.remove({ id: data.id }, function(e) {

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

});

app.controller('CasualsAddController', function($scope, Casual,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    Casual: {},

    CasualImage : []

  };

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'salary-grade' },function(e){

    $scope.grade = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.Casual.office_name = val.value;

        }

      });

    }

  }

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.Casual.position_name = val.value;

        }

      });

    }

  }

  $scope.getSalaryGrade = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Casual.salary_grade = val.value;

        }

      });

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.CasualImage.push({

        images  : $scope.files,

      });  

    }

  } 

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

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Casual.employee_id = $scope.employee.id;

    $scope.data.Casual.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Casual.employee_id }, function(e) {

      $scope.data.Casual.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.Casual.office_id = e.data.Employee.officeId;

      $scope.getOffice($scope.data.Casual.office_id);

      $scope.getPosition($scope.data.Casual.position_id);

    });

  }
  
  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.Casual.daily_wage = number_format($scope.data.Casual.daily_wage, 2, '.', '');
    
      Casual.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/casuals';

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

app.controller('CasualsEditController', function($scope, $routeParams, Casual,Employee, CasualImage, CasualRemoveImage, Select) {

  $scope.id = $routeParams.id

  $scope.data = {

    Casual: {},

    CasualImage :[]

  };

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'salary-grade' },function(e){

    $scope.grade = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.load = function() {

    Casual.get({ id: $scope.id }, function(e) {

      $scope.data.Casual = e.data.PlantillaPersonnel;

      $scope.casualImage = e.casualImage;

    }); 
    
  }

  $scope.load();

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.Casual.office_name = val.value;

        }

      });

    }

  }

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.Casual.position_name = val.value;

        }

      });

    }

  }

  $scope.getSalaryGrade = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Casual.salary_grade = val.value;

        }

      });

    }

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.CasualImage = [];

    angular.forEach(files, function(file, e){

      $scope.CasualImage.push({

        images      : file.name,

        casual_id   : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    CasualImage.save($scope.CasualImage, function(e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text:  e.msg,

        });

        $('#edit-upload-image').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text:  e.msg,

        });

      }

    });

  }

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        CasualRemoveImage.delete({ id: image.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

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

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Casual.employee_id = $scope.employee.id;

    $scope.data.Casual.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Casual.employee_id }, function(e) {

      $scope.data.Casual.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.Casual.office_id = e.data.Employee.officeId;

      $scope.getOffice($scope.data.Casual.office_id);

      $scope.getPosition($scope.data.Casual.position_id);

    });

  }
  
  // save leave
  
  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.Casual.daily_wage = number_format($scope.data.Casual.daily_wage, 2, '.', '');

      Casual.save({ id: $scope.id } ,$scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          window.location = '#/casuals';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg

          });

        }

      });

    }

  }

});

app.controller('CasualsViewController', function($scope, $routeParams, Casual) {

  $scope.id = $routeParams.id;

  $scope.data = {

    Casual : {}

  }
  // load leaves
  $scope.load = function() {

    Casual.get({ id: $scope.id }, function(e) {

      $scope.data.Casual = e.data.PlantillaPersonnel;

      $scope.casualImage = e.casualImage;

    });

  }

  $scope.load();
  
  // remove leave
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.employee_name + '?', function(b) {

      if (b) {

        Casual.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:   e.msg,

            });

            window.location = '#/casuals';

          }

        });

      }

    });

  }
  
});

  