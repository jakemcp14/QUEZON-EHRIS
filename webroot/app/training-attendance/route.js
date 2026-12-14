app.config(function($routeProvider) {

  $routeProvider

  .when('/training-attendance', {

    templateUrl: tmp + 'training_attendance__index',

    controller: 'TrainingAttendanceController',

  })

      .when('/training-attendance/add', {

    templateUrl: tmp + 'training_attendance__add',

    controller: 'TrainingAttendanceAddController',

  })

    .when('/training-attendance/view/:id', {

    templateUrl: tmp + 'training_attendance__view',

    controller: 'TrainingAttendanceViewController',

  })

    .when('/training-attendance/edit/:id', {

    templateUrl: tmp + 'training_attendance__edit',

    controller: 'TrainingAttendanceEditController',

  })

;

});


