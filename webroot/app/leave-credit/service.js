 app.factory("LeaveCredit", function($resource) {

  return $resource( api + "leave_credits/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

