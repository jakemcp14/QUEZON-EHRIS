app.config(function($routeProvider) {

  $routeProvider

  .when('/profile', {

    templateUrl: tmp + 'profile__index',

    controller: 'ProfileController',

  })

  .when('/profile/edit', {

    templateUrl: tmp + 'profile__edit',

    controller: 'ProfileEditController',

  });

});


