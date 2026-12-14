 app.factory("PlantillaService", function($resource) {

  return $resource( api + "plantilla_services/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

