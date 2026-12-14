// Filter to check if string ends with a specific suffix
app.filter('endsWith', function() {
  return function(input, suffix) {
    if (!input || !suffix) return false;
    return input.toLowerCase().endsWith(suffix.toLowerCase());
  };
});

// Filter to get upload indicator icon
app.filter('uploadIndicator', function() {
  return function(hasUploads) {
    if (hasUploads) {
      return '<i class="fa fa-file-alt" style="color: #28a745; font-size: 16px;" title="Files uploaded"></i>';
    }
    return '';
  };
});

// Filter to check if request has uploads
app.filter('hasUpload', function() {
  return function(fileUpload, approvalImage) {
    return (fileUpload || approvalImage) ? true : false;
  };
});


app.controller(
  "OfficialTravelRequestController",
  function ($scope, OfficialTravelRequest) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.pending = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 0;

      options["per_employee"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrintPending = e.conditionsPrint;

          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      options["per_employee"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasApproved = e.data;

          $scope.conditionsPrintApproved = e.conditionsPrint;

          // paginator

          $scope.paginatorApproved = e.paginator;

          $scope.pagesApproved = paginator($scope.paginatorApproved, 5);
        }
      });
    };

    $scope.confirmed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      options["per_employee"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasConfirmed = e.data;

          $scope.conditionsPrintConfirmed = e.conditionsPrint;

          // paginator

          $scope.paginatorConfirmed = e.paginator;

          $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);
        }
      });
    };

    $scope.disapproved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 2;

      options["per_employee"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasDisapproved = e.data;

          $scope.conditionsPrintDispproved = e.conditionsPrint;

          // paginator

          $scope.paginatorDisapproved = e.paginator;

          $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);
        }
      });
    };

    $scope.cancelled = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 3;

      options["per_employee"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasCancelled = e.data;

          $scope.conditionsPrintCancelled = e.conditionsPrint;

          // paginator

          $scope.paginatorCancelled = e.paginator;

          $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);
        }
      });
    };

    $scope.load = function (options) {
      $scope.pending(options);

      $scope.approved(options);

      $scope.confirmed(options);

      $scope.disapproved(options);

      $scope.cancelled(options);
    };

    $scope.load();

    $scope.reload = function (options) {
      $scope.search = {};

      $scope.advanceSearch = false;

      $scope.strSearch = "";

      $scope.load();
    };

    $scope.searching = function (search, type = null) {
      search = typeof search !== "undefined" ? search : "";

      if (search.length > 0) {
        $scope.load({
          search: search,

          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      } else {
        $scope.load({
          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      }
    };

    $scope.advanceSearch = false;

    $scope.advance_search = function () {
      $scope.search = {};

      $scope.advanceSearch = false;

      $(".monthpicker").datepicker({
        format: "MM",
        autoclose: true,
        minViewMode: "months",
        maxViewMode: "months",
      });

      $(".input-daterange").datepicker({
        format: "mm/dd/yyyy",
      });

      $("#advance-search-modal").modal("show");
    };

    $scope.searchFilter = function (search) {
      $scope.filter = false;

      $scope.advanceSearch = true;

      $scope.searchTxt = "";

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      if (search.filterBy == "today") {
        $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
      } else if (search.filterBy == "date") {
        $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
      } else if (search.filterBy == "month") {
        date = $(".monthpicker").datepicker("getDate");

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "this-month") {
        date = new Date();

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "custom-range") {
        $scope.startDate = search.startDate;

        $scope.endDate = search.endDate;
      }

      $scope.load({
        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,
      });

      $("#advance-search-modal").modal("hide");
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.reference + "?",
        function (b) {
          if (b) {
            OfficialTravelRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              } else {
                $.gritter.add({
                  title: "Warning!",

                  text: e.msg,
                });
              }
            });
          }
        },
      );
    };

    $scope.print = function () {
      if ($scope.conditionsPrintPending !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDispproved !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintDispproved,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.viewUploadedFiles = function (requestId) {
      window.location = "#/official-travel-request/" + requestId;
    };
  },
);

