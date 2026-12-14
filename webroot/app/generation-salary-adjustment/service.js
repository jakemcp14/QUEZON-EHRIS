 app.factory("GenerationSalaryAdjustment", function($resource) {

  return $resource( api + "generation_salary_adjustments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("GenerationSalaryAdjustmentMultiple", function($resource) {

  return $resource( api + 'generation_salary_adjustments/multiple/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


 //Approval
app.factory("GenerationOfApprove", function($resource) {

  return $resource( api + 'generation_salary_adjustments/approve/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


//Disapproval
app.factory("GenerationOfDisapprove", function($resource) {  

  return $resource( api + 'generation_salary_adjustments/disapprove/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

