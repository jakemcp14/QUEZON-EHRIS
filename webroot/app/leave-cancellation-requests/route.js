app.config(function($routeProvider) {

  $routeProvider

  .when('/leave-cancellation-requests', {

    templateUrl: tmp + 'leave_cancellation_requests__index',

    controller: 'LeaveCancellationRequestController',

     resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

  .when('/leave-cancellation-requests/add', {

     templateUrl: tmp + 'leave_cancellation_requests__add',

     controller: 'LeaveCancellationRequestAddController',

  })

  .when('/leave-cancellation-requests/view/:id', {

    templateUrl: tmp + 'leave_cancellation_requests__view',

    controller: 'LeaveCancellationRequestViewController',

  })

  .when('/leave-cancellation-requests/edit/:id', {

    templateUrl: tmp + 'leave_cancellation_requests__edit',

    controller: 'LeaveCancellationRequestEditController',

  })

  .when('/admin-leave-cancellation-requests', {

    templateUrl: tmp + 'leave_cancellation_requests__admin_index',

    controller: 'AdminLeaveCancellationRequestController',

  })

  .when('/admin-leave-cancellation-requests/add', {

     templateUrl: tmp + 'leave_cancellation_requests__admin_add',

     controller: 'AdminLeaveCancellationRequestAddController',

  })

  .when('/admin-leave-cancellation-requests/view/:id', {

    templateUrl: tmp + 'leave_cancellation_requests__admin_view',

    controller: 'AdminLeaveCancellationRequestViewController',

  })

  .when('/admin-leave-cancellation-requests/edit/:id', {

    templateUrl: tmp + 'leave_cancellation_requests__admin_edit',

    controller: 'AdminLeaveCancellationRequestEditController',

  });

});