app.controller(
  "OfficialTravelRequestAddController",
  function (
    $scope,
    OfficialTravelRequest,
    Employee,
    Select,
    FileUploadService,
  ) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",
      twelvehour: true,
      placement: "top",
    });

    $scope.data = {
      OfficialTravelRequest: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    Select.get({ code: "official-travel-code" }, function (e) {
      $scope.data.OfficialTravelRequest.reference = e.data;

      Employee.get({ id: e.employeeId }, function (response) {
        $scope.data.OfficialTravelRequest.employee_name =
          response.data.Employee.full_name;

        $scope.data.OfficialTravelRequest.emp_num =
          response.data.Employee.employeeNumber;

        $scope.data.OfficialTravelRequest.position =
          response.data.PlantillaPosition.name;

        $scope.data.OfficialTravelRequest.contact =
          response.data.Employee.contact_no;

        $scope.data.OfficialTravelRequest.designation =
          response.data.Employee.designation;
      });
    });

    // Remove file function
    $scope.removeFile = function () {
      $scope.data.OfficialTravelRequest.file_upload = null;
      $scope.data.OfficialTravelRequest.file_upload_name = null;
      $("#file_upload").val("");
    };

    // Save function with file upload
    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get({ code: "official-travel-code" }, function (e) {
          $scope.data.OfficialTravelRequest.reference = e.data;

          FileUploadService.uploadWithData(
            api + "official_travel_requests",
            $scope.data.OfficialTravelRequest,
            $scope.data.OfficialTravelRequest.file_upload,
          ).then(
            function (response) {
              var e = response.data;
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });
                window.location = "#/official-travel-request";
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });
              }
            },
            function (error) {
              $.gritter.add({
                title: "Error!",
                text: "An error occurred while saving.",
              });
            },
          );
        });
      }
    };
  },
);

// File Model Directive
app.directive("fileModel", [
  "$parse",
  function ($parse) {
    return {
      restrict: "A",
      link: function (scope, element, attrs) {
        var model = $parse(attrs.fileModel);
        var modelSetter = model.assign;

        element.bind("change", function () {
          scope.$apply(function () {
            var file = element[0].files[0];
            if (file) {
              // Optional: Validate file size (5MB max)
              if (file.size > 5242880) {
                $.gritter.add({
                  title: "Warning!",
                  text: "File size must not exceed 5MB",
                });
                element.val("");
                return;
              }

              // Optional: Validate file type
              var validTypes = [
                "application/pdf",
                "application/msword",
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "image/jpeg",
                "image/png",
              ];

              if (validTypes.indexOf(file.type) === -1) {
                $.gritter.add({
                  title: "Warning!",
                  text: "Invalid file type. Allowed: PDF, DOC, DOCX, JPG, PNG",
                });
                element.val("");
                return;
              }

              modelSetter(scope, file);
              scope.data.OfficialTravelRequest.file_upload_name = file.name;
            }
          });
        });
      },
    };
  },
]);

app.controller(
  "OfficialTravelRequestViewController",
  function ($scope, OfficialTravelRequest, $routeParams, FileUploadService) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      OfficialTravelRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.print = function (id) {
      printTable(base + "print/official_travel_request_view/" + id);
    };

    // Upload approval image
    $scope.uploadApprovalImage = function (data) {
      if (!$scope.approvalImageFile) {
        $.gritter.add({ title: "Warning!", text: "Please select an image to upload." });
        return;
      }

      FileUploadService.uploadWithData(
        api + "official_travel_requests/uploadApprovalImage/" + data.id,
        {},
        $scope.approvalImageFile,
        "POST",
      ).then(
        function (response) {
          var e = response.data;
          if (e.ok) {
            $.gritter.add({ title: "Successful!", text: "Approval image uploaded successfully." });
            $scope.load();
            $scope.approvalImageFile = null;
            try { document.getElementById("approvalImageInput").value = ""; } catch (err) {}
          } else {
            $.gritter.add({ title: "Warning!", text: e.msg });
          }
        },
        function (error) {
          $.gritter.add({ title: "Error!", text: "An error occurred while uploading." });
        },
      );
    };

    // Delete uploaded file
    $scope.deleteUploadedFile = function (fileField) {
      if (!confirm("Are you sure you want to delete this file?")) return;

      var updateData = angular.extend({}, $scope.data.OfficialTravelRequest || {}, { id: $scope.id });
      updateData[fileField] = null;
      if (fileField === 'approval_image') {
        updateData.approval_status = 0;
      }

      OfficialTravelRequest.update(
        { id: $scope.id },
        { OfficialTravelRequest: updateData },
        function (e) {
          if (e.ok) {
            $.gritter.add({ title: "Successful!", text: "File deleted successfully." });
            if (fileField === 'approval_image') {
              try {
                var event = new CustomEvent("approvalImageStatusChanged", { detail: { travelId: $scope.id, approval_status: 0 } });
                window.dispatchEvent(event);
              } catch (err) {
                var evt = document.createEvent("Event");
                evt.initEvent("approvalImageStatusChanged", true, true);
                window.dispatchEvent(evt);
              }
            }
            $scope.load();
          } else {
            $.gritter.add({ title: "Warning!", text: e.msg });
          }
        }
      );
    };

    // remove
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.code + " ?",
        function (c) {
          if (c) {
            OfficialTravelRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/official-travel-request";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "OfficialTravelRequestEditController",
  function (
    $scope,
    OfficialTravelRequest,
    Select,
    Employee,
    $routeParams,
    Select,
  ) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "top",
    });

    $scope.data = {
      OfficialTravelRequest: {},
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    $scope.load = function () {
      OfficialTravelRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        OfficialTravelRequest.update(
          { id: $scope.id },
          $scope.data,
          function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/official-travel-request";
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          },
        );
      }
    };
  },
);

