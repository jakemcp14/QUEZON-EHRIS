 app.factory("Philhealth", function($resource) {

  return $resource( api + "philhealths/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
