 app.factory("Signatory", function($resource) {

  return $resource( api + "signatories/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

