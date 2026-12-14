app.config(function($routeProvider) {

  $routeProvider

  .when('/loyalty-request', {

    templateUrl: tmp + 'loyalty_request__index',

    controller: 'LoyaltyRequestController',

        resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

 .when('/loyalty-request/add', {

   templateUrl: tmp + 'loyalty_request__add',

  controller: 'LoyaltyRequestAddController',

 })

 .when('/loyalty-request/edit/:id', {

   templateUrl: tmp + 'loyalty_request__edit',

   controller: 'LoyaltyRequestEditController',

  })

 .when('/loyalty-request/view/:id', {

    templateUrl: tmp + 'loyalty_request__view',

    controller: 'LoyaltyRequestViewController',

  })

  .when('/admin-loyalty-request', {

    templateUrl: tmp + 'loyalty_request__admin_index',

    controller: 'AdminLoyaltyRequestController',

  })

  .when('/admin-loyalty-request/add', {

    templateUrl: tmp + 'loyalty_request__admin_add',

    controller: 'AdminLoyaltyRequestAddController',

  })

  .when('/admin-loyalty-request/edit/:id', {

    templateUrl: tmp + 'loyalty_request__admin_edit',

    controller: 'AdminLoyaltyRequestEditController',

  })

 .when('/admin-loyalty-request/view/:id', {

    templateUrl: tmp + 'loyalty_request__admin_view',

    controller: 'AdminLoyaltyRequestViewController',
      
  });

});


