app.config(function($routeProvider) {

  $routeProvider

  .when('/dtr-manual-entry-requests', {

    templateUrl: tmp + 'dtr_manual_entry_requests__index',

    controller: 'DtrManualEntryRequestController',
    
     resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

  .when('/dtr-manual-entry-requests/add', {

     templateUrl: tmp + 'dtr_manual_entry_requests__add',

     controller: 'DtrManualEntryRequestAddController',

  })

  .when('/dtr-manual-entry-requests/view/:id', {

    templateUrl: tmp + 'dtr_manual_entry_requests__view',

    controller: 'DtrManualEntryRequestViewController',

  })

  .when('/dtr-manual-entry-requests/edit/:id', {

    templateUrl: tmp + 'dtr_manual_entry_requests__edit',

    controller: 'DtrManualEntryRequestEditController',

  })

  .when('/admin-dtr-manual-entry-requests', {

    templateUrl: tmp + 'dtr_manual_entry_requests__admin_index',

    controller: 'AdminDtrManualEntryRequestController',

  })

  .when('/admin-dtr-manual-entry-requests/add', {

     templateUrl: tmp + 'dtr_manual_entry_requests__admin_add',

     controller: 'AdminDtrManualEntryRequestAddController',

  })

  .when('/admin-dtr-manual-entry-requests/view/:id', {

    templateUrl: tmp + 'dtr_manual_entry_requests__admin_view',

    controller: 'AdminDtrManualEntryRequestViewController',

  })

  .when('/admin-dtr-manual-entry-requests/edit/:id', {

    templateUrl: tmp + 'dtr_manual_entry_requests__admin_edit',

    controller: 'AdminDtrManualEntryRequestEditController',

  });

});