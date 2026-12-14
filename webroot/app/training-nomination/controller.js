app.controller('TrainingNominationController', function($scope, TrainingNomination, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingNomination.query(options, function(e) {

      if (e.ok) {

        $scope.attendances = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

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
    

      printTable(base + 'print/training_nomination?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/training_nomination?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingNomination.remove({ id: data.id }, function(e) {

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

app.controller('TrainingNominationAddController', function($scope, TrainingNomination,TrainingRecomendation, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingNomination: {

      date : $scope.today

    },

    TrainingNominationSub : [],

    TrainingNominationRequirement : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.query({code: 'list-employees-attendance'},function(e){

    $scope.tEmployee = e.data;

  });

  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $scope.searchNominee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedNominated = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      name : employee.name

    }; 

  }

  $scope.nominatedByData = function(id) {

    $scope.data.TrainingNomination.nominated_by = $scope.employee.name;

    $scope.data.TrainingNomination.nominated_by_id = $scope.employee.id;

  }

  $scope.getRecommendation = function(id){

    $scope.data.TrainingNominationRequirement = [];
    
    if(id !== undefined && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingNomination.reference = e.data.TrainingRecomendation.reference;

        $scope.data.TrainingRecomendation = e.data.TrainingRecomendation;

        $scope.data.TrainingTitle = e.data.TrainingTitle;

        $scope.data.Resource = e.data.Resource;

        $scope.data.TrainingRecomendationSubAdministrator = e.data.TrainingRecomendationSubAdministrator;

        $scope.data.TrainingNominationSub = e.data.TrainingNominationSub;

        if(e.data.TrainingRecomendationRequirement.length > 0){

          $.each(e.data.TrainingRecomendationRequirement,function(i,value){

            $scope.data.TrainingNominationRequirement.push({

              requirement : value.requirement,

              qualification : value.qualification,

              attachment : value.attachment

            });

          });
        
        }

      });

    }

  }

  $scope.addEmployee = function() {

    $('#add-employee-form').validationEngine('attach');

    $scope.record = {};

    $('#add-employee-modal').modal('show');

  } 

  $scope.saveEmployee = function (data) {

    valid = $("#add-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationSub.push(data);

      $('#add-employee-modal').modal('hide');
    
    }

  }  

  $scope.editEmployee = function(index,data) {

    $('#edit-employee-form').validationEngine('attach');

    $scope.record = {

      index : index,

      employee_id : data.employee_id,

      employee_name : data.employee_name,

      position : data.position

    };

    $('#edit-employee-modal').modal('show');

  } 

  $scope.updateEmployee = function (data) {

    valid = $("#edit-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingNominationSub.splice(index,1);

    }

  }

  $scope.addRequirement = function() {

    $('#add-requirement-form').validationEngine('attach');

    $scope.requirement = {};

    $('#add-requirement-modal').modal('show');

  } 

  $scope.saveRequirement = function (data) {

    valid = $("#add-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationRequirement.push(data);

      $('#add-requirement-modal').modal('hide');
    
    }

  }  

  $scope.editRequirement = function(index,data) {

    $('#edit-requirement-form').validationEngine('attach');

    $scope.requirement = {

      index : index,

      criteria : data.criteria,

      attachment : data.attachment

    };

    $('#edit-requirement-modal').modal('show');

  } 

  $scope.updateRequirement = function (data) {

    valid = $("#edit-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingNominationRequirement.splice(index,1);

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

      position : employee.position,

      personal_email : employee.personal_email,

      contact_no : employee.contact_no,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.record.employee_id = $scope.employee.id;

    $scope.record.employee_name = $scope.employee.name;

    $scope.record.position = $scope.employee.position;

    $scope.record.contact_no = $scope.employee.contact_no;

    $scope.record.email = $scope.employee.personal_email;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      // Select.get({ code: 'training-nomination-code' }, function(e) {

      //   $scope.data.TrainingNomination.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingNomination.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-nomination';

          } else {

            $('#save').attr('disabled', false);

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

app.controller('TrainingNominationViewController', function($scope, TrainingNomination,TrainingRecomendation,TrainingNominationApprove,TrainingNominationDisapprove,TrainingNominationSubRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    TrainingNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getRecommendation($scope.data.TrainingNomination.training_recommendation_id);

    });

  }

  $scope.load();

  $scope.getRecommendation = function(id){

    if(id !== undefined && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingRecomendation = e.data.TrainingRecomendation;

        $scope.data.TrainingTitle = e.data.TrainingTitle;

        $scope.data.Resource = e.data.Resource;

        $scope.data.TrainingRecomendationSubAdministrator = e.data.TrainingRecomendationSubAdministrator;

        $scope.data.TrainingRecomendationSubSecretariat = e.data.TrainingRecomendationSubSecretariat;

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingNomination.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-nomination";

          }

        });

      }

    });

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve ' + data.Employee.employeeNumber + '?', function(b){

      if(b) {

        TrainingNominationApprove.update({ id : data.id }, function(e){

          if(e.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: e.msg 

            });

            $scope.load();

          }   

        });

      }

    });

  }

  $scope.disapprove = function(data){

    bootbox.confirm('Are you sure you want to disapprove ' + data.Employee.employeeNumber + '?', function(b){

      if(b) {

        TrainingNominationDisapprove.update({ id : data.id }, function(e){

          if(e.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: e.msg 

            });

            $scope.load();

          }   

        });

      }

    });

  }

  $scope.print_nominee = function(data){

    if($scope.data.TrainingTitle.ld_type == 'LOCAL TRAINING'){

      printTable(base + 'print/ltes_form/' + $scope.id + '?employee_id=' + data.employee_id);

    }else{

      printTable(base + 'print/ses_form/' + $scope.id + '?employee_id=' + data.employee_id);

    }

  }

  $scope.print = function(){

    printTable(base + 'print/print_nomination/' + $scope.id);

  }

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        TrainingNominationSubRemoveImage.delete({ id: image.id }, function(e) {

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

});

