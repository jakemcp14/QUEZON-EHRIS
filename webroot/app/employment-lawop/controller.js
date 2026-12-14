app.controller(
  "EmploymentLawopController",
  function ($scope, EmploymentClearance, LawopRequest) {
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

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrint = e.conditionsPrint;
          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.endorsed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      options["per_employee"] = 1;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasEndorsed = e.data;

          $scope.conditionsPrintEndorsed = e.conditionsPrint;
          // paginator

          $scope.paginatorEndorsed = e.paginator;

          $scope.pagesEndorsed = paginator($scope.paginatorEndorsed, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 2;

      options["per_employee"] = 1;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasApproved = e.data;

          $scope.conditionsPrintApproved = e.conditionsPrint;
          // paginator

          $scope.paginatorApproved = e.paginator;

          $scope.pagesApproved = paginator($scope.paginatorApproved, 5);
        }
      });
    };

    $scope.disapproved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 3;

      options["per_employee"] = 1;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasDisapproved = e.data;

          $scope.conditionsPrintDisapproved = e.conditionsPrint;

          // paginator

          $scope.paginatorDisapproved = e.paginator;

          $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);
        }
      });
    };

    $scope.cancelled = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      options["per_employee"] = 1;

      EmploymentClearance.query(options, function (e) {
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

      $scope.endorsed(options);

      $scope.approved(options);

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

    // remove Leave

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.control_no + "?",
        function (b) {
          if (b) {
            LawopRequest.remove({ id: data.id }, function (e) {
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
      if ($scope.conditionsPrint !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrint);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printEndorsed = function () {
      if ($scope.conditionsPrintEndorsed !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintEndorsed);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintApproved);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDisapproved !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintDisapproved);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintCancelled);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    // $scope.print = function () {
    //   if ($scope.conditionsPrint !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrint,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printEndorsed = function () {
    //   if ($scope.conditionsPrintEndorsed !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintEndorsed,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printApproved = function () {
    //   if ($scope.conditionsPrintApproved !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintApproved,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printDisapproved = function () {
    //   if ($scope.conditionsPrintDisapproved !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintDisapproved,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printCancelled = function () {
    //   if ($scope.conditionsPrintCancelled !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintCancelled,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };
  },
);

app.controller(
  "EmploymentLawopAddController",
  function ($scope, EmploymentClearance, Employee, Select, LawopRequest) {
    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      LawopRequest: {},
    };

    Select.get({ code: "employment-lawop-code" }, function (e) {
      $scope.data.LawopRequest.control_no = e.data;

      Employee.get({ id: e.employeeId }, function (response) {
        $scope.data.LawopRequest.employee_id = response.data.Employee.id;

        $scope.data.LawopRequest.employee_name =
          response.data.Employee.full_name;

        $scope.data.LawopRequest.employee_number =
          response.data.Employee.employeeNumber;

        $scope.data.LawopRequest.contact = response.data.Employee.contact_no;

        $scope.data.LawopRequest.position_id =
          response.data.PlantillaPosition.id;

        $scope.data.LawopRequest.position =
          response.data.PlantillaPosition.name;

        $scope.data.LawopRequest.office_id = response.data.PlantillaOffice.id;

        $scope.data.LawopRequest.office = response.data.PlantillaOffice.name;
      });
    });

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get({ code: "employment-lawop-code" }, function (e) {
          $scope.data.LawopRequest.control_no = e.data;

          LawopRequest.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/employment-lawop";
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
  "EmploymentLawopViewController",
  function ($scope, $routeParams, EmploymentClearance, Select, LawopRequest) {
    $scope.id = $routeParams.id;

    $scope.data = {};

    // load

    $scope.load = function () {
      LawopRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.print = function (id) {
      printTable(base + "print/employment_clearance_view/" + id);
    };

    $scope.printWithAmount = function (id) {
      printTable(base + "print/employment_certificate_view_with_amount/" + id);
    };

    $scope.load();

    // remove
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.control_no + " ?",
        function (c) {
          if (c) {
            LawopRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/employment-lawop";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "EmploymentLawopEditController",
  function (
    $scope,
    $routeParams,
    EmploymentClearance,
    Employee,
    Select,
    LawopRequest,
  ) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      LawopRequest: {},
    };

    // load

    $scope.load = function () {
      LawopRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        LawopRequest.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/employment-lawop";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  },
);

app.controller(
  "AdminEmploymentLawopController",
  function ($scope, EmploymentClearance, LawopRequest) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.pending = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 0;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrint = e.conditionsPrint;
          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.endorsed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasEndorsed = e.data;

          $scope.conditionsPrintEndorsed = e.conditionsPrint;
          // paginator

          $scope.paginatorEndorsed = e.paginator;

          $scope.pagesEndorsed = paginator($scope.paginatorEndorsed, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 2;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasApproved = e.data;

          $scope.conditionsPrintApproved = e.conditionsPrint;
          // paginator

          $scope.paginatorApproved = e.paginator;

          $scope.pagesApproved = paginator($scope.paginatorApproved, 5);
        }
      });
    };

    $scope.disapproved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 3;

      LawopRequest.query(options, function (e) {
        if (e.ok) {
          $scope.datasDisapproved = e.data;

          $scope.conditionsPrintDisapproved = e.conditionsPrint;

          // paginator

          $scope.paginatorDisapproved = e.paginator;

          $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);
        }
      });
    };

    $scope.cancelled = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      LawopRequest.query(options, function (e) {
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

      $scope.endorsed(options);

      $scope.approved(options);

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

    // remove Leave

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.control_no + "?",
        function (b) {
          if (b) {
            LawopRequest.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg``,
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
      if ($scope.conditionsPrint !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrint);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printEndorsed = function () {
      if ($scope.conditionsPrintEndorsed !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintEndorsed);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintApproved);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDisapproved !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintDisapproved);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(base + "print/employment_lawop?print=1" + $scope.conditionsPrintCancelled);
      } else {
        printTable(base + "print/employment_lawop?print=1");
      }
    };

    // $scope.print = function () {
    //   if ($scope.conditionsPrint !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrint,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printEndorsed = function () {
    //   if ($scope.conditionsPrintEndorsed !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintEndorsed,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printApproved = function () {
    //   if ($scope.conditionsPrintApproved !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintApproved,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printDisapproved = function () {
    //   if ($scope.conditionsPrintDisapproved !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintDisapproved,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    // $scope.printCancelled = function () {
    //   if ($scope.conditionsPrintCancelled !== "") {
    //     printTable(
    //       base +
    //         "print/employment_certificates?print=1" +
    //         $scope.conditionsPrintCancelled,
    //     );
    //   } else {
    //     printTable(base + "print/employment_certificates?print=1");
    //   }
    // };

    
  },
);

app.controller(
  "AdminEmploymentLawopAddController",
  function ($scope, EmploymentClearance, Employee, Select, LawopRequest) {
    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    $scope.data = {
      LawopRequest: {},
    };

    Select.get({ code: "employment-lawop-code" }, function (e) {
      $scope.data.LawopRequest.control_no = e.data;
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
      $scope.data.LawopRequest.employee_id = $scope.employee.id;

      $scope.data.LawopRequest.employee_name = $scope.employee.name;

      $scope.data.LawopRequest.employee_number = $scope.employee.code;

      Employee.get(
        { id: $scope.data.LawopRequest.employee_id },
        function (response) {
          $scope.data.LawopRequest.contact = response.data.Employee.contact_no;

          $scope.data.LawopRequest.position_id =
            response.data.PlantillaPosition.id;

          $scope.data.LawopRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.LawopRequest.office_id = response.data.PlantillaOffice.id;

          $scope.data.LawopRequest.office = response.data.PlantillaOffice.name;
        },
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LawopRequest.employee_id == undefined ||
        $scope.data.LawopRequest.employee_id == null ||
        $scope.data.LawopRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        Select.get({ code: "employment-lawop-code" }, function (e) {
          $scope.data.LawopRequest.control_no = e.data;

          LawopRequest.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/admin-employment-lawop";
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
  "AdminEmploymentLawopViewController",
  function (
    $scope,
    EmploymentClearance,
    LawopRequest,
    $routeParams,
    EmploymentClearanceSaveAmount,
    LawopRequestEndorse,
    LawopRequestApprove,
    LawopRequestDisapprove,
    LawopRequestCancel,
  ) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      LawopRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.saveAmount = function () {
      bootbox.confirm(
        "Are you sure you want to save amount details?",
        function (e) {
          if (e) {
            $scope.data.LawopRequest.basic_salary = number_format(
              $scope.data.LawopRequest.basic_salary,
              2,
              ".",
              "",
            );

            $scope.data.LawopRequest.pera = number_format(
              $scope.data.LawopRequest.pera,
              2,
              ".",
              "",
            );

            $scope.data.LawopRequest.uniform_allowance = number_format(
              $scope.data.LawopRequest.uniform_allowance,
              2,
              ".",
              "",
            );

            $scope.data.LawopRequest.mid_year_bonus = number_format(
              $scope.data.LawopRequest.mid_year_bonus,
              2,
              ".",
              "",
            );

            $scope.data.LawopRequest.year_end_bonus = number_format(
              $scope.data.LawopRequest.year_end_bonus,
              2,
              ".",
              "",
            );

            $scope.data.LawopRequest.cash_gift = number_format(
              $scope.data.LawopRequest.cash_gift,
              2,
              ".",
              "",
            );

            EmploymentClearanceSaveAmount.save(
              { id: $scope.id },
              $scope.data,
              function (e) {
                if (e.ok) {
                  $scope.load();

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
              },
            );
          }
        },
      );
    };

    $scope.endorse = function (data) {
      bootbox.confirm(
        "Are you sure you want to endorse request " + data.control_no + "?",
        function (e) {
          if (e) {
            LawopRequestEndorse.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/admin-employment-lawop";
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

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve request " + data.control_no + "?",
        function (e) {
          if (e) {
            LawopRequestApprove.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/admin-employment-lawop";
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

    $scope.cancel = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel request " + data.control_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                LawopRequestCancel.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Employment Lawop has been succesfully cancelled.",
                      });

                      $scope.load();

                      window.location = "#/admin-employment-lawop";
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
        "Are you sure you want to disapprove request " + data.control_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                LawopRequestDisapprove.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Employment Clearance has been succesfully disapproved.",
                      });

                      $scope.load();

                      window.location = "#/admin-employment-lawop";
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
      printTable(base + "print/employment_lawop_view/" + id);
    };

    $scope.printWithAmount = function (id) {
      printTable(base + "print/employment_lawop_view/" + id);
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.control_no + " ?",
        function (c) {
          if (c) {
            LeaveApplication.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/admin-employment-lawop";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "AdminEmploymentLawopEditController",
  function (
    $scope,
    EmploymentClearance,
    Employee,
    Select,
    $routeParams,
    Select,
    LawopRequest,
  ) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    $scope.data = {
      LawopRequest: {},
    };

    $scope.load = function () {
      LawopRequest.get({ id: $scope.id }, function (e) {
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
      $scope.data.LawopRequest.employee_id = $scope.employee.id;

      $scope.data.LawopRequest.employee_name = $scope.employee.name;

      $scope.data.LawopRequest.employee_number = $scope.employee.code;

      Employee.get(
        { id: $scope.data.LawopRequest.employee_id },
        function (response) {
          $scope.data.LawopRequest.contact = response.data.Employee.contact_no;

          $scope.data.LawopRequest.position_id =
            response.data.PlantillaPosition.id;

          $scope.data.LawopRequest.position =
            response.data.PlantillaPosition.name;

          $scope.data.LawopRequest.office_id = response.data.PlantillaOffice.id;

          $scope.data.LawopRequest.office = response.data.PlantillaOffice.name;
        },
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LawopRequest.employee_id == undefined ||
        $scope.data.LawopRequest.employee_id == null ||
        $scope.data.LawopRequest.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        LawopRequest.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/admin-employment-lawop";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  },
);
