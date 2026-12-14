app.config(function ($routeProvider) {

  $routeProvider

    .when('/official-travel-request', {

      templateUrl: tmp + 'official_travel_request__index',

      controller: 'OfficialTravelRequestController',

      // resolve: {
      //   passwordCheck: function (PasswordGuard) {
      //     return PasswordGuard.check();
      //   }
      // }
      resolve: {
                auth: ['PasswordGuard', function(PasswordGuard) {
                    return PasswordGuard.check();
                }]
            }

    })

    .when('/official-travel-request/add', {

      templateUrl: tmp + 'official_travel_request__add',

      controller: 'OfficialTravelRequestAddController',

    })

    .when('/official-travel-request/view/:id', {

      templateUrl: tmp + 'official_travel_request__view',

      controller: 'OfficialTravelRequestViewController',

    })

    .when('/official-travel-request/edit/:id', {

      templateUrl: tmp + 'official_travel_request__edit',

      controller: 'OfficialTravelRequestEditController',

    })

    .when('/admin-official-travel-request', {

      templateUrl: tmp + 'official_travel_request__admin_index',

      controller: 'AdminOfficialTravelRequestController',

    })

    .when('/admin-official-travel-request/add', {

      templateUrl: tmp + 'official_travel_request__admin_add',

      controller: 'AdminOfficialTravelRequestAddController',

    })

    .when('/admin-official-travel-request/view/:id', {

      templateUrl: tmp + 'official_travel_request__admin_view',

      controller: 'AdminOfficialTravelRequestViewController',

    })

    .when('/admin-official-travel-request/edit/:id', {

      templateUrl: tmp + 'official_travel_request__admin_edit',

      controller: 'AdminOfficialTravelRequestEditController',

    });

});