app.controller('TrainingNominationEditController', function($scope, TrainingNomination,TrainingRecomendation, $routeParams, Select) {

  $('#form').validationEngine('attach');

  modalMaxHeight();

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingNomination: {

      date : $scope.today

    },

    TrainingNominationSub : [],

    TrainingNominationRequirement : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.query({code: 'list-employees-attendance'},function(e){

    $scope.tEmployee = e.data;

  });

  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $scope.load = function() {

    TrainingNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getRecommendation($scope.data.TrainingNomination.training_recommendation_id);

    });

  }

  $scope.load();

  $scope.searchNominee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedNominated = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      name : employee.name

    }; 

  }

  $scope.nominatedByData = function(id) {

    $scope.data.TrainingNomination.nominated_by = $scope.employee.name;

    $scope.data.TrainingNomination.nominated_by_id = $scope.employee.id;

  }

  $scope.getRecommendation = function(id){

    if(id !== undefined && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingNomination.reference = e.data.TrainingRecomendation.reference;

        $scope.data.TrainingRecomendation = e.data.TrainingRecomendation;

        $scope.data.TrainingTitle = e.data.TrainingTitle;

        $scope.data.Resource = e.data.Resource;

        $scope.data.TrainingRecomendationSubAdministrator = e.data.TrainingRecomendationSubAdministrator;

        // $scope.data.TrainingNominationSub = e.data.TrainingNominationSub;

        if(e.data.TrainingRecomendationRequirement.length > 0){

          $.each(e.data.TrainingRecomendationRequirement,function(i,value){

            $scope.data.TrainingNominationRequirement.push({

              requirement : value.requirement,

              qualification : value.qualification,

              attachment : value.attachment

            });

          });
        
        }

      });

    }

  }

  $scope.addEmployee = function() {

    $('#add-employee-form').validationEngine('attach');

    $scope.record = {};

    $('#add-employee-modal').modal('show');

  } 

  $scope.saveEmployee = function (data) {

    valid = $("#add-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationSub.push(data);

      $('#add-employee-modal').modal('hide');
    
    }

  }  

  $scope.editEmployee = function(index,data) {

    $('#edit-employee-form').validationEngine('attach');

    $scope.record = {

      index : index,

      employee_id : data.employee_id,

      employee_name : data.employee_name,

      position : data.position

    };

    $('#edit-employee-modal').modal('show');

  } 

  $scope.updateEmployee = function (data) {

    valid = $("#edit-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingNominationSub.splice(index,1);

    }

  }

  $scope.addRequirement = function() {

    $('#add-requirement-form').validationEngine('attach');

    $scope.requirement = {};

    $('#add-requirement-modal').modal('show');

  } 

  $scope.saveRequirement = function (data) {

    valid = $("#add-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationRequirement.push(data);

      $('#add-requirement-modal').modal('hide');
    
    }

  }  

  $scope.editRequirement = function(index,data) {

    $('#edit-requirement-form').validationEngine('attach');

    $scope.requirement = {

      index : index,

      requirement : data.requirement,

      qualification : data.qualification,

      attachment : data.attachment

    };

    $('#edit-requirement-modal').modal('show');

  } 

  $scope.updateRequirement = function (data) {

    valid = $("#edit-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingNominationRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingNominationRequirement.splice(index,1);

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

      position : employee.position,

      personal_email : employee.personal_email,

      contact_no : employee.contact_no,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.record.employee_id = $scope.employee.id;

    $scope.record.employee_name = $scope.employee.name;

    $scope.record.position = $scope.employee.position;

    $scope.record.contact_no = $scope.employee.contact_no;

    $scope.record.email = $scope.employee.personal_email;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingNomination.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-nomination';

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