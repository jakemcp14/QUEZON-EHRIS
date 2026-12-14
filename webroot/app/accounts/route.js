app.config(function($routeProvider) {

  $routeProvider

  .when('/accounts', {

    templateUrl: tmp + 'accounts__index',

    controller: 'AccountNewController',

  })

  .when('/accounts/view/:id', {

    templateUrl: tmp + 'accounts__view',

    controller: 'AccountViewController',

  })

  .when('/accounts/edit/:id', {

    templateUrl: tmp + 'accounts__edit',

    controller: 'AccountEditController',

  })

  .when('/accounts/add', {

    templateUrl: tmp + 'accounts__add',

    controller: 'AccountAddController',

  });
  
});





