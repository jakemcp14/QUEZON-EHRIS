app.factory("WalkInApplicant", function($resource) {

  return $resource( api + "walk_in_applicants/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        applicantImage = document.getElementById('applicantImage');

        if (applicantImage != null && applicantImage.files.length > 0)

        var count = applicantImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', applicantImage.files[i]);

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

        applicantImage = document.getElementById('applicantImage');

        if (applicantImage != null && applicantImage.files.length > 0)

        var count = applicantImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', applicantImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("WalkInApplicationShortlist", function($resource) {

  return $resource( api + 'walk_in_applicants/shortlist/:id', {id:'@id'}, {

  });

});

app.factory("ApplicantImage", function($resource) {

  return $resource( api + "walk_in_applicant_images/:id", { id: '@id' }, {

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

        applicantImage = document.getElementById('applicantImage');

        if (applicantImage != null && applicantImage.files.length > 0)

        var count = applicantImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', applicantImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ApplicantRemoveImage", function($resource) {

  return $resource( api + "walk_in_applicants/deleteImage/:id", { id: '@id' }, {

  });

});