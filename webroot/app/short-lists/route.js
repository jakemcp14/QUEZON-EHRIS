app.config(function($routeProvider) {

  $routeProvider

    .when('/short-lists', {

    templateUrl: tmp + 'short_lists__index',

    controller: 'ShortListController',

  })

  .when('/short-lists/add', {

     templateUrl: tmp + 'short_lists__add',

     controller: 'ShortListAddController',

  })

  .when('/short-lists/view/:id', {

    templateUrl: tmp + 'short_lists__view',

    controller: 'ShortListViewController',

  })

  .when('/short-lists/edit/:id', {

    templateUrl: tmp + 'short_lists__edit',

    controller: 'ShortListEditController',

  });

});


