app.controller('SuppliersController', function($scope, Supplier) {

  $scope.today     = Date.parse('today').toString('mm/dd/yyyy');

  $('.datepicker').datepicker({format: 'mm/dd/yyyy', autoclose: true});

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ? options : {};

    Supplier.query(options, function(e) {

      if (e.ok) {

        $scope.suppliers = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  };

  $scope.load();

  $scope.searchy = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

        business_category : $scope.business_category,

        business_type : $scope.business_type,

        status : $scope.status,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

        business_category : $scope.business_category,

        business_type : $scope.business_type,

        status : $scope.status,

      });

    }

  }

  $scope.advanceSearch = false;

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'mm-dd-yyyy'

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

      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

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

    }else if (search.filterBy == 'custom-range') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'business-category') {

      $scope.business_category = search.business_category;

      $scope.load({

        business_category: $scope.business_category

      });

    } else if (search.filterBy == 'business-type') {

      $scope.business_type = search.business_type;

      $scope.load({

        business_type: $scope.business_type

      });

    } else if (search.filterBy == 'status') {

      $scope.status = search.status;

      $scope.load({

        status: $scope.status

      });

    } 

    $('#advance-search-modal').modal('hide');

  }
  
  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/supplier?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/supplier?print=1');

    }

  }

});

app.controller('SuppliersAddController', function($scope, Supplier, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Supplier : {

      date : $scope.today

    },

  };

  Select.get({ code: 'supplier-code' },function(e) {

    $scope.data.Supplier.supplier_no = e.data;

  });

  Select.get({code: 'users-info'}, function(e){

    $scope.data.Supplier.prepared_by = e.data.value;

  });

  $scope.saveImages = function (files) {

    if(typeof files == 'undefined'){

      $scope.save();

    }else if(files.length > 0){

      $scope.data.SupplierImage.push({

        images  : $scope.files,

      }); 

      $scope.save(); 

    }

  } 

  $scope.save = function(data){ 
  
    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'supplier-code' },function(e) {

        $scope.data.Supplier.supplier_no = e.data;

        $('#save').attr('disabled', true);

        Supplier.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

             window.location = '#/registry-of-supplier'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg
            });

            $('#save').attr('disabled', false);

          }

        });

      });

    }

  }

});

app.controller('SuppliersViewController', function($scope, $routeParams, Supplier) {

  $scope.id = $routeParams.id;

  // load inventories
  $scope.load = function() {
    
    Supplier.get({ id: $scope.id }, function(e) {
      
      $scope.data = e.data;

      $scope.prImage = e.images;
      
    });
    
  }

  $scope.load();

});

app.controller('SuppliersEditController', function($scope, $routeParams,SupplierDeleteImage,SupplierImage, Supplier, Select) {

  $("#form").validationEngine('attach');
  
  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Supplier : {},

  };

  $scope.load = function() {

    Supplier.get({ id: $scope.id }, function(e) {

      if (e.ok){

        $scope.data = e.data;

        $scope.prImage = e.images;

      }

    });

  }

  $scope.load();

  $scope.addImage = function() {

    $scope.prImage = [];

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  }

  $scope.saveImages = function (files) {

    $scope.SupplierImage = [];

    angular.forEach(files, function(file, e){

      $scope.SupplierImage.push({

        images      : file.name,

        supplier_id : $scope.id,

        url        :  file.url,

        _file     : file._file,

        $$hashKey : file.$$hashKey

      });

    });
    
    SupplierImage.save($scope.SupplierImage, function(e) {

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

        SupplierDeleteImage.delete({ id: image.id }, function(e) {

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

    if(valid){

      Supplier.update({ id: $scope.id }, $scope.data, function(e) {

        if(e.ok){

          $.gritter.add({

            title: 'Successful!',

            text:  'Supplier has been updated.'

          });

          window.location = '#/registry-of-supplier'; 

        }

      });

    }

  }

}); 

