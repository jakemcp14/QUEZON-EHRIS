 app.factory("PlantillaSalarySchedule", function($resource) {
  return $resource( api + "plantilla_salary_schedules/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

