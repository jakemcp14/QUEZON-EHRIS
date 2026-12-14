app.factory("PersonalDeduction", function($resource) {

  return $resource( api + "personal_deductions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DeductionMultiple", function($resource) {

  return $resource( api + 'personal_deductions/multiple/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
