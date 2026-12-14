app.factory("InventoryCustodianSlip", function($resource) {

  return $resource( api + 'inventory_custodian_slips/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("IcsApproved", function($resource) {

  return $resource( api + "inventory_custodian_slips/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});