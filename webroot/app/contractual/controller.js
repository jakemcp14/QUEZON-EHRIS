app.controller('ContractualController', function($scope, Contractual, Select) {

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

    options['appointment_status'] = 'CONTRACTUAL';

    Contractual.query(options, function(e) {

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

      printTable(base + 'print/contractuals?print=1' + $scope.conditionPrint);

    }else{

      printTable(base + 'print/contractuals?print=1');

    }


  } 
  
  // remove Leave

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete this employee?', function(b) {

      if (b) {

        Contractual.remove({ id: data.id }, function(e) {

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

app.controller('ContractualAddController', function($scope, Contractual,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    Contractual: {},

    PlantillaPersonnel: [],

    ContractualImage: []

  };

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'item_number' },function(e){

    $scope.items = e.data;

  });

  Select.get({ code: 'salary_grade' },function(e){

    $scope.grade = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.position_name = val.value;

          $scope.data.Contractual.step = val.step;

        }

      });

    }

  }

  $scope.getSalaryGrade = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.salary_grade = val.value;

        }

      });

    }

  }

  $scope.getItem = function(id){

    if($scope.items.length > 0){

      $.each($scope.items,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.item_number = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.office_name = val.value;

        }

      });

    }

  }

  $scope.getSalary = function (){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,value){

        if($scope.data.PlantillaPersonnel.salary_grade_id == value.id){

          if($scope.data.PlantillaPersonnel.step == '1'){

            $scope.data.PlantillaPersonnel.actual = value.level1 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '2'){

            $scope.data.PlantillaPersonnel.actual = value.level2 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '3'){

            $scope.data.PlantillaPersonnel.actual = value.level3 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '4'){

            $scope.data.PlantillaPersonnel.actual = value.level4 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '5'){

            $scope.data.PlantillaPersonnel.actual = value.level5 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '6'){

            $scope.data.PlantillaPersonnel.actual = value.level6 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '7'){

            $scope.data.PlantillaPersonnel.actual = value.level7 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '8'){

            $scope.data.PlantillaPersonnel.actual = value.level8 * 12;

          }

        }

      });

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.ContractualImage.push({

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

      name : employee.name,

      type : employee.type

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Contractual.employee_id = $scope.employee.id;

    $scope.data.Contractual.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Contractual.employee_id }, function(e) {

      $scope.data.Contractual.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.Contractual.office_id = e.data.Employee.officeId;

      $scope.data.Contractual.item_id = e.data.PlantillaPosition.item_number_id

      $scope.data.Contractual.salary_grade = e.data.PlantillaPosition.salary_grade_id

      $scope.getSalaryGrade($scope.data.Contractual.salary_grade);

      $scope.getOffice($scope.data.Contractual.office_id);

      $scope.getPosition($scope.data.Contractual.position_id);

      $scope.getItem($scope.data.Contractual.item_id);

      $scope.getSalary($scope.data.Contractual.step);

    });

  }
  
  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.PlantillaPersonnel.authorized = number_format($scope.data.PlantillaPersonnel.authorized, 2, '.', '');

      $scope.data.PlantillaPersonnel.actual = number_format($scope.data.PlantillaPersonnel.actual, 2, '.', '');

      $scope.data.Contractual.daily_wage = number_format($scope.data.Contractual.daily_wage, 2, '.', '');

      $scope.data.Contractual.funding_charges = number_format($scope.data.Contractual.funding_charges, 2, '.', '');

      Contractual.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/contractual';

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

