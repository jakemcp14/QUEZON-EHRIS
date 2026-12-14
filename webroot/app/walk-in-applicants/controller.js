app.controller('WalkInApplicantController', function($scope, WalkInApplicant) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    WalkInApplicant.query(options, function(e) {

      if (e.ok) {

        $scope.applicants = e.data;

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
    

      printTable(base + 'print/applicants?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/applicants?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        WalkInApplicant.remove({ id: data.id }, function(e) {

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

app.controller('WalkInApplicantAddController', function($scope, WalkInApplicant, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    WalkInApplicant: {

      date : $scope.today

    },

    WalkInApplicantPds: {},

    WalkInApplicantEmployer : [],

    WalkInApplicantLearning : [],

    WalkInApplicantService : [],

    WalkInApplicantImage : []

  };

  Select.get({code: 'wia-code'}, function(e) {

    $scope.data.WalkInApplicant.reference = e.data;

  });

  Select.get({ code: 'vacant-position' }, function(e) {

    $scope.post_title = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title, function(i,val){

        if(val.id == id){

          $scope.data.WalkInApplicant.position_name = val.value;

        }

      });

    }

  }

  // add learning

  $scope.addLearning = function() {

    $('#learning_form').validationEngine('attach');
    
    $scope.learning = {};

    $('#add-learning-modal').modal('show');

  }
  
  $scope.saveLearning = function(data) {

    valid = $("#learning_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantLearning.push(data);
      
      $('#add-learning-modal').modal('hide');

    }

  }

  $scope.editLearning = function(index,data) {

    $('#edit_learning_form').validationEngine('attach');
    
    $scope.learning = {

      index       : index,

      name        : data.name,

      start_date  : data.start_date,

      end_date    : data.end_date,

      hours       : data.hours,

      type        : data.type,

      conducted   : data.conducted,

    };

    $('#edit-learning-modal').modal('show');

  }
  
  $scope.updateLearning = function(data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }
  
  $scope.removeLearning = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.WalkInApplicantLearning.splice(index,1);

    }

  }

  // add  service eligibility

  $scope.addService = function() {

    $('#service_form').validationEngine('attach');
    
    $scope.service = {};

    $('#add-service-modal').modal('show');

  }
  
  $scope.saveService = function(data) {

    valid = $("#service_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantService.push(data);
      
      $('#add-service-modal').modal('hide');

    }

  }

  $scope.editService = function(index,data) {

    $('#edit_service_form').validationEngine('attach');
    
    data.index = index;

    $scope.service = {

      index           : index,

      service         : data.service,

      rating          : data.rating,

      date            : data.date,

      place           : data.place,

      license_number  : data.license_number,

      date_validity   : data.date_validity

    };

    $('#edit-service-modal').modal('show');

  }
  
  $scope.updateService = function(data) {

    valid = $("#edit_service_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantService[data.index] = data;
      
      $('#edit-service-modal').modal('hide');

    }

  }
  
  $scope.removeService = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.WalkInApplicantService.splice(index,1);

    }

  }

  $scope.addWork = function() {

    $('#work_form').validationEngine('attach');
    
    $scope.work = {};

    $('#add-work-modal').modal('show');

  }
  
  $scope.saveWork = function(data) {

    valid = $("#work_form").validationEngine('validate');

    if(valid){

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.WalkInApplicantEmployer.push(data);
      
      $('#add-work-modal').modal('hide');

    }

  }

  $scope.editWork = function(index,data) {

    $('#edit_work_form').validationEngine('attach');
    
    data.index = index;

    $scope.work = data;

    $('#edit-work-modal').modal('show');

  }
  
  $scope.updateWork = function(data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if(valid){

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.WalkInApplicantEmployer[data.index] = data;
      
      $('#edit-work-modal').modal('hide');

    }

  }
  
  $scope.removeWork = function(index) {

    $scope.data.WalkInApplicantEmployer.splice(index,1);

  }

  $scope.btnStatus = 0;

  $scope.saveImages = function (files) {

    if(files !== undefined){

      if(files.length > 0){

        $scope.data.WalkInApplicantImage.push({

          images  : $scope.files,

        });  

      }

    }

  } 

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({code: 'wia-code'}, function(e) {

        $scope.data.WalkInApplicant.reference = e.data;

        WalkInApplicant.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/walk-in-applicants';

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

app.controller('WalkInApplicantViewController', function($scope, WalkInApplicant, WalkInApplicationShortlist, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.shortlist = function(data){

    bootbox.confirm('Are you sure you want to shortlist application ' +  data.reference + '?', function(e){

      if(e) {

        WalkInApplicationShortlist.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/walk-in-applicants';

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  // load 

  $scope.load = function() {

    WalkInApplicant.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.applicantImage = e.applicantImage;

    });

  }

  $scope.load();

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        WalkInApplicant.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/walk-in-applicants";

          }

        });

      }

    });

  }

});

