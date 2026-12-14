
app.factory("SelfTrainingNomination", function($resource) {

  return $resource( api + "self_calendars/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TrainingNominationSubImage", function($resource) {

  return $resource( api + "self_calendar_images/:id", { id: '@id' }, {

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

        nomineeImage = document.getElementById('nomineeImage');

        if (nomineeImage != null && nomineeImage.files.length > 0)

        var count = nomineeImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', nomineeImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("TrainingNominationSubRemoveImage", function($resource) {

  return $resource( api + "self_calendars/deleteImage/:id", { id: '@id' }, {

  });

});

app.factory("SelfIncentive", function($resource) {

  return $resource( api + "self_calendars/incentives/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveSubImage", function($resource) {

  return $resource( api + "self_calendar_incentive_images/:id", { id: '@id' }, {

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

        incImage = document.getElementById('incImage');

        if (incImage != null && incImage.files.length > 0)

        var count = incImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', incImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("IncentiveSubRemoveImage", function($resource) {

  return $resource( api + "self_calendars/deleteIncentiveImage/:id", { id: '@id' }, {

  });

});

app.factory("SelfNationalAward", function($resource) {

  return $resource( api + "self_calendars/national_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("NationalAwardNominationSubImage", function($resource) {

  return $resource( api + "self_calendar_national_award_images/:id", { id: '@id' }, {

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

        nationalImage = document.getElementById('nationalImage');

        if (nationalImage != null && nationalImage.files.length > 0)

        var count = nationalImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', nationalImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("NationalAwardNominationSubRemoveImage", function($resource) {

  return $resource( api + "self_calendars/deleteNationalImage/:id", { id: '@id' }, {

  });

});

app.factory("SelfAgencyLevelAward", function($resource) {

  return $resource( api + "self_calendars/agency_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardSubImage", function($resource) {

  return $resource( api + "self_calendar_agency_level_award_images/:id", { id: '@id' }, {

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

        agencyImage = document.getElementById('agencyImage');

        if (agencyImage != null && agencyImage.files.length > 0)

        var count = agencyImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', agencyImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("AgencyLevelAwardSubRemoveImage", function($resource) {

  return $resource( api + "self_calendars/deleteAgencyImage/:id", { id: '@id' }, {

  });

});

app.factory("NationalAwardJoin", function($resource) {

  return $resource( api + "national_awards/join/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("NationalAwardUnjoin", function($resource) {

  return $resource( api + "national_awards/unjoin/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TrainingJoin", function($resource) {

  return $resource( api + "training_recomendations/join/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TrainingUnjoin", function($resource) {

  return $resource( api + "training_recomendations/unjoin/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardJoin", function($resource) {

  return $resource( api + "agency_level_awards/join/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardUnjoin", function($resource) {

  return $resource( api + "agency_level_awards/unjoin/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveJoin", function($resource) {

  return $resource( api + "incentives/join/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveUnjoin", function($resource) {

  return $resource( api + "incentives/unjoin/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

