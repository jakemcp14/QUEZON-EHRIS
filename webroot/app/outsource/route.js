app.config(function($routeProvider) {

  $routeProvider

  .when('/outsource', {

    templateUrl: tmp +'outsource__index',

    controller: 'OutsourceController',

  })

  .when('/outsource/add', {

    templateUrl: tmp + 'outsource__add',

    controller: 'OutsourceAddController',

  })

  .when('/outsource/edit/:id', {

    templateUrl: tmp + 'outsource__edit',

    controller: 'OutsourceEditController',

  })

  .when('/outsource/view/:id', {

    templateUrl: tmp + 'outsource__view',

    controller: 'OutsourceViewController',

  });

});