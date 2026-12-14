 app.factory("PlantillaUnit", function($resource) {

  return $resource( api + "plantilla_units/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

