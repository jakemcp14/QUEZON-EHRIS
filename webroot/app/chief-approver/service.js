 app.factory("ChiefApprover", function($resource) {

  return $resource( api + "chief_approvers/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});