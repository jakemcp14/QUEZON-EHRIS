app.controller('ProfileController', function($scope, Profile) {

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Profile.query(options, function(e) {

      if (e.ok) {

        $scope.data = e.data;

        $scope.profileImage = e.profileImage;
      }

    });

  }

  $scope.load();

});

app.controller('ProfileEditController', function($scope, Profile,ProfileImage,ProfileRemoveImage, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    User: {},

    Profile: {},

    ProfilePds: {},

    ProfileEmployer : [],

    ProfileLearning : [],

    ProfileService : [],

    ProfileImage : []

  };

  // load 

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Profile.query(options, function(e) {

      if (e.ok) {

        $scope.data = e.data;

        $scope.profileImage = e.profileImage;

      }

    });

  }

  $scope.load();

  // add  service eligibility

  $scope.addService = function() {

    $('#service_form').validationEngine('attach');
    
    $scope.service = {};

    $('#add-service-modal').modal('show');

  }
  
  $scope.saveService = function(data) {

    valid = $("#service_form").validationEngine('validate');

    if(valid){

      $scope.data.ProfileService.push(data);
      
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

      $scope.data.ProfileService[data.index] = data;
      
      $('#edit-service-modal').modal('hide');

    }

  }
  
  $scope.removeService = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.ProfileService.splice(index,1);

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

      $scope.data.ProfileLearning.push(data);
      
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

      $scope.data.ProfileLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }
  
  $scope.removeLearning = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.ProfileLearning.splice(index,1);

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

      $scope.data.ProfileEmployer.push(data);
      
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

      $scope.data.ProfileEmployer[data.index] = data;
      
      $('#edit-work-modal').modal('hide');

    }

  }
  
  $scope.removeWork = function(index) {

    $scope.data.ProfileEmployer.splice(index,1);

  }

  $scope.btnStatus = 0;

  $scope.addImage = function() {

    $scope.ProfileImage = [];

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.ProfileImage = [];

    angular.forEach(files, function(file, e){

      $scope.ProfileImage.push({

        images    : file.name,

        application_id : $scope.id,

        url       : file.url,

        _file     : file._file,

        $$hashKey : file.$$hashKey

      });

    });
    
    ProfileImage.save($scope.ProfileImage, function(e) {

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

        ProfileRemoveImage.delete({ id: image.id }, function(e) {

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

      Profile.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/profile';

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
