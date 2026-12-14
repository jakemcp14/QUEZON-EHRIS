// libi controller
app.controller('BackupController', function($scope, Backup, BackupNew){

  $('.datepicker').datepicker({format: 'yyyy-mm-dd', autoclose: true,today: true,

  todayHighlight: true,});

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Backup.query(options, function(e) {

      $scope.datas = e.datas;

      // paginator

      $scope.paginator = e.paginator;

      $scope.pages = paginator($scope.paginator, 5);

    });

  };

  $scope.load();
  
  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0) $scope.load({date: search});

    else $scope.load();

  }

  $scope.newBackup = function(){

    bootbox.confirm('Are you sure you want to create a new backup?', function(e){
  
      if(e) {
  
        BackupNew.get(function(e){
  
          if(e.ok){
  
            $scope.load();
  
            $.gritter.add({
  
              title: 'Successful!',
  
              text: e.msg
  
            });
  
            window.location = "#/backup/view/"+e.data;
  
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

  $scope.remove = function(data, index) {

    bootbox.confirm('Are you sure you want to delete backup file <strong>' + data.date + '</strong>?', function(b) {

      if (b) {
        Backup.remove({id: data.id }, function(e) {
          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.datas.splice(index, 1);

          } else {

            $.gritter.add({

              title: 'Warning! engk!',

              text: e.msg

            });

          }

        });

      }

    });

  }
 
});

app.controller('BackupViewController', function($scope, Backup, Restore, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Backup.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.restore = function(batch, index){

    if(typeof $scope.data.BackupFileSub[index] !== 'undefined' && $scope.data.BackupFileSub[index] !== null) {
      
      bootbox.confirm('Are you sure you want to restore data of this file?', function(e){

        if(e) {

          $('#loader-container').show();

          Restore.get({id : $scope.id ,batch : batch},function(e){

            if(e.ok){

              $('#loader-container').hide();

              $.gritter.add({

                title: 'Successful!',

                text: 'Data has been successfully restored.'

              });

              $scope.load();

            }

          });

        }

      });

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Please download data and reload first before restoring.'

      });

    }

  }

  $scope.remove = function(data, index) {

    bootbox.confirm('Are you sure you want to delete backup file <strong>' + data.filename + '</strong>?', function(b) {

      if (b) {

        Backup.remove({

          id: data.id

        }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.datas.splice(index, 1);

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