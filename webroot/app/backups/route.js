// libi route

app.config(function($routeProvider) {
  $routeProvider
  .when('/backup', {
    templateUrl: tmp + 'backups__index',
    controller: 'BackupController',
  })

  .when('/backup/view/:id', {
    templateUrl: tmp + 'backups__view',
    controller: 'BackupViewController',
  }); 
});