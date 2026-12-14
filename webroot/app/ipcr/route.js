app.config(function($routeProvider) {

  $routeProvider

  .when('/ipcr', {

    templateUrl: tmp + 'ipcr__index',

    controller: 'IpcrController',

  })

  .when('/ipcr/add', {

    templateUrl: tmp + 'ipcr__add',

    controller: 'IpcrAddController',

  })

  .when('/ipcr/view/:id', {

    templateUrl: tmp + 'ipcr__view',

    controller: 'IpcrViewController',

  })

  .when('/ipcr/edit/:id', {

    templateUrl: tmp + 'ipcr__edit',

    controller: 'IpcrEditController',

  })

  .when('/admin-ipcr', {

    templateUrl: tmp + 'ipcr__admin_index',

    controller: 'AdminIpcrController',

  })

  .when('/admin-ipcr/add', {

    templateUrl: tmp + 'ipcr__admin_add',

    controller: 'AdminIpcrAddController',

  })

  .when('/admin-ipcr/view/:id', {

    templateUrl: tmp + 'ipcr__admin_view',

    controller: 'AdminIpcrViewController',

  })

  .when('/admin-ipcr/edit/:id', {

    templateUrl: tmp + 'ipcr__admin_edit',

    controller: 'AdminIpcrEditController',

  });

});