app.controller('ContractualEditController', function($scope, $routeParams, Contractual,Employee, ContractualImage, ContractualRemoveImage, Select) {

  $scope.id = $routeParams.id

  $scope.data = {

    Contractual: {},

    PlantillaPersonnel: [],

    ContractualImage: []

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

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'item_number' },function(e){

    $scope.items = e.data;

  });

  Select.get({ code: 'salary_grade' },function(e){

    $scope.grade = e.data;

  });

  $scope.load = function() {

    Contractual.get({ id: $scope.id }, function(e) {

      $scope.data.Contractual = e.data.PlantillaPersonnel;

      $scope.contractualImage = e.contractualImage;

    }); 
    
  }

  $scope.load();

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.position_name = val.value;

          $scope.data.Contractual.step = val.step;

        }

      });

    }

  }

  $scope.getSalaryGrade = function(id){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.salary_grade = val.value;

        }

      });

    }

  }

  $scope.getItem = function(id){

    if($scope.items.length > 0){

      $.each($scope.items,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.item_number = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.Contractual.office_name = val.value;

        }

      });

    }

  }

  $scope.getSalary = function (){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,value){

        if($scope.data.PlantillaPersonnel.salary_grade_id == value.id){

          if($scope.data.PlantillaPersonnel.step == '1'){

            $scope.data.PlantillaPersonnel.actual = value.level1 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '2'){

            $scope.data.PlantillaPersonnel.actual = value.level2 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '3'){

            $scope.data.PlantillaPersonnel.actual = value.level3 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '4'){

            $scope.data.PlantillaPersonnel.actual = value.level4 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '5'){

            $scope.data.PlantillaPersonnel.actual = value.level5 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '6'){

            $scope.data.PlantillaPersonnel.actual = value.level6 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '7'){

            $scope.data.PlantillaPersonnel.actual = value.level7 * 12;

          }else if($scope.data.PlantillaPersonnel.step == '8'){

            $scope.data.PlantillaPersonnel.actual = value.level8 * 12;

          }

        }

      });

    }

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.ContractualImage = [];

    angular.forEach(files, function(file, e){

      $scope.ContractualImage.push({

        images      : file.name,

        contractual_id   : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    ContractualImage.save($scope.ContractualImage, function(e) {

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

        ContractualRemoveImage.delete({ id: image.id }, function(e) {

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

      name : employee.name,

      type : employee.type

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Contractual.employee_id = $scope.employee.id;

    $scope.data.Contractual.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.Contractual.employee_id }, function(e) {

      $scope.data.Contractual.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.Contractual.office_id = e.data.Employee.officeId;

      $scope.data.Contractual.item_id = e.data.PlantillaPosition.item_number_id

      $scope.data.Contractual.salary_grade_id = e.data.PlantillaPosition.salary_grade_id

      $scope.getSalaryGrade($scope.data.Contractual.salary_grade_id);

      $scope.getOffice($scope.data.Contractual.office_id);

      $scope.getPosition($scope.data.Contractual.position_id);

      $scope.getItem($scope.data.Contractual.item_id);

      $scope.getSalary($scope.data.Contractual.step);

    });

  }

  // save
  
  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.PlantillaPersonnel.authorized = number_format($scope.data.PlantillaPersonnel.authorized, 2, '.', '');

      $scope.data.PlantillaPersonnel.actual = number_format($scope.data.PlantillaPersonnel.actual, 2, '.', '');

      $scope.data.Contractual.daily_wage = number_format($scope.data.Contractual.daily_wage, 2, '.', '');

      $scope.data.Contractual.funding_charges = number_format($scope.data.Contractual.funding_charges, 2, '.', '');

      Contractual.save({ id: $scope.id } ,$scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          window.location = '#/contractual';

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

app.controller('ContractualViewController', function($scope, $routeParams, Contractual) {

  $scope.id = $routeParams.id;

  $scope.data = {

    Contractual : {}

  }

  // load leaves
  $scope.load = function() {

    Contractual.get({ id: $scope.id }, function(e) {

      $scope.data.Contractual = e.data.PlantillaPersonnel;

      $scope.contractualImage = e.contractualImage;

    });

  }

  $scope.load();
  
  // remove leave
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete this employee?', function(b) {

      if (b) {

        Contractual.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:   e.msg,

            });

            window.location = '#/contractual';

          }

        });

      }

    });

  }
  
});

  