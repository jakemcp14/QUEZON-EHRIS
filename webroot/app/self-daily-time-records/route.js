app.config(function($routeProvider) {
 
  $routeProvider
 
  .when('/self-daily-time-records', {
 
    templateUrl: tmp + 'self_daily_time_records__index',
 
    controller: 'SelfDailyTimeRecordController',
 
  })
 
  .when('/self-daily-time-record/view/:id', {
 
    templateUrl: tmp + 'self_daily_time_records__view',
 
    controller: 'SelfDailyTimeRecordViewController',
 
  });

});