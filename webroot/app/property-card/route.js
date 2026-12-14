app.config(function($routeProvider) {
 
  $routeProvider
 
  .when('/property-card', {
    
    templateUrl: tmp + 'property_card__index',

    controller: 'PropertyCardController',
    
  })

  .when('/property-card/view/:id', {

    templateUrl: tmp + 'property_card__view',

    controller: 'PropertyCardViewController',

  });

});


