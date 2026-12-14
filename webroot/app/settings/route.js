app.config(function($routeProvider) {

  $routeProvider

  .when('/settings', {

    templateUrl: tmp + 'settings__index',

    controller: 'SettingController',

  })

  .when('/settings/view/:id', {

    templateUrl: tmp + 'settings__view',

    controller: 'SettingViewController',

  })

  .when('/settings/add', {

    templateUrl: tmp + 'settings__add',

    controller: 'SettingAddController',

  })

  .when('/settings/edit/:id', {

    templateUrl: tmp + 'settings__edit',

    controller: 'SettingEditController',

  });

});