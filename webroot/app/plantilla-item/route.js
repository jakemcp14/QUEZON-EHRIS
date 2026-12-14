app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-item', {
    templateUrl: tmp + 'plantilla_item__index',
    controller: 'PlantillaItemController',
  })
 .when('/plantilla-item/add', {
   templateUrl: tmp + 'plantilla_item__add',
  controller: 'PlantillaItemAddController',
 })
 .when('/plantilla-item/edit/:id', {
   templateUrl: tmp + 'plantilla_item__edit',
   controller: 'PlantillaItemEditController',
  })
 .when('/plantilla-item/view/:id', {
    templateUrl: tmp + 'plantilla_item__view',
    controller: 'PlantillaItemViewController',
  });

});


