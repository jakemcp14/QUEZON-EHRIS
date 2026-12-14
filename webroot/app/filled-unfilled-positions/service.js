 app.factory("FilledUnfilledPosition", function($resource) {

  return $resource( api + "filled_unfilled_positions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

