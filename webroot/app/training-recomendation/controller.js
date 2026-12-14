app.controller('TrainingRecomendationController', function($scope, TrainingRecomendation, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingRecomendation.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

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
    

      printTable(base + 'print/training_recomendation?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/training_recomendation?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingRecomendation.remove({ id: data.id }, function(e) {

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

app.controller('TrainingRecomendationAddController', function($scope, TrainingRecomendation,TrainingTitle, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingRecomendation: {

      date : $scope.today,

      date_from : $scope.today,

      date_to : $scope.today

    },

    NewEmployee : [],

    TrainingProvider : [],

    TrainingRecomendationRequirement : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : [],

    TrainingRecomendationSubBudget : [],

    TrainingRecomendationSubActivity : []

  };

  Select.query({code: 'resource'},function(e){

    $scope.resource = e.data;

  });

  Select.query({code: 'training_facility'},function(e){

    $scope.trainingfacility = e.data;

  });

  Select.query({code: 'trainingTitle'},function(e){

    $scope.training_title = e.data;

  }); 

  Select.query({code: 'list-employees'},function(e){

    $scope.tAdmin = e.data;

  }); 

  Select.query({code: 'list-employees-secretariat'},function(e){

    $scope.tSecretary = e.data;

  }); 

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        TrainingRecomendation: {

          date : $scope.today,

          date_from : $scope.today,

          date_to : $scope.today

        },

        NewEmployee : [],

        TrainingProvider : [],

        TrainingRecomendationRequirement : [],

        TrainingRecomendationSubAdministrator : [],

        TrainingRecomendationSubSecretariat : [],

        TrainingRecomendationSubBudget : [],

        TrainingRecomendationSubActivity : []

      };

    }

  });

  $(document).ready(function() {

    $scope.data.TrainingRecomendation = localStorage.getItem('TrainingRecomendation') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendation')) : {};

    $scope.data.NewEmployee = localStorage.getItem('NewEmployee') !== null ? JSON.parse(localStorage.getItem('NewEmployee')) : [];

    $scope.data.TrainingProvider = localStorage.getItem('TrainingProvider') !== null ? JSON.parse(localStorage.getItem('TrainingProvider')) : [];

    $scope.data.TrainingRecomendationRequirement = localStorage.getItem('TrainingRecomendationRequirement') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendationRequirement')) : [];

    $scope.data.TrainingRecomendationSubAdministrator = localStorage.getItem('TrainingRecomendationSubAdministrator') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendationSubAdministrator')) : [];

    $scope.data.TrainingRecomendationSubSecretariat = localStorage.getItem('TrainingRecomendationSubSecretariat') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendationSubSecretariat')) : [];

    $scope.data.TrainingRecomendationSubBudget = localStorage.getItem('TrainingRecomendationSubBudget') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendationSubBudget')) : [];

    $scope.data.TrainingRecomendationSubActivity = localStorage.getItem('TrainingRecomendationSubActivity') !== null ? JSON.parse(localStorage.getItem('TrainingRecomendationSubActivity')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("TrainingRecomendation",JSON.stringify($scope.data.TrainingRecomendation));

    localStorage.setItem("NewEmployee",JSON.stringify($scope.data.NewEmployee));

    localStorage.setItem("TrainingProvider",JSON.stringify($scope.data.TrainingProvider));

    localStorage.setItem("TrainingRecomendationRequirement",JSON.stringify($scope.data.TrainingRecomendationRequirement));

    localStorage.setItem("TrainingRecomendationSubAdministrator",JSON.stringify($scope.data.TrainingRecomendationSubAdministrator));

    localStorage.setItem("TrainingRecomendationSubSecretariat",JSON.stringify($scope.data.TrainingRecomendationSubSecretariat));

    localStorage.setItem("TrainingRecomendationSubBudget",JSON.stringify($scope.data.TrainingRecomendationSubBudget));

    localStorage.setItem("TrainingRecomendationSubActivity",JSON.stringify($scope.data.TrainingRecomendationSubActivity));

  });

  $scope.getTitle = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingTitle.get({ id: id }, function(e) {

        $scope.data.TrainingRecomendation.reference = e.data.TrainingTitle.code;

      });

    }

  }

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.TrainingRecomendation.competency_name = val.competency;

        }

      });

    }

  }

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingRecomendationSubBudget.push(data);

      $scope.compute();

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      description : data.description,

      details : data.details,

      amount : data.amount,

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingRecomendationSubBudget[data.index] = data;

      $scope.compute();

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationSubBudget.splice(index,1);

      $scope.compute();

    }

  }      

  $scope.compute = function(){

    $scope.data.TrainingRecomendation.total = 0;

    if($scope.data.TrainingRecomendationSubBudget.length > 0){

      $.each($scope.data.TrainingRecomendationSubBudget,function(i,value){

        $scope.data.TrainingRecomendation.total += parseFloat(value.amount);

      });

    }

  }

  $scope.addActivity = function() {

    $('#add-activity-form').validationEngine('attach');

    $scope.activity = {};

    $('#add-activity-modal').modal('show');

  } 

  $scope.saveActivity = function (data) {

    valid = $("#add-activity-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendationSubActivity.push(data);

      $('#add-activity-modal').modal('hide');
      
    }

  }  

  $scope.editActivity = function(index,data) {

    $('#edit-activity-form').validationEngine('attach');

    $scope.activity = {

      index : index,

      date : data.date,

      topics : data.topics,

      speaker : data.speaker,

    };

    $('#edit-activity-modal').modal('show');

  } 

  $scope.updateActivity = function (data) {

    valid = $("#edit-activity-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendationSubActivity[data.index] = data;

      $('#edit-activity-modal').modal('hide');
    
    }

  }  

  $scope.removeActivity = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationSubActivity.splice(index,1);

      $scope.compute();

    }

  } 

  $scope.addAdmin = function() {

    $('#add-admin-modal').modal('show');

  } 

  $scope.saveAdmin = function () {

    angular.forEach($scope.tAdmin, function(tAdmin, e) {

     if(tAdmin.selected && tAdmin.selecteds != 1) {

        $scope.tAdmin[e].selecteds = 1;

        $scope.data.TrainingRecomendationSubAdministrator.push({

          admin_id : tAdmin.id,

          type        : true,

          admin_name  : tAdmin.admin_name,


        });

      }

    });

    $scope.putIndex();

    $('#add-provider-modal').modal('hide');

  }  

  $scope.deleteAdmin = function(index,data) {

    $scope.data.TrainingRecomendationSubAdministrator.splice(index,1);

    angular.forEach($scope.tAdmin, function(select, s) {
      
      if (select.id == data.provider_id) {

        $scope.tAdmin[s].selected = false;

        $scope.tAdmin[s].selecteds = 0;

      }
  
    });

    $scope.putIndex();

  }

  $scope.putIndex = function(){

    if($scope.data.TrainingRecomendationSubAdministrator.length > 0){

      index = 1;

      $.each($scope.data.TrainingRecomendationSubAdministrator,function(i,value){

        $scope.data.TrainingRecomendationSubAdministrator[i].index = index;

        index += 1;

      });

    }

  }   

  $scope.addSecretary = function() {

    $('#add-secretary-modal').modal('show');

  } 

  $scope.saveSecretary = function () {

    angular.forEach($scope.tSecretary, function(tSecretary, e) {

     if(tSecretary.selected && tSecretary.selecteds != 1) {

        $scope.tSecretary[e].selecteds = 1;

        $scope.data.TrainingRecomendationSubSecretariat.push({

          secretary_id : tSecretary.id,

          type        : true,

          secretary_name  : tSecretary.secretary_name,


        });

      }

    });

    $scope.putIndex1();

    $('#add-provider-modal').modal('hide');

  }  

  $scope.deleteSecretary = function(index,data) {

    $scope.data.TrainingRecomendationSubSecretariat.splice(index,1);

    angular.forEach($scope.tSecretary, function(select, s) {
      
      if (select.id == data.provider_id) {

        $scope.tSecretary[s].selected = false;

        $scope.tSecretary[s].selecteds = 0;

      }
  
    });

    $scope.putIndex1();

  }

  $scope.putIndex1 = function(){

    if($scope.data.TrainingRecomendationSubSecretariat.length > 0){

      index = 1;

      $.each($scope.data.TrainingRecomendationSubSecretariat,function(i,value){

        $scope.data.TrainingRecomendationSubSecretariat[i].index = index;

        index += 1;

      });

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

      $scope.data.TrainingRecomendationRequirement.push(data);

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

      $scope.data.TrainingRecomendationRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationRequirement.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendation.budget = number_format($scope.data.TrainingRecomendation.budget, 2, '.', '');

      $scope.data.TrainingRecomendation.cost = number_format($scope.data.TrainingRecomendation.cost, 2, '.', '');

      $scope.data.TrainingRecomendation.total_budget = number_format($scope.data.TrainingRecomendation.total_budget, 2, '.', '');
      
      // Select.get({ code: 'training_recomendation' }, function(e) {

      //   $scope.data.TrainingRecomendation.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingRecomendation.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-title';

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

app.controller('TrainingRecomendationViewController', function($scope, TrainingRecomendation,TrainingRecomendationImage,TrainingRecomendationRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  TrainingRecomendationSubEployee : [];

  TrainingRecomendationSubProvider : [];

  // load 
  $scope.load = function() {

    TrainingRecomendation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingRecomendation.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-title";

          }

        });

      }

    });

  } 

  $scope.addImage = function(data) {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $scope.requirement_id = data.id;

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.TrainingRecomendationImage = [];

    angular.forEach(files, function(file, e){

      $scope.TrainingRecomendationImage.push({

        images                 : file.name,

        tr_id                  : $scope.id,

        requirement_id         : $scope.requirement_id,

        url                    : file.url,

        _file                  : file._file,

        $$hashKey              : file.$$hashKey

      });

    });
    
    TrainingRecomendationImage.save($scope.TrainingRecomendationImage, function(e) {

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

        TrainingRecomendationRemoveImage.delete({ id: image.id }, function(e) {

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

  $scope.print = function(){

    printTable(base + 'print/print_activity_proposal/' + $scope.id);

  }

});

app.controller('TrainingRecomendationEditController', function($scope, TrainingRecomendation,TrainingTitle,$routeParams, Select) {

  $scope.id = $routeParams.id;
  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingRecomendation: {

      date : $scope.today,

      date_from : $scope.today,

      date_to : $scope.today

    },

    NewEmployee : [],

    TrainingProvider : [],

    TrainingRecomendationSubAdministrator : [],

    TrainingRecomendationSubSecretariat : [],

    TrainingRecomendationSubBudget : [],

    TrainingRecomendationSubActivity : [],

    TrainingRecomendationRequirement : [],
    
  };

  Select.query({code: 'resource'},function(e){

    $scope.resource = e.data;

  });

  Select.query({code: 'training_facility'},function(e){

    $scope.trainingfacility = e.data;

  });

  Select.query({code: 'trainingTitle'},function(e){

    $scope.training_title = e.data;

  });   

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $scope.getTitle = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingTitle.get({ id: id }, function(e) {

        $scope.data.TrainingRecomendation.reference = e.data.TrainingTitle.code;

      });

    }

  }

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.TrainingRecomendation.competency_name = val.competency;

        }

      });

    }

  }

  $scope.load = function() {

    TrainingRecomendation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.query({code: 'list-employees'},function(e){

        $scope.tAdmin = e.data;

        if($scope.tAdmin.length > 0){

          $.each($scope.tAdmin,function(i,val){
            
            if($scope.data.TrainingRecomendationSubAdministrator.length > 0){

              $.each($scope.data.TrainingRecomendationSubAdministrator,function(is,vals){

                if(val.id == vals.admin_id){

                  $scope.tAdmin[i].selecteds = 1;

                }

              });

            }

          });

        }

      }); 

      Select.query({code: 'list-employees-secretariat'},function(e){

        $scope.tSecretary = e.data;

        if($scope.tSecretary.length > 0){

          $.each($scope.tSecretary,function(i,val){
            
            if($scope.data.TrainingRecomendationSubSecretariat.length > 0){

              $.each($scope.data.TrainingRecomendationSubSecretariat,function(is,vals){

                if(val.id == vals.secretary_id){

                  $scope.tSecretary[i].selecteds = 1;

                }

              });

            }

          });

        }

      }); 

      $scope.putIndex();

      $scope.putIndex1();

    });

  }
   
  $scope.load();

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingRecomendationSubBudget.push(data);

      $scope.compute();

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      description : data.description,

      details : data.details,

      amount : data.amount,

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingRecomendationSubBudget[data.index] = data;

      $scope.compute();

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationSubBudget.splice(index,1);

      $scope.compute();

    }

  }      

  $scope.compute = function(){

    $scope.data.TrainingRecomendation.total = 0;

    if($scope.data.TrainingRecomendationSubBudget.length > 0){

      $.each($scope.data.TrainingRecomendationSubBudget,function(i,value){

        $scope.data.TrainingRecomendation.total += parseFloat(value.amount);

      });

    }

  }

  $scope.addActivity = function() {

    $('#add-activity-form').validationEngine('attach');

    $scope.activity = {};

    $('#add-activity-modal').modal('show');

  } 

  $scope.saveActivity = function (data) {

    valid = $("#add-activity-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendationSubActivity.push(data);

      $('#add-activity-modal').modal('hide');
      
    }

  }  

  $scope.editActivity = function(index,data) {

    $('#edit-activity-form').validationEngine('attach');

    $scope.activity = {

      index : index,

      date : data.date,

      topics : data.topics,

      speaker : data.speaker,

    };

    $('#edit-activity-modal').modal('show');

  } 

  $scope.updateActivity = function (data) {

    valid = $("#edit-activity-form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendationSubActivity[data.index] = data;

      $('#edit-activity-modal').modal('hide');
    
    }

  }  

  $scope.removeActivity = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationSubActivity.splice(index,1);

      $scope.compute();

    }

  } 

  $scope.addAdmin = function() {

    $('#add-admin-modal').modal('show');

  } 

  $scope.saveAdmin = function () {

    angular.forEach($scope.tAdmin, function(tAdmin, e) {

     if(tAdmin.selected && tAdmin.selecteds != 1) {

        $scope.tAdmin[e].selecteds = 1;

        $scope.data.TrainingRecomendationSubAdministrator.push({

          admin_id : tAdmin.id,

          type        : true,

          admin_name  : tAdmin.admin_name,


        });

      }

    });

    $scope.putIndex();

    $('#add-provider-modal').modal('hide');

  }  

  $scope.deleteAdmin = function(index,data) {

    $scope.data.TrainingRecomendationSubAdministrator.splice(index,1);

    angular.forEach($scope.tAdmin, function(select, s) {
      
      if (select.id == data.provider_id) {

        $scope.tAdmin[s].selected = false;

        $scope.tAdmin[s].selecteds = 0;

      }
  
    });

    $scope.putIndex();

  }

  $scope.putIndex = function(){

    if($scope.data.TrainingRecomendationSubAdministrator.length > 0){

      index = 1;

      $.each($scope.data.TrainingRecomendationSubAdministrator,function(i,value){

        $scope.data.TrainingRecomendationSubAdministrator[i].index = index;

        index += 1;

      });

    }

  }   

  $scope.addSecretary = function() {

    $('#add-secretary-modal').modal('show');

  } 

  $scope.saveSecretary = function () {

    angular.forEach($scope.tSecretary, function(tSecretary, e) {

     if(tSecretary.selected && tSecretary.selecteds != 1) {

        $scope.tSecretary[e].selecteds = 1;

        $scope.data.TrainingRecomendationSubSecretariat.push({

          secretary_id : tSecretary.id,

          type        : true,

          secretary_name  : tSecretary.secretary_name,


        });

      }

    });

    $scope.putIndex1();

    $('#add-provider-modal').modal('hide');

  }  

  $scope.deleteSecretary = function(index,data) {

    $scope.data.TrainingRecomendationSubSecretariat.splice(index,1);

    angular.forEach($scope.tSecretary, function(select, s) {
      
      if (select.id == data.provider_id) {

        $scope.tSecretary[s].selected = false;

        $scope.tSecretary[s].selecteds = 0;

      }
  
    });

    $scope.putIndex1();

  }

  $scope.putIndex1 = function(){

    if($scope.data.TrainingRecomendationSubSecretariat.length > 0){

      index = 1;

      $.each($scope.data.TrainingRecomendationSubSecretariat,function(i,value){

        $scope.data.TrainingRecomendationSubSecretariat[i].index = index;

        index += 1;

      });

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

      $scope.data.TrainingRecomendationRequirement.push(data);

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

      $scope.data.TrainingRecomendationRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingRecomendationRequirement.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.TrainingRecomendation.budget = number_format($scope.data.TrainingRecomendation.budget, 2, '.', '');

      $scope.data.TrainingRecomendation.cost = number_format($scope.data.TrainingRecomendation.cost, 2, '.', '');

      $scope.data.TrainingRecomendation.total_budget = number_format($scope.data.TrainingRecomendation.total_budget, 2, '.', '');

      $('#save').attr('disabled', true);

      TrainingRecomendation.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-title';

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