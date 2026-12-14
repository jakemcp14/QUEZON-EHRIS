 app.factory("CompetenciesAssessment", function($resource) {

  return $resource( api + "competencies_assessments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompetenciesAssessmentApprove", function($resource) {

  return $resource( api + "competencies_assessments/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompetenciesAssessmentConfirm", function($resource) {

  return $resource( api + "competencies_assessments/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompetenciesAssessmentDisapproved", function($resource) {

  return $resource( api + "competencies_assessments/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompetenciesAssessmentCancel", function($resource) {

  return $resource( api + "competencies_assessments/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});