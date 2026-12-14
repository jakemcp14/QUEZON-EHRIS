app.factory("AccomplishmentReport", function($resource) {

  return $resource( api + "accomplishment_reports/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        accomplishmentImage = document.getElementById('accomplishmentImage');

        if (accomplishmentImage != null && accomplishmentImage.files.length > 0)

        var count = accomplishmentImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', accomplishmentImage.files[i]);

        }

        return formData;

      }

    },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        accomplishmentImage = document.getElementById('accomplishmentImage');

        if (accomplishmentImage != null && accomplishmentImage.files.length > 0)

        var count = accomplishmentImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', accomplishmentImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("AccomplishmentReportImage", function($resource) {

  return $resource( api + "accomplishment_report_images/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT'},

    save: {

      method: 'POST',
      
      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        accomplishmentImage = document.getElementById('accomplishmentImage');

        if (accomplishmentImage != null && accomplishmentImage.files.length > 0)

        var count = accomplishmentImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', accomplishmentImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("AccomplishmentReportRemoveImage", function($resource) {

  return $resource( api + "accomplishment_reports/deleteImage/:id", { id: '@id' }, {

  });

});

app.factory("AccomplishmentReportApprove", function($resource) {

  return $resource( api + "accomplishment_reports/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AccomplishmentReportConfirm", function($resource) {

  return $resource( api + "accomplishment_reports/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AccomplishmentReportDisapproved", function($resource) {

  return $resource( api + "accomplishment_reports/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AccomplishmentReportCancel", function($resource) {

  return $resource( api + "accomplishment_reports/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

