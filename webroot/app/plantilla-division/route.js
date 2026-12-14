app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-division', {
    templateUrl: tmp + 'plantilla_division__index',
    controller: 'PlantillaDivisionController',
  })
 .when('/plantilla-division/add', {
   templateUrl: tmp + 'plantilla_division__add',
  controller: 'PlantillaDivisionAddController',
 })
 .when('/plantilla-division/edit/:id', {
   templateUrl: tmp + 'plantilla_division__edit',
   controller: 'PlantillaDivisionEditController',
  })
 .when('/plantilla-division/view/:id', {
    templateUrl: tmp + 'plantilla_division__view',
    controller: 'PlantillaDivisionViewController',
  });

});


