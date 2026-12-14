app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-position', {
    templateUrl: tmp + 'plantilla_position__index',
    controller: 'PlantillaPositionController',
  })
 .when('/plantilla-position/add', {
   templateUrl: tmp + 'plantilla_position__add',
  controller: 'PlantillaPositionAddController',
 })
 .when('/plantilla-position/edit/:id', {
   templateUrl: tmp + 'plantilla_position__edit',
   controller: 'PlantillaPositionEditController',
  })
 .when('/plantilla-position/view/:id', {
    templateUrl: tmp + 'plantilla_position__view',
    controller: 'PlantillaPositionViewController',
  });

});


