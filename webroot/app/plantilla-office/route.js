app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-office', {
    templateUrl: tmp + 'plantilla_office__index',
    controller: 'PlantillaOfiiceController',
  })
 .when('/plantilla-office/add', {
   templateUrl: tmp + 'plantilla_office__add',
  controller: 'PlantillaOfficeAddController',
 })
 .when('/plantilla-office/edit/:id', {
   templateUrl: tmp + 'plantilla_office__edit',
   controller: 'PlantillaOfficeEditController',
  })
 .when('/plantilla-office/view/:id', {
    templateUrl: tmp + 'plantilla_office__view',
    controller: 'PlantillaOfficeViewController',
  });

});


