 app.factory("PlantillaDivision", function($resource) {
  return $resource( api + "plantilla_divisions/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

