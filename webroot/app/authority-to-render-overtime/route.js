app.config(function($routeProvider) {

  $routeProvider

  .when('/authority-to-render-overtime', {

    templateUrl: tmp + 'authority_to_render_overtime__index',

    controller: 'AuthorityToRenderOvertimeController',

  })

  .when('/authority-to-render-overtime/add', {

    templateUrl: tmp + 'authority_to_render_overtime__add',

    controller: 'AuthorityToRenderOvertimeAddController',

  })

  .when('/authority-to-render-overtime/edit/:id', {

   templateUrl: tmp + 'authority_to_render_overtime__edit',

   controller: 'AuthorityToRenderOvertimeEditController',

  })

  .when('/authority-to-render-overtime/view/:id', {

    templateUrl: tmp + 'authority_to_render_overtime__view',

    controller: 'AuthorityToRenderOvertimeViewController',

  })

  .when('/admin-authority-to-render-overtime', {

    templateUrl: tmp + 'authority_to_render_overtime__admin_index',

    controller: 'AdminAuthorityToRenderOvertimeController',

  })

  .when('/admin-authority-to-render-overtime/add', {

    templateUrl: tmp + 'authority_to_render_overtime__admin_add',

    controller: 'AdminAuthorityToRenderOvertimeAddController',

  })

  .when('/admin-authority-to-render-overtime/edit/:id', {

   templateUrl: tmp + 'authority_to_render_overtime__admin_edit',

   controller: 'AdminAuthorityToRenderOvertimeEditController',

  })

  .when('/admin-authority-to-render-overtime/view/:id', {

    templateUrl: tmp + 'authority_to_render_overtime__admin_view',

    controller: 'AdminAuthorityToRenderOvertimeViewController',

  });

});


