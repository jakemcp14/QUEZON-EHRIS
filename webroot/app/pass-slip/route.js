app.config(function($routeProvider) {

  $routeProvider

  .when('/pass-slip', {

    templateUrl: tmp + 'pass_slip__index',

    controller: 'PassSlipController',

       resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

 .when('/pass-slip/add', {

   templateUrl: tmp + 'pass_slip__add',

  controller: 'PassSlipAddController',

 })

 .when('/pass-slip/edit/:id', {

   templateUrl: tmp + 'pass_slip__edit',

   controller: 'PassSlipEditController',

  })

 .when('/pass-slip/view/:id', {

    templateUrl: tmp + 'pass_slip__view',

    controller: 'PassSlipViewController',

  })

 .when('/admin-pass-slip', {

    templateUrl: tmp + 'pass_slip__admin_index',

    controller: 'AdminPassSlipController',

  })

 .when('/admin-pass-slip/add', {

   templateUrl: tmp + 'pass_slip__admin_add',

  controller: 'AdminPassSlipAddController',

 })

 .when('/admin-pass-slip/edit/:id', {

   templateUrl: tmp + 'pass_slip__admin_edit',

   controller: 'AdminPassSlipEditController',

  })

 .when('/admin-pass-slip/view/:id', {

    templateUrl: tmp + 'pass_slip__admin_view',

    controller: 'AdminPassSlipViewController',

  });

});


