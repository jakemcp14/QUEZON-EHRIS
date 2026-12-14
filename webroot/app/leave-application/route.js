app.config(function($routeProvider) {

  $routeProvider

  .when('/leave-application', {

    templateUrl: tmp + 'leave_application__index',

    controller: 'LeaveApplicationController',

  })

 .when('/leave-application/add', {

   templateUrl: tmp + 'leave_application__add',

  controller: 'LeaveApplicationAddController',

 })

 .when('/leave-application/edit/:id', {

   templateUrl: tmp + 'leave_application__edit',

   controller: 'LeaveApplicationEditController',

  })

 .when('/leave-application/view/:id', {

    templateUrl: tmp + 'leave_application__view',

    controller: 'LeaveApplicationViewController',

  })

  .when('/admin-leave-application', {

    templateUrl: tmp + 'leave_application__admin_index',

    controller: 'AdminLeaveApplicationController',

  })

  .when('/admin-leave-application/add', {

    templateUrl: tmp + 'leave_application__admin_add',

    controller: 'AdminLeaveApplicationAddController',

  })

  .when('/admin-leave-application/edit/:id', {

    templateUrl: tmp + 'leave_application__admin_edit',

    controller: 'AdminLeaveApplicationEditController',

  })

 .when('/admin-leave-application/view/:id', {

    templateUrl: tmp + 'leave_application__admin_view',

    controller: 'AdminLeaveApplicationViewController',
      
  });

});


