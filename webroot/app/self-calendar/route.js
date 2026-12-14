app.config(function($routeProvider) {

  $routeProvider

  .when('/self-calendar', {

    templateUrl: tmp + 'self_calendar__index',

    controller: 'SelfCalendarController',

  })

 .when('/self-calendar/view-agency-level-award/:id', {

    templateUrl: tmp + 'self_calendar__view_agency_level_award',

    controller: 'SelfCalendarViewAgencyLevelAwardController',

  })

 .when('/self-calendar/view-incentives/:id', {

    templateUrl: tmp + 'self_calendar__view_incentives',

    controller: 'SelfCalendarViewIncentiveController',

  })
  
 .when('/self-calendar/view-national-award/:id', {

    templateUrl: tmp + 'self_calendar__view_national_award',

    controller: 'SelfCalendarViewNationalAwardController',

  })

 .when('/self-calendar/view/:id', {

    templateUrl: tmp + 'self_calendar__view',

    controller: 'SelfCalendarViewController',

  });

});


