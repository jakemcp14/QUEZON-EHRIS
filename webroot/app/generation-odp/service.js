 app.factory("OrganizationPlan", function($resource) {

  return $resource( api + "organization_plans/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

