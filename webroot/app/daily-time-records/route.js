app.config(function($routeProvider) {
 
  $routeProvider
 
  .when('/daily-time-records', {
 
    templateUrl: tmp + 'daily_time_records__index',
 
    controller: 'DailyTimeRecordController',
 
  })
 
  .when('/daily-time-record/add', {
 
    templateUrl: tmp + 'daily_time_records__add',
 
    controller: 'DailyTimeRecordAddController',
 
  })
 
  .when('/daily-time-record/edit/:id', {
 
    templateUrl: tmp + 'daily_time_records__edit',
 
    controller: 'DailyTimeRecordEditController',
 
  })
 
  .when('/daily-time-record/view/:id', {
 
    templateUrl: tmp + 'daily_time_records__view',
 
    controller: 'DailyTimeRecordViewController',
 
  });

});