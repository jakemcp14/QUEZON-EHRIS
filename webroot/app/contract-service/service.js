//  app.factory("ContractService", function($resource) {

//   return $resource( api + "contract_services/:id", { id: '@id', search: '@search' }, {

//     query: { method: 'GET', isArray: false },

//     update: { method: 'PUT' },

//     search: { method: 'GET' },

//   });

// });

app.factory("ContractService", function ($resource) {

  return $resource(api + "contract_services/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function (data) {

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        contractImage = document.getElementById('contractImage');

        if (contractImage != null && contractImage.files.length > 0)

          var count = contractImage.files.length - 1;

        for (var i = 0; i <= count; i++) {

          formData.append('attachment[]', contractImage.files[i]);

        }

        return formData;

      }

    },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function (data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        contractImage = document.getElementById('contractImage');

        if (contractImage != null && contractImage.files.length > 0)

          var count = contractImage.files.length - 1;

        for (var i = 0; i <= count; i++) {

          formData.append('attachment[]', contractImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("ContractServiceImage", function ($resource) {

  return $resource(api + "contract_service_images/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function (data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        contractImage = document.getElementById('contractImage');

        if (contractImage != null && contractImage.files.length > 0)

          var count = contractImage.files.length - 1;

        for (var i = 0; i <= count; i++) {

          formData.append('attachment[]', contractImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ContractServiceRemoveImage", function ($resource) {

  return $resource(api + "contract_services/deleteImage/:id", { id: '@id' }, {

  });

});


