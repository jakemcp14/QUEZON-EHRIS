app.factory("PayrollRequest", function($resource) {

  return $resource( api + "payroll_requests/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

//approval

app.factory("PayrollRequestApprove", function($resource) {

  return $resource( api + 'payroll_requests/approve/:id', {id:'@id'}, {

  	query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//disapproval

app.factory("PayrollRequestDispprove", function($resource) {

  return $resource( api + 'payroll_requests/disapprove/:id', {id:'@id'}, {

  	query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});