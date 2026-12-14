app.config(function ($routeProvider) {

  $routeProvider

    .when('/opcr-ipcr-request', {

      templateUrl: tmp + 'opcr_ipcr__index',

      controller: 'OpcrIpcrController',


      resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

    })

    .when('/opcr-ipcr-request/add', {

      templateUrl: tmp + 'opcr_ipcr__add',

      controller: 'OpcrIpcrAddController',

    })

    .when('/opcr-ipcr-request/edit/:id', {

      templateUrl: tmp + 'opcr_ipcr__edit',

      controller: 'OpcrIpcrEditController',

    })

    .when('/opcr-ipcr-request/view/:id', {

      templateUrl: tmp + 'opcr_ipcr__view',

      controller: 'OpcrIpcrViewController',

    })

    .when('/admin-opcr-ipcr-request', {

      templateUrl: tmp + 'opcr_ipcr__admin_index',

      controller: 'AdminOpcrIpcrController',

    })

    .when('/admin-opcr-ipcr-request/add', {

      templateUrl: tmp + 'opcr_ipcr__admin_add',

      controller: 'AdminOpcrIpcrAddController',

    })

    .when('/admin-opcr-ipcr-request/edit/:id', {

      templateUrl: tmp + 'opcr_ipcr__admin_edit',

      controller: 'AdminOpcrIpcrEditController',

    })

    .when('/admin-opcr-ipcr-request/view/:id', {

      templateUrl: tmp + 'opcr_ipcr__admin_view',

      controller: 'AdminOpcrIpcrViewController',

    });

});


