app.config(function($routeProvider) {

  $routeProvider

    .when('/posts', {

    templateUrl: tmp + 'posts__index',

    controller: 'PostController',

  })

  .when('/posts/add', {

    templateUrl: tmp + 'posts__add',

    controller: 'PostAddController',

  })

  .when('/posts/view/:id', {

    templateUrl: tmp + 'posts__view',

    controller: 'PostViewController',

  })

  .when('/posts/edit/:id', {

    templateUrl: tmp + 'posts__edit',

    controller: 'PostEditController',

  });

});