app.controller(
  "AdminOfficialTravelRequestController",
  function ($scope, OfficialTravelRequest) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.pending = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 0;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrintPending = e.conditionsPrint;

          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasApproved = e.data;

          $scope.conditionsPrintApproved = e.conditionsPrint;

          // paginator

          $scope.paginatorApproved = e.paginator;

          $scope.pagesApproved = paginator($scope.paginatorApproved, 5);
        }
      });
    };

    $scope.confirmed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasConfirmed = e.data;

          $scope.conditionsPrintConfirmed = e.conditionsPrint;

          // paginator

          $scope.paginatorConfirmed = e.paginator;

          $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);
        }
      });
    };

    $scope.disapproved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 2;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasDisapproved = e.data;

          $scope.conditionsPrintDispproved = e.conditionsPrint;

          // paginator

          $scope.paginatorDisapproved = e.paginator;

          $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);
        }
      });
    };

    $scope.cancelled = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 3;

      OfficialTravelRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasCancelled = e.data;

          $scope.conditionsPrintCancelled = e.conditionsPrint;

          // paginator

          $scope.paginatorCancelled = e.paginator;

          $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);
        }
      });
    };

    $scope.load = function (options) {
      $scope.pending(options);

      $scope.approved(options);

      $scope.confirmed(options);

      $scope.disapproved(options);

      $scope.cancelled(options);
    };

    $scope.load();

    $scope.reload = function (options) {
      $scope.search = {};

      $scope.advanceSearch = false;

      $scope.strSearch = "";

      $scope.load();
    };

    $scope.searching = function (search, type = null) {
      search = typeof search !== "undefined" ? search : "";

      if (search.length > 0) {
        $scope.load({
          search: search,

          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      } else {
        $scope.load({
          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      }
    };

    $scope.advanceSearch = false;

    $scope.advance_search = function () {
      $scope.search = {};

      $scope.advanceSearch = false;

      $(".monthpicker").datepicker({
        format: "MM",
        autoclose: true,
        minViewMode: "months",
        maxViewMode: "months",
      });

      $(".input-daterange").datepicker({
        format: "mm/dd/yyyy",
      });

      $("#advance-search-modal").modal("show");
    };

    $scope.searchFilter = function (search) {
      $scope.filter = false;

      $scope.advanceSearch = true;

      $scope.searchTxt = "";

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      if (search.filterBy == "today") {
        $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
      } else if (search.filterBy == "date") {
        $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
      } else if (search.filterBy == "month") {
        date = $(".monthpicker").datepicker("getDate");

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "this-month") {
        date = new Date();

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "custom-range") {
        $scope.startDate = search.startDate;

        $scope.endDate = search.endDate;
      }

      $scope.load({
        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,
      });

      $("#advance-search-modal").modal("hide");
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.reference + "?",
        function (b) {
          if (b) {
            OfficialTravelRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              } else {
                $.gritter.add({
                  title: "Warning!",

                  text: e.msg,
                });
              }
            });
          }
        },
      );
    };

    $scope.print = function () {
      if ($scope.conditionsPrintPending !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDispproved !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintDispproved,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/official_travel_request?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/official_travel_request?print=1");
      }
    };

    $scope.viewUploadedFile = function (filename) {
      if (!filename) {
        $.gritter.add({ title: "Warning!", text: "No file uploaded." });
        return;
      }
      var fileUrl = base + "files/official_travel/" + filename;
      window.open(fileUrl, "_blank");
    };

    $scope.viewUploadedFiles = function (requestId) {
      window.location = "#/admin-official-travel-request/" + requestId;
    };
  },
);

