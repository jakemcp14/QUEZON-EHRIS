app.config(function($routeProvider) {

  $routeProvider

  .when('/locator-slip', {

    templateUrl: tmp + 'locator_slip__index',

    controller: 'LocatorSlipController',

  })

  .when('/locator-slip/add', {

    templateUrl: tmp + 'locator_slip__add',

    controller: 'LocatorSlipAddController',

  })

  .when('/locator-slip/edit/:id', {

   templateUrl: tmp + 'locator_slip__edit',

   controller: 'LocatorSlipEditController',

  })

  .when('/locator-slip/view/:id', {

    templateUrl: tmp + 'locator_slip__view',

    controller: 'LocatorSlipViewController',

  })

  .when('/admin-locator-slip', {

    templateUrl: tmp + 'locator_slip__admin_index',

    controller: 'AdminLocatorSlipController',

  })

  .when('/admin-locator-slip/add', {

    templateUrl: tmp + 'locator_slip__admin_add',

    controller: 'AdminLocatorSlipAddController',

  })

  .when('/admin-locator-slip/edit/:id', {

   templateUrl: tmp + 'locator_slip__admin_edit',

   controller: 'AdminLocatorSlipEditController',

  })

  .when('/admin-locator-slip/view/:id', {

    templateUrl: tmp + 'locator_slip__admin_view',

    controller: 'AdminLocatorSlipViewController',

  });

});


