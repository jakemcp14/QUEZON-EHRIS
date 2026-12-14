 app.factory("CompetenciesMaintenance", function($resource) {
  return $resource( api + "competency_maintenances/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

