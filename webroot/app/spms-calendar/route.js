app.config(function($routeProvider) {

  $routeProvider

    .when('/spms-calendar', {

    templateUrl: tmp + 'spms_calendar__index',

    controller: 'SpmsCalendarController',

  })

  .when('/spms-calendar/add', {

    templateUrl: tmp + 'spms_calendar__add',

    controller: 'SpmsCalendarAddController',

  })

  .when('/spms-calendar/view/:id', {

    templateUrl: tmp + 'spms_calendar__view',

    controller: 'SpmsCalendarViewController',

  })

  .when('/spms-calendar/edit/:id', {

    templateUrl: tmp + 'spms_calendar__edit',

    controller: 'SpmsCalendarEditController',

  });

});


