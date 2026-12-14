 app.factory("PlantillaOffice", function($resource) {
  return $resource( api + "plantilla_offices/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

