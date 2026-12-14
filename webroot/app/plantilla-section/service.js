 app.factory("PlantillaSection", function($resource) {
  return $resource( api + "plantilla_sections/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

