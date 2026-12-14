app.controller("PassSlipController", function ($scope, PassSlip) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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
      "Are you sure you want to delete " + data.ref_no + "?",
      function (b) {
        if (b) {
          PassSlip.remove({ id: data.id }, function (e) {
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
        base + "print/pass_slip?print=1" + $scope.conditionsPrintPending,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printApproved = function () {
    if ($scope.conditionsPrintApproved !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintApproved,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printConfirmed = function () {
    if ($scope.conditionsPrintConfirmed !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintConfirmed,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printDisapproved = function () {
    if ($scope.conditionsPrintDispproved !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintDispproved,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printCancelled = function () {
    if ($scope.conditionsPrintCancelled !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintCancelled,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };
});

app.controller(
  "PassSlipAddController",
  function ($scope, PassSlip, Employee, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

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
      PassSlip: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "pass_slip" }, function (e) {
      $scope.data.PassSlip.ref_no = e.data;

      Employee.get({ id: e.employeeId }, function (response) {
        $scope.data.PassSlip.employee_name = response.data.Employee.full_name;

        $scope.data.PassSlip.emp_num = response.data.Employee.employeeNumber;

        $scope.data.PassSlip.position = response.data.PlantillaPosition.name;

        $scope.data.PassSlip.contact = response.data.Employee.contact_no;

        $scope.data.PassSlip.designation = response.data.Employee.designation;
      });
    });

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get({ code: "pass_slip" }, function (e) {
          $scope.data.PassSlip.ref_no = e.data;

          PassSlip.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/pass-slip";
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
  "PassSlipViewController",
  function ($scope, PassSlip, $routeParams) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      PassSlip.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.print = function (id) {
      printTable(base + "print/pass_slip_view/" + id);
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.ref_no + " ?",
        function (c) {
          if (c) {
            PassSlip.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/pass-slip";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "PassSlipEditController",
  function ($scope, PassSlip, Select, $routeParams, Select) {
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
      PassSlip: {},
    };

    $scope.load = function () {
      PassSlip.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        PassSlip.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/pass-slip";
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

app.controller("AdminPassSlipController", function ($scope, PassSlip) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  $scope.pending = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 0;

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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

    PassSlip.query(options, function (e) {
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
      "Are you sure you want to delete " + data.ref_no + "?",
      function (b) {
        if (b) {
          PassSlip.remove({ id: data.id }, function (e) {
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
        base + "print/pass_slip?print=1" + $scope.conditionsPrintPending,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printApproved = function () {
    if ($scope.conditionsPrintApproved !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintApproved,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printConfirmed = function () {
    if ($scope.conditionsPrintConfirmed !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintConfirmed,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printDisapproved = function () {
    if ($scope.conditionsPrintDispproved !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintDispproved,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };

  $scope.printCancelled = function () {
    if ($scope.conditionsPrintCancelled !== "") {
      printTable(
        base + "print/pass_slip?print=1" + $scope.conditionsPrintCancelled,
      );
    } else {
      printTable(base + "print/pass_slip?print=1");
    }
  };
});

app.controller(
  "AdminPassSlipAddController",
  function ($scope, PassSlip, Employee, Select) {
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
      PassSlip: {
        date_filed: $scope.today,
      },
    };

    Select.get({ code: "pass_slip" }, function (e) {
      $scope.data.PassSlip.ref_no = e.data;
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
      $scope.data.PassSlip.employee_id = $scope.employee.id;

      $scope.data.PassSlip.employee_name = $scope.employee.name;

      $scope.data.PassSlip.emp_num = $scope.employee.code;

      Employee.get(
        { id: $scope.data.PassSlip.employee_id },
        function (response) {
          $scope.data.PassSlip.contact = response.data.Employee.contact_no;

          $scope.data.PassSlip.position = response.data.PlantillaPosition.name;

          $scope.data.PassSlip.designation = response.data.Employee.designation;
        },
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.PassSlip.employee_id == undefined ||
        $scope.data.PassSlip.employee_id == null ||
        $scope.data.PassSlip.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        Select.get({ code: "pass_slip" }, function (e) {
          $scope.data.PassSlip.ref_no = e.data;

          PassSlip.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/admin-pass-slip";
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
  "AdminPassSlipViewController",
  function (
    $scope,
    PassSlip,
    $routeParams,
    PassSlipApprove,
    PassSlipConfirm,
    PassSlipDisapproved,
    PassSlipCancel,
  ) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      PassSlip.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.print = function (id) {
      printTable(base + "print/pass_slip_view/?id=" + id);
    };

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve application " + data.ref_no + "?",
        function (e) {
          if (e) {
            PassSlipApprove.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: "Pass Slip Application has been approved.",
                });
              }

              window.location = "#/admin-pass-slip";
            });
          }
        },
      );
    };

    $scope.confirm = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel application " + data.ref_no + "?",
        function (b) {
          if (b) {
            PassSlipConfirm.get({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: "Pass Slip Application has been confirmed.",
                });

                $scope.load();

                window.location = "#/admin-pass-slip";
              }
            });
          }
        },
      );
    };

    $scope.cancel = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel application " + data.ref_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                PassSlipCancel.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Pass Slip Application has been cancelled.",
                      });

                      $scope.load();

                      window.location = "#/admin-pass-slip";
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
        "Are you sure you want to disapprove application " + data.ref_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                PassSlipDisapproved.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Pass Slip Application has been disapproved.",
                      });

                      $scope.load();

                      window.location = "#/admin-pass-slip";
                    }
                  },
                );
              }
            });
          }
        },
      );
    };

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.ref_no + " ?",
        function (c) {
          if (c) {
            PassSlip.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/pass-slip";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "AdminPassSlipEditController",
  function ($scope, PassSlip, Employee, Select, $routeParams, Select) {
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
      PassSlip: {},
    };

    $scope.load = function () {
      PassSlip.get({ id: $scope.id }, function (e) {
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
      $scope.data.PassSlip.employee_id = $scope.employee.id;

      $scope.data.PassSlip.employee_name = $scope.employee.name;

      $scope.data.PassSlip.emp_num = $scope.employee.code;

      Employee.get(
        { id: $scope.data.PassSlip.employee_id },
        function (response) {
          $scope.data.PassSlip.contact = response.data.Employee.contact_no;

          $scope.data.PassSlip.position = response.data.PlantillaPosition.name;

          $scope.data.PassSlip.designation = response.data.Employee.designation;
        },
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.PassSlip.employee_id == undefined ||
        $scope.data.PassSlip.employee_id == null ||
        $scope.data.PassSlip.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",

          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        PassSlip.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/admin-pass-slip";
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
