app.controller('PublicationVacantPositionController', function($scope, PublicationVacantPosition) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PublicationVacantPosition.query(options, function(e) {

      if (e.ok) {

        $scope.vacant_post = e.data;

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
    

      printTable(base + 'print/publication_vacant_position?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/publication_vacant_position?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.offices +' ?', function(c) {

      if (c) {

        PublicationVacantPosition.remove({ id: data.id }, function(e) {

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

app.controller('PublicationVacantPositionAddController', function($scope, PublicationVacantPosition, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    PublicationVacantPosition : {},

    PublicationVacantPositionImage :[]

  }

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'plantilla-position' }, function(e) {

    $scope.post_title = e.data;

  });

  Select.get({ code: 'item_number' }, function(e) {

    $scope.number = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

    $scope.grade = e.data;

  });

  $scope.getSalary = function (){

  	if($scope.grade.length > 0){

  		$.each($scope.grade,function(i,value){

  			if($scope.data.PublicationVacantPosition.PlantillaSalaryScheduleId == value.id){

			    if($scope.data.PublicationVacantPosition.steps == '1'){

			      $scope.data.PublicationVacantPosition.salary = value.level1;

			    }else if($scope.data.PublicationVacantPosition.steps == '2'){

			      $scope.data.PublicationVacantPosition.salary = value.level2;

			    }else if($scope.data.PublicationVacantPosition.steps == '3'){

			      $scope.data.PublicationVacantPosition.salary = value.level3;

			    }else if($scope.data.PublicationVacantPosition.steps == '4'){

			      $scope.data.PublicationVacantPosition.salary = value.level4;

			    }else if($scope.data.PublicationVacantPosition.steps == '5'){

			      $scope.data.PublicationVacantPosition.salary = value.level5;

			    }else if($scope.data.PublicationVacantPosition.steps == '6'){

			      $scope.data.PublicationVacantPosition.salary = value.level6;

			    }else if($scope.data.PublicationVacantPosition.steps == '7'){

			      $scope.data.PublicationVacantPosition.salary = value.level7;

			    }else if($scope.data.PublicationVacantPosition.steps == '8'){

            $scope.data.PublicationVacantPosition.salary = value.step8;

          }

  			}

  		});

  	}

  }

  $scope.saveImages = function (files) {

    if(files !== undefined){

      if(files.length > 0){

        $scope.data.PublicationVacantPositionImage.push({

          images  : $scope.files,

        });  

      }

    }

  }  

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.PublicationVacantPosition.salary = number_format($scope.data.PublicationVacantPosition.salary, 2, '.', '');

      PublicationVacantPosition.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/publication-vacant-positions';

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

app.controller('PublicationVacantPositionViewController', function($scope, PublicationVacantPosition, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

  PublicationVacantPosition.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.positionImage = e.positionImage;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.offices +' ?', function(c) {

      if (c) {

        PublicationVacantPosition.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/publication-vacant-positions";

          }

        });

      }

    });

  } 

 ;

});

app.controller('PublicationVacantPositionEditController', function($scope, PublicationVacantPosition,PublicationVacantPositionImage,PublicationVacantPositionRemoveImage, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    PublicationVacantPosition : {},

    PublicationVacantPositionImage :[]

  }

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'plantilla-position' }, function(e) {

    $scope.post_title = e.data;

  });

  Select.get({ code: 'item_number' }, function(e) {

    $scope.number = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

    $scope.grade = e.data;

  });

  $scope.getSalary = function (){

  	if($scope.grade.length > 0){

  		$.each($scope.grade,function(i,value){

  			if($scope.data.PublicationVacantPosition.PlantillaSalaryScheduleId == value.id){

			    if($scope.data.PublicationVacantPosition.steps == '1'){

            $scope.data.PublicationVacantPosition.salary = value.level1;

          }else if($scope.data.PublicationVacantPosition.steps == '2'){

            $scope.data.PublicationVacantPosition.salary = value.level2;

          }else if($scope.data.PublicationVacantPosition.steps == '3'){

            $scope.data.PublicationVacantPosition.salary = value.level3;

          }else if($scope.data.PublicationVacantPosition.steps == '4'){

            $scope.data.PublicationVacantPosition.salary = value.level4;

          }else if($scope.data.PublicationVacantPosition.steps == '5'){

            $scope.data.PublicationVacantPosition.salary = value.level5;

          }else if($scope.data.PublicationVacantPosition.steps == '6'){

            $scope.data.PublicationVacantPosition.salary = value.level6;

          }else if($scope.data.PublicationVacantPosition.steps == '7'){

            $scope.data.PublicationVacantPosition.salary = value.level7;

          }else if($scope.data.PublicationVacantPosition.steps == '8'){

            $scope.data.PublicationVacantPosition.salary = value.step8;

          }

  			}

  		});

  	}

  }

  $scope.load = function() {

    PublicationVacantPosition.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.positionImage = e.positionImage;

    });

  }

  $scope.load();

  $scope.addImage = function() {

    $scope.BankAccountImage = [];

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.PublicationVacantPositionImage = [];

    angular.forEach(files, function(file, e){

      $scope.PublicationVacantPositionImage.push({

        images    : file.name,

        position_id: $scope.id,

        url       : file.url,

        _file     : file._file,

        $$hashKey : file.$$hashKey

      });

    });
    
    PublicationVacantPositionImage.save($scope.PublicationVacantPositionImage, function(e) {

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

        PublicationVacantPositionRemoveImage.delete({ id: image.id }, function(e) {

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

      $scope.data.PublicationVacantPosition.salary = number_format($scope.data.PublicationVacantPosition.salary, 2, '.', '');

      PublicationVacantPosition.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/publication-vacant-positions';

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

app.controller('PublicationVacantPositionRegisterController', function($scope, PublicationVacantPosition) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PublicationVacantPosition.query(options, function(e) {

      if (e.ok) {

        $scope.vacant_post = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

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
    

      printTable(base + 'print/publication_vacant_position?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/publication_vacant_position?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.offices +' ?', function(c) {

      if (c) {

        PublicationVacantPosition.remove({ id: data.id }, function(e) {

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

app.controller('PublicationVacantPositionViewRegisterController', function($scope, PublicationVacantPosition,PublicationVacantPositionSubmit, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

  PublicationVacantPosition.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.positionImage = e.positionImage;

    });

  }

  $scope.load();

  $scope.submit = function() {

    bootbox.confirm('Are you sure you want to submit application to this position with your updated profiling ?', function(c) {

      if (c) {

        PublicationVacantPositionSubmit.update({ id: $scope.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/publication-vacant-positions-register";

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      }

    });

  } 

  $scope.print = function(id){
  
    printTable(base + 'print/publication_vacant_position_view/' + $scope.id);

  }

});

