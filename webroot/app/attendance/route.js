app.config(function($routeProvider) {

  $routeProvider

  .when('/attendance', {

    templateUrl: tmp + 'attendance__index',

    controller: 'AttendanceController',

  });

});


