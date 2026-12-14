app.config(function($routeProvider) {

  $routeProvider

  .when('/publication-vacant-positions-register', {

    templateUrl: tmp + 'publication_vacant_position__index_register',

    controller: 'PublicationVacantPositionRegisterController',

  })

  .when('/publication-vacant-positions', {

    templateUrl: tmp + 'publication_vacant_position__index',

    controller: 'PublicationVacantPositionController',

  })

  .when('/publication-vacant-position/add', {

    templateUrl: tmp + 'publication_vacant_position__add',

    controller: 'PublicationVacantPositionAddController',

  })

  .when('/publication-vacant-positions-register/view-register/:id', {

    templateUrl: tmp + 'publication_vacant_position__view_register',

    controller: 'PublicationVacantPositionViewRegisterController',

  })

  .when('/publication-vacant-position/view/:id', {

    templateUrl: tmp + 'publication_vacant_position__view',

    controller: 'PublicationVacantPositionViewController',

  })

  .when('/publication-vacant-position/edit/:id', {

    templateUrl: tmp + 'publication_vacant_position__edit',

    controller: 'PublicationVacantPositionEditController',

  });

});


