app.factory("WorkSuspensionManagement", function($resource) {

  return $resource( api + "work_suspension_managements/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});