app.controller(
  "AdminOfficialTravelRequestAddController",
  function ($scope, OfficialTravelRequest, Employee, Select) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "top",
    });

    $scope.data = {
      OfficialTravelRequest: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    Select.get({ code: "official-travel-code" }, function (e) {
      $scope.data.OfficialTravelRequest.reference = e.data;
    });

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;

        $scope.employee = {};

        $scope.paginator = e.data.paginator;

        $scope.pages = paginator($scope.paginator, 10);

        $("#searched-employee-modal").modal("show");
      });
    };

    $scope.selected = function (employee) {
      $scope.employee = {
        id: employee.id,

        code: employee.code,

        name: employee.name,
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.OfficialTravelRequest.employee_id = $scope.employee.id;

      $scope.data.OfficialTravelRequest.employee_name = $scope.employee.name;

      $scope.data.OfficialTravelRequest.emp_num = $scope.employee.code;

      Employee.get(
        { id: $scope.data.OfficialTravelRequest.employee_id },
        function (response) {
          $scope.data.OfficialTravelRequest.contact =
            response.data.Employee.contact_no;

          $scope.data.OfficialTravelRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.OfficialTravelRequest.designation =
            response.data.Employee.designation;
        },
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.OfficialTravelRequest.employee_id == undefined ||
        $scope.data.OfficialTravelRequest.employee_id == null ||
        $scope.data.OfficialTravelRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        Select.get({ code: "official-travel-code" }, function (e) {
          $scope.data.OfficialTravelRequest.reference = e.data;

          OfficialTravelRequest.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/admin-official-travel-request";
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        });
      }
    };
  },
);

