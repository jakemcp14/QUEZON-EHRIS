app.factory("OnlineJobApplicant", function($resource) {

  return $resource( api + "online_job_applicants/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        onlineImage = document.getElementById('onlineImage');

        if (onlineImage != null && onlineImage.files.length > 0)

        var count = onlineImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', onlineImage.files[i]);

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

        onlineImage = document.getElementById('onlineImage');

        if (onlineImage != null && onlineImage.files.length > 0)

        var count = onlineImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', onlineImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("OnlineApplicationShortlist", function($resource) {

  return $resource( api + 'online_job_applicants/shortlist/:id', {id:'@id'}, {

  });

});

app.factory("OnlineApplicantImage", function($resource) {

  return $resource( api + "online_job_applicant_images/:id", { id: '@id' }, {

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

        onlineImage = document.getElementById('onlineImage');

        if (onlineImage != null && onlineImage.files.length > 0)

        var count = onlineImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', onlineImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("OnlineApplicantRemoveImage", function($resource) {

  return $resource( api + "online_job_applicants/deleteImage/:id", { id: '@id' }, {

  });

});