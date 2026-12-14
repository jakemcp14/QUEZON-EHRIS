app.factory("PropertyAcknowledgementReceipt", function($resource) {

  return $resource( api + 'property_acknowledgement_receipts/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ParApproved", function($resource) {

  return $resource( api + "property_acknowledgement_receipts/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});