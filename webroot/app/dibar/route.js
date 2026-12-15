app.config(function($routeProvider) {

  $routeProvider

    .when('/dibar', {
      templateUrl: tmp + 'dibar__index',
      controller: 'DibarController'
    })

    .when('/dibar/add', {
      templateUrl: tmp + 'dibar__add',
      controller: 'DibarFormController'
    })

    .when('/dibar/edit/:id', {
      templateUrl: tmp + 'dibar__edit',
      controller: 'DibarFormController'
    })

    .when('/dibar/view/:id', {
      templateUrl: tmp + 'dibar__view',
      controller: 'DibarViewController'
    });

});
