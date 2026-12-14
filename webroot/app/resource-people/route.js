app.config(function($routeProvider) {

  $routeProvider

    .when('/resource-people', {

    templateUrl: tmp + 'resource_people__index',

    controller: 'ResourcePeopleController',

 })

    .when('/resource-people/add', {

     templateUrl: tmp + 'resource_people__add',

     controller: 'ResourcePeopleAddController',

 })

    .when('/resource-people/view/:id', {

    templateUrl: tmp + 'resource_people__view',

    controller: 'ResourcePeopleViewController',

  })

    .when('/resource-people/edit/:id', {

    templateUrl: tmp + 'resource_people__edit',

    controller: 'ResourcePeopleEditController',

  })

;

});


