app.factory("Permanent", function ($resource) {
  return $resource(
    api + "permanents/:id",
    { id: "@id", search: "@search" },
    {
      query: { method: "GET", isArray: false },

      update: {
        method: "POST",

        headers: { "Content-Type": undefined, enctype: "multipart/form-data" },

        transformRequest: function (data) {
          var formData = new FormData();

          attachment = [];

          formData.append("data", JSON.stringify(data));

          // attach file

          coterminousImage = document.getElementById("coterminousImage");

          if (coterminousImage != null && coterminousImage.files.length > 0)
            var count = coterminousImage.files.length - 1;

          for (var i = 0; i <= count; i++) {
            formData.append("attachment[]", coterminousImage.files[i]);
          }

          return formData;
        },
      },

      save: {
        method: "POST",

        headers: { "Content-Type": undefined, enctype: "multipart/form-data" },

        transformRequest: function (data) {
          // transform data

          var formData = new FormData();

          attachment = [];

          formData.append("data", JSON.stringify(data));

          // attach file

          coterminousImage = document.getElementById("coterminousImage");

          if (coterminousImage != null && coterminousImage.files.length > 0)
            var count = coterminousImage.files.length - 1;

          for (var i = 0; i <= count; i++) {
            formData.append("attachment[]", coterminousImage.files[i]);
          }

          return formData;
        },
      },

      search: { method: "GET" },
    }
  );
});

app.factory("PermanentImage", function ($resource) {
  return $resource(
    api + "coterminous_images/:id",
    { id: "@id" },
    {
      query: { method: "GET", isArray: false },

      update: { method: "PUT" },

      save: {
        method: "POST",

        headers: { "Content-Type": undefined, enctype: "multipart/form-data" },

        transformRequest: function (data) {
          // transform data

          var formData = new FormData();

          attachment = [];

          formData.append("data", JSON.stringify(data));

          // attach file

          coterminousImage = document.getElementById("coterminousImage");

          if (coterminousImage != null && coterminousImage.files.length > 0)
            var count = coterminousImage.files.length - 1;

          for (var i = 0; i <= count; i++) {
            formData.append("attachment[]", coterminousImage.files[i]);
          }

          return formData;
        },
      },
    }
  );
});

app.factory("PermanentRemoveImage", function ($resource) {
  return $resource(api + "coterminous/deleteImage/:id", { id: "@id" }, {});
});
