app.config(function($routeProvider) {

  $routeProvider

  .when('/canvass', {

    templateUrl: tmp + 'canvass__index',

    controller: 'CanvassController',

  })

  .when('/canvass/add', {

    templateUrl: tmp + 'canvass__add',

    controller: 'CanvassAddController',

  })

  .when('/canvass/edit/:id', {

    templateUrl: tmp + 'canvass__edit',

    controller: 'CanvassEditController',

  })

  .when('/canvass/view/:id', {

    templateUrl: tmp + 'canvass__view',

    controller: 'CanvassViewController',

  });

});


