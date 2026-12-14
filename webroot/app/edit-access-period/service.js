 app.factory("EditAccessPeriod", function($resource) {

  return $resource( api + "edit_access_periods/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});