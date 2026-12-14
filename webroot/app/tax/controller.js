app.controller('TaxController', function($scope, Tax) {

  // load phils
  
  $scope.load = function(options) {
  
    options = typeof options !== 'undefined' ?  options : {};
  
    Tax.query(options, function(e) {
  
      if (e.ok) {

        $scope.datas = e.data;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  // remove tax

  $scope.remove = function(tax) {

    bootbox.confirm('Are you sure you want to delete this ?', function(c) {

      if (c) {

        Tax.remove({ id: tax.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.print = function(){

    printTable(base + 'print/tax');

  }

});

app.controller('TaxAddController', function($scope, Tax) {

  $('#form').validationEngine('attach');

  $scope.data = {

    Tax : {},

    TaxSub : []

  }

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      if($scope.record.percent > 0){

        $scope.record.description = '+ ' + $scope.record.percent + '% over P ' + $scope.record.range_from;

      }else{

        $scope.record.description = null;

      }

      $scope.record.range_from = number_format($scope.record.range_from, 2, '.', '');

      $scope.record.range_to = number_format($scope.record.range_to, 2, '.', '');

      $scope.record.tax = number_format($scope.record.tax, 2, '.', '');

      $scope.data.TaxSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      if($scope.record.percent > 0){

        $scope.record.description = '+ ' + $scope.record.percent + '% over P ' + $scope.record.range_from;

      }else{

        $scope.record.description = null;

      }

      $scope.record.range_from = number_format($scope.record.range_from, 2, '.', '');

      $scope.record.range_to = number_format($scope.record.range_to, 2, '.', '');

      $scope.record.tax = number_format($scope.record.tax, 2, '.', '');

      $scope.data.TaxSub[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.TaxSub.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Tax.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/tax';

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

app.controller('TaxEditController', function($scope, $routeParams, Tax) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  $scope.data = {

    Tax : {},

    TaxSub : []

  }

  // load 

  $scope.load = function() {

    Tax.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      if($scope.record.percent > 0){

        $scope.record.description = '+ ' + $scope.record.percent + '% over P ' + $scope.record.range_from;

      }else{

        $scope.record.description = null;

      }

      $scope.record.range_from = number_format($scope.record.range_from, 2, '.', '');

      $scope.record.range_to = number_format($scope.record.range_to, 2, '.', '');

      $scope.record.tax = number_format($scope.record.tax, 2, '.', '');

      $scope.data.TaxSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      if($scope.record.percent > 0){

        $scope.record.description = '+ ' + $scope.record.percent + '% over P ' + $scope.record.range_from;

      }else{

        $scope.record.description = null;

      }

      $scope.record.range_from = number_format($scope.record.range_from, 2, '.', '');

      $scope.record.range_to = number_format($scope.record.range_to, 2, '.', '');

      $scope.record.tax = number_format($scope.record.tax, 2, '.', '');

      $scope.data.TaxSub[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.TaxSub.splice(index,1);

  }


  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.Tax.edit = 'edit';

      Tax.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/tax';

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

app.controller('TaxViewController', function($scope, $routeParams, Tax) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function() {

    Tax.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();


  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.type +' ?', function(c) {

      if (c) {

        Tax.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/tax";

          }

        });

      }

    });

  } 

});