app.controller('WalkInApplicantEditController', function($scope, WalkInApplicant,ApplicantImage,ApplicantRemoveImage,Select,$routeParams) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    WalkInApplicant: {},

    WalkInApplicantPds: {},

    WalkInApplicantEmployer : [],

    WalkInApplicantLearning : [],

    WalkInApplicantService : [],

    WalkInApplicantImage : []

  };

  // load 

  $scope.load = function() {

    WalkInApplicant.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.applicantImage = e.applicantImage;

    });

  }

  $scope.load();

  Select.get({ code: 'vacant-position' }, function(e) {

    $scope.post_title = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.post_title.length > 0){

      $.each($scope.post_title, function(i,val){

        if(val.id == id){

          $scope.data.WalkInApplicant.position_name = val.value;

        }

      });

    }

  }

  // add  service eligibility

  $scope.addService = function() {

    $('#service_form').validationEngine('attach');
    
    $scope.service = {};

    $('#add-service-modal').modal('show');

  }
  
  $scope.saveService = function(data) {

    valid = $("#service_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantService.push(data);
      
      $('#add-service-modal').modal('hide');

    }

  }

  $scope.editService = function(index,data) {

    $('#edit_service_form').validationEngine('attach');
    
    data.index = index;

    $scope.service = {

      index           : index,

      service         : data.service,

      rating          : data.rating,

      date            : data.date,

      place           : data.place,

      license_number  : data.license_number,

      date_validity   : data.date_validity

    };

    $('#edit-service-modal').modal('show');

  }
  
  $scope.updateService = function(data) {

    valid = $("#edit_service_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantService[data.index] = data;
      
      $('#edit-service-modal').modal('hide');

    }

  }
  
  $scope.removeService = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.WalkInApplicantService.splice(index,1);

    }

  }

  // add learning

  $scope.addLearning = function() {

    $('#learning_form').validationEngine('attach');
    
    $scope.learning = {};

    $('#add-learning-modal').modal('show');

  }
  
  $scope.saveLearning = function(data) {

    valid = $("#learning_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantLearning.push(data);
      
      $('#add-learning-modal').modal('hide');

    }

  }

  $scope.editLearning = function(index,data) {

    $('#edit_learning_form').validationEngine('attach');
    
    $scope.learning = {

      index       : index,

      name        : data.name,

      start_date  : data.start_date,

      end_date    : data.end_date,

      hours       : data.hours,

      type        : data.type,

      conducted   : data.conducted,

    };

    $('#edit-learning-modal').modal('show');

  }
  
  $scope.updateLearning = function(data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if(valid){

      $scope.data.WalkInApplicantLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }
  
  $scope.removeLearning = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.WalkInApplicantLearning.splice(index,1);

    }

  }

  $scope.addWork = function() {

    $('#work_form').validationEngine('attach');
    
    $scope.work = {};

    $('#add-work-modal').modal('show');

  }
  
  $scope.saveWork = function(data) {

    valid = $("#work_form").validationEngine('validate');

    if(valid){

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.WalkInApplicantEmployer.push(data);
      
      $('#add-work-modal').modal('hide');

    }

  }

  $scope.editWork = function(index,data) {

    $('#edit_work_form').validationEngine('attach');
    
    data.index = index;

    $scope.work = data;

    $('#edit-work-modal').modal('show');

  }
  
  $scope.updateWork = function(data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if(valid){

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.WalkInApplicantEmployer[data.index] = data;
      
      $('#edit-work-modal').modal('hide');

    }

  }
  
  $scope.removeWork = function(index) {

    $scope.data.WalkInApplicantEmployer.splice(index,1);

  }

  $scope.btnStatus = 0;

  $scope.addImage = function() {

    $scope.WalkInApplicantImage = [];

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.WalkInApplicantImage = [];

    angular.forEach(files, function(file, e){

      $scope.WalkInApplicantImage.push({

        images    : file.name,

        application_id : $scope.id,

        url       : file.url,

        _file     : file._file,

        $$hashKey : file.$$hashKey

      });

    });
    
    ApplicantImage.save($scope.WalkInApplicantImage, function(e) {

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

        ApplicantRemoveImage.delete({ id: image.id }, function(e) {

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


  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      WalkInApplicant.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/walk-in-applicants';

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

