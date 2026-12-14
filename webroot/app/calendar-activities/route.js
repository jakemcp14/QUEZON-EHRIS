app.config(function($routeProvider) {

  $routeProvider

    .when('/calendar-activities', {

    templateUrl: tmp + 'calendar_activities__index',

    controller: 'CalendarController',

  });

});


