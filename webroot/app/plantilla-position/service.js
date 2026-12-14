 app.factory("PlantillaPosition", function($resource) {
  return $resource( api + "plantilla_positions/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

