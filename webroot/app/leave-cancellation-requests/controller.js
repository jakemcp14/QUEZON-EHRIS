app.controller(
  "LeaveCancellationRequestController",
  function ($scope, LeaveCancellationRequest) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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
            LeaveCancellationRequest.remove({ id: data.id }, function (e) {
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
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDispproved !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintDispproved,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };
  },
);

app.controller(
  "LeaveCancellationRequestAddController",
  function ($scope, LeaveCancellationRequest, Employee, Select) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $("#form").validationEngine("attach");

    $(".datepicker")
      .datepicker({
        format: "mm/dd/yyyy",

        autoclose: true,
      })
      .datepicker("setDate", $scope.today);

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "left",
    });

    $scope.data = {
      LeaveCancellationRequest: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "leave-cancellation-ref" }, function (e) {
      $scope.data.LeaveCancellationRequest.reference = e.data;

      Select.get(
        { code: "leave-applications", employee_id: e.employeeId },
        function (e) {
          $scope.applications = e.data;
        },
      );

      Employee.get({ id: e.employeeId }, function (response) {
        $scope.data.LeaveCancellationRequest.employee_name =
          response.data.Employee.full_name;

        $scope.data.LeaveCancellationRequest.emp_num =
          response.data.Employee.employeeNumber;

        $scope.data.LeaveCancellationRequest.position =
          response.data.PlantillaPosition.name;

        $scope.data.LeaveCancellationRequest.office =
          response.data.PlantillaOffice.name;
      });
    });

    $scope.getLeaveApplicationRef = function (id) {
      if ($scope.applications.length > 0) {
        $.each($scope.applications, function (i, val) {
          if (id == val.id) {
            $scope.data.LeaveCancellationRequest.leave_application_ref =
              val.value;
          }
        });
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get({ code: "leave-cancellation-ref" }, function (e) {
          $scope.data.LeaveCancellationRequest.reference = e.data;

          LeaveCancellationRequest.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/leave-cancellation-requests";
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
  "LeaveCancellationRequestViewController",
  function ($scope, LeaveCancellationRequest, $routeParams) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      LeaveCancellationRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.print = function (id) {
      printTable(base + "print/raw_manual_entry_request/" + id);
    };

    // remove
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.reference + " ?",
        function (c) {
          if (c) {
            LeaveCancellationRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/leave-cancellation-requests";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "LeaveCancellationRequestEditController",
  function (
    $scope,
    LeaveCancellationRequest,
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

      placement: "left",
    });

    $scope.data = {
      LeaveCancellationRequest: {},
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    $scope.load = function () {
      LeaveCancellationRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        Select.get(
          {
            code: "leave-applications",
            employee_id: $scope.data.LeaveCancellationRequest.employee_id,
          },
          function (e) {
            $scope.applications = e.data;
          },
        );
      });
    };

    $scope.getLeaveApplicationRef = function (id) {
      if ($scope.applications.length > 0) {
        $.each($scope.applications, function (i, val) {
          if (id == val.id) {
            $scope.data.LeaveCancellationRequest.leave_application_ref =
              val.value;
          }
        });
      }
    };

    $scope.load();

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        LeaveCancellationRequest.update(
          { id: $scope.id },
          $scope.data,
          function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/leave-cancellation-requests";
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
  "AdminLeaveCancellationRequestController",
  function ($scope, LeaveCancellationRequest) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.pending = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 0;

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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

      LeaveCancellationRequest.query(options, function (e) {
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
            LeaveCancellationRequest.remove({ id: data.id }, function (e) {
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
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDispproved !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintDispproved,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/leave_cancellation_request?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/leave_cancellation_request?print=1");
      }
    };
  },
);

app.controller(
  "AdminLeaveCancellationRequestAddController",
  function ($scope, LeaveCancellationRequest, Employee, Select) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $("#form").validationEngine("attach");

    $(".datepicker")
      .datepicker({
        format: "mm/dd/yyyy",

        autoclose: true,
      })
      .datepicker("setDate", $scope.today);

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "left",
    });

    $scope.data = {
      LeaveCancellationRequest: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "leave-cancellation-ref" }, function (e) {
      $scope.data.LeaveCancellationRequest.reference = e.data;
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
      $scope.data.LeaveCancellationRequest.employee_id = $scope.employee.id;

      $scope.data.LeaveCancellationRequest.employee_name = $scope.employee.name;

      $scope.data.LeaveCancellationRequest.emp_num = $scope.employee.code;

      Select.get(
        {
          code: "leave-applications",
          employee_id: $scope.data.LeaveCancellationRequest.employee_id,
        },
        function (e) {
          $scope.applications = e.data;
        },
      );

      Employee.get(
        { id: $scope.data.LeaveCancellationRequest.employee_id },
        function (response) {
          $scope.data.LeaveCancellationRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.LeaveCancellationRequest.office =
            response.data.PlantillaOffice.name;
        },
      );
    };

    $scope.getLeaveApplicationRef = function (id) {
      if ($scope.applications.length > 0) {
        $.each($scope.applications, function (i, val) {
          if (id == val.id) {
            $scope.data.LeaveCancellationRequest.leave_application_ref =
              val.value;
          }
        });
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LeaveCancellationRequest.employee_id == undefined ||
        $scope.data.LeaveCancellationRequest.employee_id == null ||
        $scope.data.LeaveCancellationRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        Select.get({ code: "leave-cancellation-ref" }, function (e) {
          $scope.data.LeaveCancellationRequest.reference = e.data;

          LeaveCancellationRequest.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/admin-leave-cancellation-requests";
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
  "AdminLeaveCancellationRequestViewController",
  function (
    $scope,
    LeaveCancellationRequest,
    $routeParams,
    LeaveCancellationRequestApprove,
    LeaveCancellationRequestConfirm,
    LeaveCancellationRequestDisapproved,
    LeaveCancellationRequestCancel,
  ) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      LeaveCancellationRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve application " + data.reference + "?",
        function (e) {
          if (e) {
            LeaveCancellationRequestApprove.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: "Leave Cancellation Request has been approved.",
                });
              }

              window.location = "#/admin-employment-certificate";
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
            LeaveCancellationRequestConfirm.get({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();

                window.location = "#/admin-employment-certificate";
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

                LeaveCancellationRequestCancel.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Leave Cancellation Request has been cancelled.",
                      });

                      $scope.load();

                      window.location = "#/admin-employment-certificate";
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

                LeaveCancellationRequestDisapproved.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Leave Cancellation Request has been disapproved.",
                      });

                      $scope.load();

                      window.location = "#/admin-employment-certificate";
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
      printTable(base + "print/raw_manual_entry_request/" + id);
    };

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.reference + " ?",
        function (c) {
          if (c) {
            LeaveCancellationRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/admin-employment-certificate";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "AdminLeaveCancellationRequestEditController",
  function (
    $scope,
    LeaveCancellationRequest,
    Select,
    Employee,
    $routeParams,
    Select,
  ) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker")
      .datepicker({
        format: "mm/dd/yyyy",

        autoclose: true,
      })
      .datepicker("setDate", $scope.today);

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "left",
    });

    $scope.data = {
      LeaveCancellationRequest: {},
    };

    $scope.load = function () {
      LeaveCancellationRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        Select.get(
          {
            code: "leave-applications",
            employee_id: $scope.data.LeaveCancellationRequest.employee_id,
          },
          function (e) {
            $scope.applications = e.data;
          },
        );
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
      $scope.data.LeaveCancellationRequest.employee_id = $scope.employee.id;

      $scope.data.LeaveCancellationRequest.employee_name = $scope.employee.name;

      $scope.data.LeaveCancellationRequest.emp_num = $scope.employee.code;

      Select.get(
        {
          code: "leave-applications",
          employee_id: $scope.data.LeaveCancellationRequest.employee_id,
        },
        function (e) {
          $scope.applications = e.data;
        },
      );

      Employee.get(
        { id: $scope.data.LeaveCancellationRequest.employee_id },
        function (response) {
          $scope.data.LeaveCancellationRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.LeaveCancellationRequest.office =
            response.data.PlantillaOffice.name;
        },
      );
    };

    $scope.getLeaveApplicationRef = function (id) {
      if ($scope.applications.length > 0) {
        $.each($scope.applications, function (i, val) {
          if (id == val.id) {
            $scope.data.LeaveCancellationRequest.leave_application_ref =
              val.value;
          }
        });
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LeaveCancellationRequest.employee_id == undefined ||
        $scope.data.LeaveCancellationRequest.employee_id == null ||
        $scope.data.LeaveCancellationRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        LeaveCancellationRequest.update(
          { id: $scope.id },
          $scope.data,
          function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/admin-leave-cancellation-requests";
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
