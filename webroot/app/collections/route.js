app.config(function($routeProvider) {
  $routeProvider
  .when('/collections', {
    templateUrl: tmp + 'collections__index',
    controller: 'CollectionController',
  })
  .when('/collections/edit/:id', {
    templateUrl: tmp + 'collections__edit',
    controller: 'CollectionEditController',
  })
  .when('/collections/add', {
    templateUrl: tmp + 'collections__add',
    controller: 'CollectionAddController',
  });
});