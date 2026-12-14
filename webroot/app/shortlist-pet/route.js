app.config(function($routeProvider) {

  $routeProvider

    .when('/shortlist-pet', {

    templateUrl: tmp + 'shortlist_pet__index',

    controller: 'ShortlistPetController',

  })

  .when('/shortlist-pet/add', {

     templateUrl: tmp + 'shortlist_pet__add',

     controller: 'ShortlistPetAddController',

  })

  .when('/shortlist-pet/view/:id', {

    templateUrl: tmp + 'shortlist_pet__view',

    controller: 'ShortlistPetViewController',

  })

  .when('/shortlist-pet/edit/:id', {

    templateUrl: tmp + 'shortlist_pet__edit',

    controller: 'ShortlistPetEditController',

  });

});


