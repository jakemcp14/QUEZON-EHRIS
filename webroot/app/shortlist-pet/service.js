app.factory("ShortlistPet", function($resource) {

  return $resource( api + "shortlist_pets/:id", { id: '@id', search: '@search' }, {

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

app.factory("ShortlistPetPass", function($resource) {

  return $resource( api + 'shortlist_pets/passed/:id', {id:'@id'}, {

  });

});

app.factory("ShortlistPetFailed", function($resource) {

  return $resource( api + 'shortlist_pets/failed/:id', {id:'@id'}, {

  });

});