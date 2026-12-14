// Updated File Upload Service with PUT support
app.factory("FileUploadService", function ($http) {
  return {
    uploadWithData: function (url, data, file, method) {
      method = method || "POST"; // Default to POST if not specified

      var fd = new FormData();

      // Append file if exists
      if (file) {
        fd.append("file", file);
      }

      // Append other data
      angular.forEach(data, function (value, key) {
        if (
          key !== "new_file_upload" &&
          key !== "new_file_upload_name" &&
          key !== "file_upload" &&
          value !== null &&
          value !== undefined
        ) {
          fd.append("OfficialTravelRequest[" + key + "]", value);
        }
      });

      // For PUT requests, we need to use POST with _method override
      // because FormData doesn't support PUT directly in older browsers
      if (method === "PUT") {
        fd.append("_method", "PUT");
        return $http.post(url, fd, {
          transformRequest: angular.identity,
          headers: { "Content-Type": undefined },
        });
      }

      return $http.post(url, fd, {
        transformRequest: angular.identity,
        headers: { "Content-Type": undefined },
      });
    },
  };
});
// Official Travel Request Services
app.factory("OfficialTravelRequest", function ($resource) {
  return $resource(
    api + "official_travel_requests/:id",
    { id: "@id", search: "@search" },
    {
      query: { method: "GET", isArray: false },
      update: { method: "PUT" },
      search: { method: "GET" },
    },
  );
});

app.factory("OfficialTravelRequestApprove", function ($resource) {
  return $resource(
    api + "official_travel_requests/approve/:id",
    { id: "@id" },
    {
      query: { method: "GET", isArray: false },
      update: { method: "PUT" },
      search: { method: "GET" },
    },
  );
});

app.factory("OfficialTravelRequestConfirm", function ($resource) {
  return $resource(
    api + "official_travel_requests/confirm/:id",
    { id: "@id" },
    {
      query: { method: "GET", isArray: false },
      update: { method: "PUT" },
      search: { method: "GET" },
    },
  );
});

app.factory("OfficialTravelRequestDisapproved", function ($resource) {
  return $resource(
    api + "official_travel_requests/disapprove/:id",
    { id: "@id" },
    {
      query: { method: "GET", isArray: false },
      update: { method: "PUT" },
      search: { method: "GET" },
    },
  );
});

app.factory("OfficialTravelRequestCancel", function ($resource) {
  return $resource(
    api + "official_travel_requests/cancel/:id",
    { id: "@id" },
    {
      query: { method: "GET", isArray: false },
      update: { method: "PUT" },
      search: { method: "GET" },
    },
  );
});
