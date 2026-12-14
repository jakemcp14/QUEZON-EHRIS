app.config(function($routeProvider) {

  $routeProvider

  .when('/leave-stations', {

    templateUrl: tmp +'leave_stations__index',

    controller: 'LeaveStationsController',

  })

  .when('/leave-stations/add', {

    templateUrl: tmp + 'leave_stations__add',

    controller: 'LeaveStationsAddController',

  })

  .when('/leave-stations/edit/:id', {

    templateUrl: tmp + 'leave_stations__edit',

    controller: 'LeaveStationsEditController',

  })

  .when('/leave-stations/view/:id', {

    templateUrl: tmp + 'leave_stations__view',

    controller: 'LeaveStationsViewController',

  })

  .when('/admin-leave-stations', {

    templateUrl: tmp +'leave_stations__admin_index',

    controller: 'AdminLeaveStationsController',

  })

  .when('/admin-leave-stations/add', {

    templateUrl: tmp + 'leave_stations__admin_add',

    controller: 'AdminLeaveStationsAddController',

  })

  .when('/admin-leave-stations/edit/:id', {

    templateUrl: tmp + 'leave_stations__admin_edit',

    controller: 'AdminLeaveStationsEditController',

  })

  .when('/admin-leave-stations/view/:id', {

    templateUrl: tmp + 'leave_stations__admin_view',

    controller: 'AdminLeaveStationsViewController',

  });

});