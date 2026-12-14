app.factory("UserLog", function($resource) {

  return $resource( api + "user_logs/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});