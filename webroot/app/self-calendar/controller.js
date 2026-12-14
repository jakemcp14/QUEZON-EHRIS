app.controller('SelfCalendarController', function($scope, CalendarActivity,Activity, $compile, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load users

  $scope.getCalendar = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CalendarActivity.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

      }

    });

  }

  // load data

  $scope.getActivity = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Activity.query(options, function(e) {

      if (e.ok) {

        $scope.activities = e.data;

      
        

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.getCalendar();

    $scope.getActivity();

  }

  $scope.load();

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

      $scope.getActivity({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.getActivity({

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

    $scope.getActivity({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.printActivity = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/activities?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/activities?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Activity.remove({ id: data.id }, function(e) {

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

  $scope.eventRender = function( event, element, view ) { 

    element.attr({'tooltip': event.title,'tooltip-append-to-body': true});

    $compile(element)($scope);

  };

    
  $scope.print = function(){
  
    date = '';
  
    printTable(base + 'print/calendar');
  
  } 

  
  Select.get({ code: "holidays" }, function (e) {
    $scope.activities_date = e.data;
  });


});

app.controller('SelfCalendarViewAgencyLevelAwardController', function($scope, SelfAgencyLevelAward,AgencyLevelAwardSubImage,AgencyLevelAwardSubRemoveImage,AgencyLevelAwardJoin,AgencyLevelAwardUnjoin,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    SelfAgencyLevelAward.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.incentiveImage = e.incentiveImage;

    });

  }

  $scope.load();

  $scope.addImage = function(data) {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $scope.nominee_id = data.id;

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.AgencyLevelAwardSubImage = [];

    angular.forEach(files, function(file, e){

      $scope.AgencyLevelAwardSubImage.push({

        images                 : file.name,

        nomination_id          : $scope.id,

        nominee_id             : $scope.nominee_id,

        url                    : file.url,

        _file                  : file._file,

        $$hashKey              : file.$$hashKey

      });

    });
    
    AgencyLevelAwardSubImage.save($scope.AgencyLevelAwardSubImage, function(e) {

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

        AgencyLevelAwardSubRemoveImage.delete({ id: image.id }, function(e) {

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

  $scope.join = function(data){

    bootbox.confirm('Are you sure you want to join ' +  data.AgencyLevelAward.code + '?', function(e){

      if(e) {

        AgencyLevelAwardJoin.get({id:data.AgencyLevelAward.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

          }else{

            $scope.load();

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.unjoin = function(data){  

    bootbox.confirm('Are you sure you want to unjoin ' +  data.AgencyLevelAward.code + '?', function(b){

      if(b) {

        AgencyLevelAwardUnjoin.update({id:data.AgencyLevelAward.id},$scope.data, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

            $scope.load();

          }else{

            $scope.load();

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

app.controller('SelfCalendarViewIncentiveController', function($scope, SelfIncentive,IncentiveJoin,IncentiveUnjoin,TrainingRecomendation,TrainingNominationApprove,TrainingNominationDisapprove,IncentiveSubImage,IncentiveSubRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    SelfIncentive.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.incentiveImage = e.incentiveImage;

    });

  }

  $scope.load();

  $scope.addImage = function(data) {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $scope.nominee_id = data.id;

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.IncentiveSubImage = [];

    angular.forEach(files, function(file, e){

      $scope.IncentiveSubImage.push({

        images                 : file.name,

        nomination_id          : $scope.id,

        nominee_id             : $scope.nominee_id,

        url                    : file.url,

        _file                  : file._file,

        $$hashKey              : file.$$hashKey

      });

    });
    
    IncentiveSubImage.save($scope.IncentiveSubImage, function(e) {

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

        IncentiveSubRemoveImage.delete({ id: image.id }, function(e) {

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

  $scope.join = function(data){

    bootbox.confirm('Are you sure you want to join ' +  data.Incentive.code + '?', function(e){

      if(e) {

        IncentiveJoin.get({id:data.Incentive.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

          }else{

            $scope.load();

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.unjoin = function(data){  

    bootbox.confirm('Are you sure you want to unjoin ' +  data.Incentive.code + '?', function(b){

      if(b) {

        IncentiveUnjoin.update({id:data.Incentive.id},$scope.data, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

            $scope.load();

          }else{

            $scope.load();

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

app.controller('SelfCalendarViewNationalAwardController', function($scope, SelfNationalAward,NationalAwardNominationSubImage,NationalAwardNominationSubRemoveImage,NationalAwardJoin,NationalAwardUnjoin,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    SelfNationalAward.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.incentiveImage = e.incentiveImage;

    });

  }

  $scope.load();

  $scope.addImage = function(data) {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $scope.nominee_id = data.id;

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.NationalAwardNominationSubImage = [];

    angular.forEach(files, function(file, e){

      $scope.NationalAwardNominationSubImage.push({

        images                 : file.name,

        national_award_id      : $scope.id,

        nominee_id             : $scope.nominee_id,

        url                    : file.url,

        _file                  : file._file,

        $$hashKey              : file.$$hashKey

      });

    });
    
    NationalAwardNominationSubImage.save($scope.NationalAwardNominationSubImage, function(e) {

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

        NationalAwardNominationSubRemoveImage.delete({ id: image.id }, function(e) {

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

  $scope.join = function(data){

    bootbox.confirm('Are you sure you want to join ' +  data.NationalAward.code + '?', function(e){

      if(e) {

        NationalAwardJoin.get({id:data.NationalAward.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

          }else{

            $scope.load();

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.unjoin = function(data){  

    bootbox.confirm('Are you sure you want to unjoin ' +  data.NationalAward.code + '?', function(b){

      if(b) {

        NationalAwardUnjoin.update({id:data.NationalAward.id},$scope.data, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

            $scope.load();

          }else{

            $scope.load();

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

app.controller('SelfCalendarViewController', function($scope, SelfTrainingNomination,TrainingRecomendation,TrainingNominationApprove,TrainingNominationDisapprove,TrainingJoin,TrainingUnjoin,TrainingNominationSubImage,TrainingNominationSubRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    SelfTrainingNomination.get({ id: $scope.id }, function(e) {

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

  $scope.addImage = function(data) {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $scope.nominee_id = data.id;

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.TrainingNominationSubImage = [];

    angular.forEach(files, function(file, e){

      $scope.TrainingNominationSubImage.push({

        images                 : file.name,

        training_attendance_id : $scope.id,

        nominee_id             : $scope.nominee_id,

        url                    : file.url,

        _file                  : file._file,

        $$hashKey              : file.$$hashKey

      });

    });
    
    TrainingNominationSubImage.save($scope.TrainingNominationSubImage, function(e) {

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

  $scope.join = function(data){

    bootbox.confirm('Are you sure you want to join ' +  data.TrainingRecomendation.reference + '?', function(e){

      if(e) {

        TrainingJoin.get({id:data.TrainingRecomendation.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

          }else{

            $scope.load();

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.unjoin = function(data){  

    bootbox.confirm('Are you sure you want to unjoin ' +  data.TrainingRecomendation.reference + '?', function(b){

      if(b) {

        TrainingUnjoin.update({id:data.TrainingRecomendation.id},$scope.data, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

            $scope.load();

          }else{

            $scope.load();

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