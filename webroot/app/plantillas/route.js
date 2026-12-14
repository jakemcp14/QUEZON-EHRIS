app.config(function($routeProvider) {
  $routeProvider
  .when('/plantillas', {
    templateUrl: tmp + 'plantillas__index',
    controller: 'PlantillasController',
  })
 .when('/plantillas/add', {
   templateUrl: tmp + 'plantillas__add',
  controller: 'PlantillasAddController',
 })
 .when('/plantillas/edit/:id', {
   templateUrl: tmp + 'plantillas__edit',
   controller: 'PlantillasEditController',
  })
 .when('/plantillas/view/:id', {
    templateUrl: tmp + 'plantillas__view',
    controller: 'PlantillasViewController',
  });

});