app.controller(
  "AdminOfficialTravelRequestViewController",
  function (
    $scope,
    OfficialTravelRequest,
    $routeParams,
    OfficialTravelRequestApprove,
    OfficialTravelRequestConfirm,
    OfficialTravelRequestDisapproved,
    OfficialTravelRequestCancel,
    FileUploadService,
  ) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      OfficialTravelRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
        // Ensure Angular updates the view with approval_status
        $scope.$apply();
      });
    };

    // Upload approval image (employee after confirmation)
    $scope.uploadApprovalImage = function (data) {
      if (!$scope.approvalImageFile) {
        $.gritter.add({ title: "Warning!", text: "Please select an image to upload." });
        return;
      }

      FileUploadService.uploadWithData(
        api + "official_travel_requests/uploadApprovalImage/" + data.id,
        {},
        $scope.approvalImageFile,
        "POST",
      ).then(
        function (response) {
          var e = response.data;
          if (e.ok) {
            // $.gritter.add({ title: "Successful!", text: "Image uploaded." });
            $scope.load();
            // clear selected file
            $scope.approvalImageFile = null;
            try { $("#approvalImageInput").val(""); } catch (err) {}
          } else {
            $.gritter.add({ title: "Warning!", text: e.msg });
          }
        },
        function (error) {
          $.gritter.add({ title: "Error!", text: "An error occurred while uploading." });
        },
      );
    };

    // Approve uploaded file
    $scope.approveUploadedFile = function (fileField) {
      var updateData = angular.extend({}, $scope.data.OfficialTravelRequest || {}, {
        id: $scope.id,
        approval_status: 1,
      });

      OfficialTravelRequest.update(
        { id: $scope.id },
        { OfficialTravelRequest: updateData },
        function (e) {
          if (e.ok) {
            $.gritter.add({ title: "Successful!", text: "File approved successfully." });
            $scope.load();
            try {
              var event = new CustomEvent("approvalImageStatusChanged", {
                detail: { travelId: $scope.id, approval_status: 1 },
              });
              window.dispatchEvent(event);
            } catch (err) {
              var evt = document.createEvent("Event");
              evt.initEvent("approvalImageStatusChanged", true, true);
              window.dispatchEvent(evt);
            }
          } else {
            $.gritter.add({ title: "Warning!", text: e.msg });
          }
        }
      );
    };

    // Disapprove uploaded file
    $scope.disapproveUploadedFile = function (fileField) {
      var updateData = angular.extend({}, $scope.data.OfficialTravelRequest || {}, {
        id: $scope.id,
        approval_status: 2,
      });

      OfficialTravelRequest.update(
        { id: $scope.id },
        { OfficialTravelRequest: updateData },
        function (e) {
          if (e.ok) {
            $.gritter.add({ title: "Successful!", text: "File disapproved successfully." });
            $scope.load();
            try {
              var event = new CustomEvent("approvalImageStatusChanged", {
                detail: { travelId: $scope.id, approval_status: 2 },
              });
              window.dispatchEvent(event);
            } catch (err) {
              var evt = document.createEvent("Event");
              evt.initEvent("approvalImageStatusChanged", true, true);
              window.dispatchEvent(evt);
            }
          } else {
            $.gritter.add({ title: "Warning!", text: e.msg });
          }
        }
      );
    };

    // Open disapprove image modal
    $scope.openDisapproveModal = function (fileField) {
      $scope.pendingDisapproveField = fileField;
      var imageSrc = $scope.data.OfficialTravelRequest[fileField];
      if (imageSrc) {
        openDisapproveImage($scope.data.OfficialTravelRequest[fileField]);
      }
    };

    // Confirm disapprove
    $scope.confirmDisapprove = function () {
      if ($scope.pendingDisapproveField) {
        var updateData = angular.extend({}, $scope.data.OfficialTravelRequest || {}, {
          id: $scope.id,
          approval_status: 2,
        });

        OfficialTravelRequest.update(
          { id: $scope.id },
          { OfficialTravelRequest: updateData },
          function (e) {
            if (e.ok) {
              $.gritter.add({ title: "Successful!", text: "File disapproved successfully." });
              try { jQuery('#disapproveImageModal').modal('hide'); } catch (err) {}
              // Dispatch event to update DTR rows that track approval image status
              try {
                var event = new CustomEvent("approvalImageStatusChanged", {
                  detail: { travelId: $scope.id, approval_status: 2 },
                });
                window.dispatchEvent(event);
              } catch (err) {
                var evt = document.createEvent("Event");
                evt.initEvent("approvalImageStatusChanged", true, true);
                window.dispatchEvent(evt);
              }

              $scope.load();
            } else {
              $.gritter.add({ title: "Warning!", text: e.msg });
            }
          }
        );
        $scope.pendingDisapproveField = null;
      }
    };

    // Delete uploaded file
    $scope.deleteUploadedFile = function (fileField) {
      bootbox.confirm(
        "Are you sure you want to delete this file?",
        function (e) {
          if (e) {
            var updateData = angular.extend({}, $scope.data.OfficialTravelRequest || {}, { id: $scope.id });
            updateData[fileField] = null;
            // if removing approval image, reset approval_status to neutral (0)
            if (fileField === 'approval_image') {
              updateData.approval_status = 0;
            }

            OfficialTravelRequest.update(
              { id: $scope.id },
              { OfficialTravelRequest: updateData },
              function (e) {
                if (e.ok) {
                  $.gritter.add({ title: "Successful!", text: "File deleted successfully." });
                  // dispatch event if approval image was removed so DTR updates
                  if (fileField === 'approval_image') {
                    try {
                      var event = new CustomEvent("approvalImageStatusChanged", { detail: { travelId: $scope.id, approval_status: 0 } });
                      window.dispatchEvent(event);
                    } catch (err) {
                      var evt = document.createEvent("Event");
                      evt.initEvent("approvalImageStatusChanged", true, true);
                      window.dispatchEvent(evt);
                    }
                  }
                  $scope.load();
                } else {
                  $.gritter.add({ title: "Warning!", text: e.msg });
                }
              }
            );
          }
        }
      );
    };

    $scope.load();

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve application " + data.reference + "?",
        function (e) {
          if (e) {
            OfficialTravelRequestApprove.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: "Official Travel Instruction Sheet Authorization has been endorsed!",
                });
              }

              window.location = "#/admin-official-travel-request";
            });
          }
        },
      );
    };

    $scope.confirm = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel application " + data.reference + "?",
        function (b) {
          if (b) {
            OfficialTravelRequestConfirm.get({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: "Official Travel Instruction Sheet Authorization has been approved!",
                });

                $scope.load();

                window.location = "#/admin-official-travel-request";
              }
            });
          }
        },
      );
    };

    $scope.cancel = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel application " + data.reference + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                OfficialTravelRequestCancel.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Official Travel Instruction Sheet Authorization has been cancelled.",
                      });

                      $scope.load();

                      window.location = "#/admin-official-travel-request";
                    }
                  },
                );
              }
            });
          }
        },
      );
    };

    $scope.disapprove = function (data) {
      bootbox.confirm(
        "Are you sure you want to disapprove application " +
          data.reference +
          "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                OfficialTravelRequestDisapproved.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Official Travel Instruction Sheet Authorization has been disapproved.",
                      });

                      $scope.load();

                      window.location = "#/admin-official-travel-request";
                    }
                  },
                );
              }
            });
          }
        },
      );
    };

    $scope.print = function (id) {
      printTable(base + "print/official_travel_request_view/" + id);
    };

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.reference + " ?",
        function (c) {
          if (c) {
            OfficialTravelRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/official-travel-request";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "AdminOfficialTravelRequestEditController",
  function (
    $scope,
    OfficialTravelRequest,
    Select,
    Employee,
    $routeParams,
    FileUploadService,
  ) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",
      twelvehour: true,
      placement: "top",
    });

    $scope.data = {
      OfficialTravelRequest: {},
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    $scope.load = function () {
      OfficialTravelRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;

        $scope.employee = {};

        $scope.paginator = e.data.paginator;

        $scope.pages = paginator($scope.paginator, 10);

        $("#searched-employee-modal").modal("show");
      });
    };

    $scope.selected = function (employee) {
      $scope.employee = {
        id: employee.id,
        code: employee.code,
        name: employee.name,
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.OfficialTravelRequest.employee_id = $scope.employee.id;

      $scope.data.OfficialTravelRequest.employee_name = $scope.employee.name;

      $scope.data.OfficialTravelRequest.emp_num = $scope.employee.code;

      Employee.get(
        { id: $scope.data.OfficialTravelRequest.employee_id },
        function (response) {
          $scope.data.OfficialTravelRequest.contact =
            response.data.Employee.contact_no;

          $scope.data.OfficialTravelRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.OfficialTravelRequest.designation =
            response.data.Employee.designation;
        },
      );
    };

    // Remove newly selected file
    $scope.removeNewFile = function () {
      $scope.data.OfficialTravelRequest.new_file_upload = null;
      $scope.data.OfficialTravelRequest.new_file_upload_name = null;
      $("#file_upload").val("");
    };

    // Delete existing file
    $scope.deleteFile = function () {
      if (confirm("Are you sure you want to delete this file?")) {
        $scope.data.OfficialTravelRequest.delete_file = true;
        $scope.data.OfficialTravelRequest.file_upload = null;
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.OfficialTravelRequest.employee_id == undefined ||
        $scope.data.OfficialTravelRequest.employee_id == null ||
        $scope.data.OfficialTravelRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",
          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        // Check if there's a new file to upload
        if ($scope.data.OfficialTravelRequest.new_file_upload) {
          FileUploadService.uploadWithData(
            api + "official_travel_requests/" + $scope.id,
            $scope.data.OfficialTravelRequest,
            $scope.data.OfficialTravelRequest.new_file_upload,
            "PUT",
          ).then(
            function (response) {
              var e = response.data;
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });
                window.location = "#/admin-official-travel-request";
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });
              }
            },
            function (error) {
              $.gritter.add({
                title: "Error!",
                text: "An error occurred while updating.",
              });
            },
          );
        } else {
          // No file upload, use regular update
          OfficialTravelRequest.update(
            { id: $scope.id },
            $scope.data,
            function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });
                window.location = "#/admin-official-travel-request";
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });
              }
            },
          );
        }
      }
    };
  },
);
