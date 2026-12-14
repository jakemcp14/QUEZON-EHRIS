app.controller('ContractServiceController', function($scope, ContractService,Select) {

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

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['appointment_status'] = 'CONTRACT OF SERVICE';

    ContractService.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionPrint = e.conditionPrint;

        $scope.paginator = e.paginator;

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

      printTable(base + 'print/contract_of_service?print=1' + $scope.conditionPrint);

    }else{

      printTable(base + 'print/contract_of_service?print=1');

    }


  } 
  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.employee_name +' ?', function(c) {

      if (c) {

        ContractService.remove({ id: data.id }, function(e) {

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

app.controller('ContractServiceAddController', function($scope, ContractService,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    ContractService: {},

    ContractServiceImage: []

  };

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.ContractService.position_name = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.ContractService.office_name = val.value;

        }

      });

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.ContractServiceImage.push({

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

    $scope.data.ContractService.employee_id = $scope.employee.id;

    $scope.data.ContractService.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.ContractService.employee_id }, function(e) {

      $scope.data.ContractService.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.ContractService.office_id = e.data.Employee.officeId;

      $scope.getOffice($scope.data.ContractService.office_id);

      $scope.getPosition($scope.data.ContractService.position_id);

    });

  }
  
  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.ContractService.daily_wage = number_format($scope.data.ContractService.daily_wage, 2, '.', '');

      $scope.data.ContractService.funding_charges = number_format($scope.data.ContractService.funding_charges, 2, '.', '');
    
      ContractService.save($scope.data, function(e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Successful!',

          text:  e.msg,

        });

        window.location = '#/contract-service';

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

app.controller('ContractServiceViewController', function($scope, ContractService,Employee, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    ContractService.get({ id: $scope.id }, function(e) {

      $scope.data.ContractService = e.data.PlantillaPersonnel;

      $scope.contractImage = e.contractImage;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.employee_name +' ?', function(c) {

      if (c) {

        ContractService.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/contract-service";

          }

        });

      }

    });

  } 

});

app.controller('ContractServiceEditController', function($scope, $routeParams, ContractService,Employee, ContractServiceImage, ContractServiceRemoveImage, Select) {

  $scope.id = $routeParams.id

  $scope.data = {

    ContractService: {},

    ContractServiceImage: []

  };

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function() {

    ContractService.get({ id: $scope.id }, function(e) {

      $scope.data.ContractService = e.data.PlantillaPersonnel;

      $scope.contractImage = e.contractImage;

    }); 
    
  }

  $scope.load();

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.data.ContractService.position_name = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.ContractService.office_name = val.value;

        }

      });

    }

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.ContractServiceImage = [];

    angular.forEach(files, function(file, e){

      $scope.ContractServiceImage.push({

        images      : file.name,

        contract_service_id   : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    ContractServiceImage.save($scope.ContractServiceImage, function(e) {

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

        ContractServiceRemoveImage.delete({ id: image.id }, function(e) {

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

    $scope.data.ContractService.employee_id = $scope.employee.id;

    $scope.data.ContractService.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.ContractService.employee_id }, function(e) {

      $scope.data.ContractService.position_id = e.data.Employee.PlantillaPositionId;

      $scope.data.ContractService.office_id = e.data.Employee.officeId;

      $scope.getOffice($scope.data.ContractService.office_id);

      $scope.getPosition($scope.data.ContractService.position_id);

    });

  }

  // save
  
  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.ContractService.daily_wage = number_format($scope.data.ContractService.daily_wage, 2, '.', '');

      $scope.data.ContractService.funding_charges = number_format($scope.data.ContractService.funding_charges, 2, '.', '');

      ContractService.save({ id: $scope.id } ,$scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          window.location = '#/contract-service';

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