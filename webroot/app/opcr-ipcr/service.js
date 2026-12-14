app.factory("OpcrIpcrRequest", function ($resource) {

    return $resource(api + "opcr_ipcr/:id", { id: '@id', search: '@search' }, {

        query: { method: 'GET', isArray: false },

        update: {

            method: 'POST',

            headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

            transformRequest: function (data) {

                var formData = new FormData();

                attachment = [];

                formData.append('data', JSON.stringify(data));

                // attach file

                opcrImage = document.getElementById('opcrImage');

                if (opcrImage != null && opcrImage.files.length > 0)

                    var count = opcrImage.files.length - 1;

                for (var i = 0; i <= count; i++) {

                    formData.append('attachment[]', opcrImage.files[i]);

                }

                return formData;

            }

        },

        search: { method: 'GET' },

        save: {

            method: 'POST',

            headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

            transformRequest: function (data) {

                // transform data

                var formData = new FormData();

                attachment = [];

                formData.append('data', JSON.stringify(data));

                // attach file

                opcrImage = document.getElementById('opcrImage');

                if (opcrImage != null && opcrImage.files.length > 0)

                    var count = opcrImage.files.length - 1;

                for (var i = 0; i <= count; i++) {

                    formData.append('attachment[]', opcrImage.files[i]);

                }

                return formData;

            }

        },

    });

});

app.factory("EmploymentClearanceSaveAmount", function ($resource) {

    return $resource(api + 'opcr_ipcr/save_amount/:id', { id: '@id' }, {

        query: { method: 'GET', isArray: false },

        update: { method: 'PUT' },

        search: { method: 'GET' },

    });

});

//Certify

app.factory("OpcrIpcrEndorse", function ($resource) {

    return $resource(api + 'opcr_ipcr/endorse/:id', { id: '@id' }, {

        query: { method: 'GET', isArray: false },

        update: { method: 'PUT' },

        search: { method: 'GET' },

    });

});

//Approval

app.factory("OpcrIpcrApprove", function ($resource) {

    return $resource(api + 'opcr_ipcr/approve/:id', { id: '@id' }, {

        query: { method: 'GET', isArray: false },

        update: { method: 'PUT' },

        search: { method: 'GET' },

    });

});

//Disapproval

app.factory("OpcrIpcrDisapprove", function ($resource) {

    return $resource(api + 'opcr_ipcr/disapprove/:id', { id: '@id' }, {

        query: { method: 'GET', isArray: false },

        update: { method: 'PUT' },

        search: { method: 'GET' },

    });

});

app.factory("OpcrIpcrCancel", function ($resource) {

    return $resource(api + "employment_clearance/cancel/:id", { id: '@id' }, {

        query: { method: 'GET', isArray: false },

        update: { method: 'PUT' },

        search: { method: 'GET' },

    });

});

app.factory("OpcrIpcrImage", function ($resource) {

  return $resource(api + "opcr_ipcr_image/:id", { id: '@id' }, {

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

        opcrImage = document.getElementById('opcrImage');

        if (opcrImage != null && opcrImage.files.length > 0)

          var count = opcrImage.files.length - 1;

        for (var i = 0; i <= count; i++) {

          formData.append('attachment[]', opcrImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("OpcrIpcrRemoveImage", function ($resource) {

  return $resource(api + "opcr_ipcr/deleteImage/:id", { id: '@id' }, {

  });

});
