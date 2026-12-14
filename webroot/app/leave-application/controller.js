app.controller(
  "LeaveApplicationController",
  function ($scope, LeaveApplication) {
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

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrintPending = e.conditionsPrint;
          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.certify = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      options["per_employee"] = 1;

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datasCertify = e.data;

          $scope.conditionsPrintCertify = e.conditionsPrint;
          // paginator

          $scope.paginatorCertify = e.paginator;

          $scope.pagesCertify = paginator($scope.paginatorCertify, 5);
        }
      });
    };

    $scope.confirmed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 5;

      options["per_employee"] = 1;

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datasConfirmed = e.data;

          $scope.conditionsPrintConfirmed = e.conditionsPrint;
          // paginator

          $scope.paginatorConfirmed = e.paginator;

          $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      options["per_employee"] = 1;

      LeaveApplication.query(options, function (e) {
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

      options["status"] = 2;

      options["per_employee"] = 1;

      LeaveApplication.query(options, function (e) {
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

      options["status"] = 3;

      options["per_employee"] = 1;

      LeaveApplication.query(options, function (e) {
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

      $scope.confirmed(options);

      $scope.certify(options);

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
        "Are you sure you want to delete " + data.refference + "?",
        function (b) {
          if (b) {
            LeaveApplication.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load({
                  page: $scope.paginator.page,

                  search: $scope.searchTxt,
                });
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
            "print/leave_application?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDisapproved !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintDisapproved,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printCertify = function () {
      if ($scope.conditionsPrintCertify !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintCertify,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };
  },
);
app.controller(
  "LeaveApplicationAddController",
  function ($scope, $http, LeaveApplication, Employee, Select) {
    $("#form").validationEngine("attach");

    // Handles the leave attachment <input type="file"> onchange
    $scope.fileChanged = function (input) {
      var f = input.files && input.files[0];
      if (f) {
        $scope.data = $scope.data || {};
        $scope.data.LeaveApplication = $scope.data.LeaveApplication || {};
        $scope.data.LeaveApplication.attachment =
          "uploads/leave_attachments/" + f.name;
        $scope.data.LeaveApplication.leave_attachment_file = f;
        $scope.$apply();
      }
    };

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
      todayHighlight: true,
    });

    $scope.data = {
      LeaveApplication: {},
    };

    // Load leave types
    Select.get({ code: "type-of-leaves" }, function (e) {
      $scope.type_of_leaves = e.data;
    });

    // Auto-populate employee data for the logged-in user
    Select.get({ code: "leaveapplication" }, function (e) {
      $scope.data.LeaveApplication.reference = e.data;

      // Get employee ID from the session/response and auto-select
      if (e.employeeId) {
        // Auto-select the logged-in user
        Employee.get({ id: e.employeeId }, function (response) {
          if (response.ok && response.data) {
            // Set selectedEmployee to simulate user selection
            $scope.selectedEmployee = {
              id: response.data.Employee.id,
              code: response.data.Employee.employeeNumber,
              name: response.data.Employee.full_name,
            };

            // Call employeeData to populate the form
            $scope.employeeData(e.employeeId);
          }
        });
      }
    });

    // Search employee function
    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};
      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;
        $scope.selectedEmployee = {}; // Reset selected employee
        $scope.paginator = e.data.paginator;
        $scope.pages = paginator($scope.paginator, 10);
        $("#searched-employee-modal").modal("show");
      });
    };

    // This function is called when user clicks radio button in modal
    $scope.selectEmployee = function (employee) {
      $scope.selectedEmployee = {
        id: employee.id,
        code: employee.code,
        name: employee.name,
        office: employee.PlantillaOffice.name,
      };
    };

    // This function is called when user clicks OK button in modal
    $scope.confirmEmployee = function () {
      if ($scope.selectedEmployee && $scope.selectedEmployee.id) {
        $scope.employeeData($scope.selectedEmployee.id);
      }
    };

    $scope.employeeData = function (id) {
      // Fetch employee data from server
      Employee.get({ id: id }, function (response) {


        console.log(response);
        if (response.ok && response.data) {
          // If no selectedEmployee, populate from the Employee API response (auth user)
          if (!$scope.selectedEmployee || !$scope.selectedEmployee.id) {
            $scope.selectedEmployee = {
              id: response.data.Employee.id,
              code: response.data.Employee.employeeNumber,
              name: response.data.Employee.full_name,
              office: response.data.PlatillaOffice.name,
            };
          }
          // Always use selectedEmployee data for name parsing
          $scope.data.LeaveApplication.employee_id = $scope.selectedEmployee.id;
          $scope.data.LeaveApplication.employee_name =
            $scope.selectedEmployee.name;
            $scope.data.LeaveApplication.emp_num = $scope.selectedEmployee.code;
          $scope.data.LeaveApplication.emp_num = $scope.selectedEmployee.code;
          
          console.log($scope.selectedEmployee);

          // Parse the name for display in separate fields
          var properName = $scope.selectedEmployee.name || "";

          if (properName) {
            // Check if name has comma separator (LAST, FIRST format)
            if (properName.indexOf(",") > -1) {
              // Format: "LAST_NAME, FIRST_NAME MIDDLE_NAME"
              var nameParts = properName.split(",");

              $scope.data.LeaveApplication.last_name = nameParts[0].trim();

              if (nameParts.length > 1) {
                var firstMiddle = nameParts[1].trim();
                var firstMiddleParts = firstMiddle.split(" ");

                $scope.data.LeaveApplication.first_name =
                  firstMiddleParts[0] || "";
                $scope.data.LeaveApplication.middle_name =
                  firstMiddleParts.slice(1).join(" ") || "";
              } else {
                $scope.data.LeaveApplication.first_name = "";
                $scope.data.LeaveApplication.middle_name = "";
              }
            } else {
              // Format: "FIRST_NAME MIDDLE_NAME LAST_NAME" or "FIRST_NAME LAST_NAME"
              var nameParts = properName.trim().split(" ");

              if (nameParts.length === 1) {
                // Only one word - put in first name
                $scope.data.LeaveApplication.first_name = nameParts[0];
                $scope.data.LeaveApplication.middle_name = "";
                $scope.data.LeaveApplication.last_name = "";
              } else if (nameParts.length === 2) {
                // Two words - first and last
                $scope.data.LeaveApplication.first_name = nameParts[0];
                $scope.data.LeaveApplication.middle_name = "";
                $scope.data.LeaveApplication.last_name = nameParts[1];
              } else {
                // Three or more words - assume last word is surname
                $scope.data.LeaveApplication.first_name = nameParts[0];
                $scope.data.LeaveApplication.middle_name = nameParts
                  .slice(1, -1)
                  .join(" ");
                $scope.data.LeaveApplication.last_name =
                  nameParts[nameParts.length - 1];
              }
            }
          } else {
            $scope.data.LeaveApplication.first_name = "";
            $scope.data.LeaveApplication.middle_name = "";
            $scope.data.LeaveApplication.last_name = "";
          }

          // Populate other fields (same for both cases)
          $scope.data.LeaveApplication.contact =
            response.data.Employee.contact_no;
          $scope.data.LeaveApplication.position =
            response.data.PlantillaPosition.name;
          $scope.data.LeaveApplication.designation =
            response.data.Employee.designation;
          $scope.data.LeaveApplication.salary =
            response.data.PlantillaPosition.salary;
          // console.log("SALARY: ", response.data.PlantillaPosition.salary);

          $scope.data.LeaveApplication.PlantillaOffice.name =
            response.data.PlantillaOffice.name;
          // // Optional: Set office/department if available
          // if (response.data.Employee.office_department) {
          //   $scope.data.LeaveApplication.office_department = response.data.Employee.office_department;
          // }
        }
      });
    };

    $scope.getType = function (id) {
      // 1. SET THE SELECTED REASON (loop)
      if ($scope.type_of_leaves.length > 0) {
        angular.forEach($scope.type_of_leaves, function (value) {
          if (id == value.id) {
            $scope.data.LeaveApplication.reason = value.value;
          }
        });
      }

      // 2. SHOW/HIDE TEXTAREA (outside loop)
      if (id == 33) {
        $scope.showReasonDetails = true;
      } else {
        $scope.showReasonDetails = false;
        $scope.data.LeaveApplication.other_reason = "";
      }
    };

    $scope.changeVacationLocation = function () {
      if (
        $scope.data.LeaveApplication.vacation_location ===
        "Within the Philippines"
      ) {
        // Enable
        // vacation_location_specify stays active

        // Disable & clear the other field
        $scope.data.LeaveApplication.vacation_abroad = "";
      }

      if ($scope.data.LeaveApplication.vacation_location === "Abroad") {
        // Enable vacation_abroad

        // Disable & clear Philippines field
        $scope.data.LeaveApplication.vacation_location_specify = "";
      }
    };

    // $scope.getType = function(id) {
    //   if ($scope.type_of_leaves.length > 0) {
    //     $.each($scope.type_of_leaves, function(i, value) {
    //       if (id == value.id) {
    //         $scope.data.LeaveApplication.reason = value.value;
    //       }
    //     });
    //   }
    // }

    $scope.computeDate = function () {
      if (
        $scope.data.LeaveApplication.no_of_days !== undefined &&
        $scope.data.LeaveApplication.no_of_days !== "" &&
        $scope.data.LeaveApplication.no_of_days !== null &&
        $scope.data.LeaveApplication.date_from !== undefined &&
        $scope.data.LeaveApplication.date_from !== "" &&
        $scope.data.LeaveApplication.date_from !== null
      ) {
        var loop = $scope.data.LeaveApplication.no_of_days;
        var days = [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ];

        for (var i = 1; i <= loop; i++) {
          $scope.data.LeaveApplication.date_to = Date.parse(
            Date.parse($scope.data.LeaveApplication.date_from).toString(
              "yyyy-MM-dd",
            ),
          )
            .add(parseInt(i) - 1)
            .days()
            .toString("MM/dd/yyyy");

          var date = new Date($scope.data.LeaveApplication.date_to);
          var dayName = days[date.getDay()];

          if (dayName == "Saturday" || dayName == "Sunday") {
            loop++;
          }
        }
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get(
          {
            code: "validate-leave",
            date: $scope.data.LeaveApplication.date_filed,
            reason_id: $scope.data.LeaveApplication.reason_id,
            employee_id: $scope.data.LeaveApplication.employee_id,
            no_of_days: $scope.data.LeaveApplication.no_of_days,
          },
          function (respo) {
            if (respo.data.ok) {
              Select.get({ code: "leaveapplication" }, function (e) {
                $scope.data.LeaveApplication.reference = e.data;

                var formData = new FormData();
                angular.forEach($scope.data.LeaveApplication, function (value, key) {
                  if (value === undefined || value === null) {
                    return;
                  }

                  if (key === "leave_attachment_file") {
                    return;
                  }

                  if (angular.isObject(value)) {
                    formData.append("LeaveApplication[" + key + "]", JSON.stringify(value));
                  } else {
                    formData.append("LeaveApplication[" + key + "]", value);
                  }
                });

                if (
                  $scope.data.LeaveApplication.leave_attachment_file &&
                  $scope.data.LeaveApplication.leave_attachment_file.size > 0
                ) {
                  formData.append(
                    "leave_attachment",
                    $scope.data.LeaveApplication.leave_attachment_file,
                  );
                }

                $http
                  .post(api + "leave_applications", formData, {
                    transformRequest: angular.identity,
                    headers: { "Content-Type": undefined },
                  })
                  .then(
                    function (response) {
                      var e = response.data;
                      if (e.ok) {
                        $.gritter.add({
                          title: "Successful!",
                          text: e.msg,
                        });
                        window.location = "#/leave-application";
                      } else {
                        $.gritter.add({
                          title: "Warning!",
                          text: e.msg,
                        });
                      }
                    },
                    function () {
                      $.gritter.add({
                        title: "Error!",
                        text: "An error occurred while saving.",
                      });
                    },
                  );
              });
            } else {
              $.gritter.add({
                title: "Warning!",
                text: respo.data.msg,
              });
            }
          },
        );
      }
    };
  },
);
app.controller(
  "LeaveApplicationViewController",
  function ($scope, $routeParams, DeleteSelected, LeaveApplication, Select) {
    $scope.id = $routeParams.id;

    $scope.data = {};

    // load

    $scope.load = function () {
      LeaveApplication.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        // console.log($scope.data);
      });
    };

    $scope.print = function (id) {
      printTable(base + "print/leave_application_view/" + id);
    };

    $scope.load();

    // remove
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.reference + " ?",
        function (c) {
          if (c) {
            LeaveApplication.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/leave-application";
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "LeaveApplicationEditController",
  function ($scope, $routeParams, LeaveApplication, Employee, Select) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      LeaveApplication: {},
    };

    Select.get({ code: "type-of-leaves" }, function (e) {
      $scope.type_of_leaves = e.data;
    });

    // load

    $scope.load = function () {
      LeaveApplication.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();
    $scope.getType = function (id, reason_id) {
      // 1. SET THE SELECTED REASON (loop)
      if ($scope.type_of_leaves.length > 0) {
        angular.forEach($scope.type_of_leaves, function (value) {
          if (id == value.id) {
            $scope.data.LeaveApplication.reason = value.value;
          }
        });
      }

      // 2. SHOW/HIDE TEXTAREA (outside loop)
      if (id == 32) {
        $scope.showReasonDetails = true;
      } else {
        $scope.showReasonDetails = false;
        $scope.data.LeaveApplication.other_reason = "";
      }
    };

    $scope.changeVacationLocation = function () {
      if (
        $scope.data.LeaveApplication.vacation_location ===
        "Within the Philippines"
      ) {
        // Enable
        // vacation_location_specify stays active

        // Disable & clear the other field
        $scope.data.LeaveApplication.vacation_abroad = "";
      }

      if ($scope.data.LeaveApplication.vacation_location === "Abroad") {
        // Enable vacation_abroad

        // Disable & clear Philippines field
        $scope.data.LeaveApplication.vacation_location_specify = "";
      }
    };

    // $scope.getType = function(id){

    //   if($scope.type_of_leaves.length > 0){

    //     $.each($scope.type_of_leaves,function(i,value){

    //       if(id == value.id){

    //         $scope.data.LeaveApplication.reason = value.value;

    //       }

    //     });

    //   }

    // }

    $scope.computeDate = function () {
      if (
        $scope.data.LeaveApplication.no_of_days !== undefined &&
        $scope.data.LeaveApplication.no_of_days !== "" &&
        $scope.data.LeaveApplication.no_of_days !== null &&
        $scope.data.LeaveApplication.date_from !== undefined &&
        $scope.data.LeaveApplication.date_from !== "" &&
        $scope.data.LeaveApplication.date_from !== null
      ) {
        var loop = $scope.data.LeaveApplication.no_of_days;

        var days = [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ];

        for (var i = 1; i <= loop; i++) {
          $scope.data.LeaveApplication.date_to = Date.parse(
            Date.parse($scope.data.LeaveApplication.date_from).toString(
              "yyyy-MM-dd",
            ),
          )
            .add(parseInt(i) - 1)
            .days()
            .toString("MM/dd/yyyy");

          var date = new Date($scope.data.LeaveApplication.date_to);

          var dayName = days[date.getDay()];

          if (dayName == "Saturday") {
            loop++;
          }

          if (dayName == "Sunday") {
            loop++;
          }
        }
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get(
          {
            code: "validate-leave",
            date: $scope.data.LeaveApplication.date_filed,
            reason_id: $scope.data.LeaveApplication.reason_id,
            employee_id: $scope.data.LeaveApplication.employee_id,
            no_of_days: $scope.data.LeaveApplication.no_of_days,
          },
          function (respo) {
            if (respo.data.ok) {
              LeaveApplication.update(
                { id: $scope.id },
                $scope.data,
                function (e) {
                  if (e.ok) {
                    $.gritter.add({
                      title: "Successful!",

                      text: e.msg,
                    });

                    window.location = "#/leave-application";
                  } else {
                    $.gritter.add({
                      title: "Warning!",

                      text: e.msg,
                    });
                  }
                },
              );
            } else {
              $.gritter.add({
                title: "Warning!",

                text: respo.data.msg,
              });
            }
          },
        );
      }
    };
  },
);

app.controller(
  "AdminLeaveApplicationController",
  function ($scope, LeaveApplication) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.pending = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 0;

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datas = e.data;

          $scope.conditionsPrintPending = e.conditionsPrint;
          // paginator

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.certify = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 4;

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datasCertify = e.data;

          $scope.conditionsPrintCertify = e.conditionsPrint;
          // paginator

          $scope.paginatorCertify = e.paginator;

          $scope.pagesCertify = paginator($scope.paginatorCertify, 5);
        }
      });
    };

    $scope.confirmed = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 5;

      LeaveApplication.query(options, function (e) {
        if (e.ok) {
          $scope.datasConfirmed = e.data;

          $scope.conditionsPrintConfirmed = e.conditionsPrint;
          // paginator

          $scope.paginatorConfirmed = e.paginator;

          $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);
        }
      });
    };

    $scope.approved = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["status"] = 1;

      LeaveApplication.query(options, function (e) {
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

      options["status"] = 2;

      LeaveApplication.query(options, function (e) {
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

      options["status"] = 3;

      LeaveApplication.query(options, function (e) {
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

      $scope.confirmed(options);

      $scope.certify(options);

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
        "Are you sure you want to delete " + data.refference + "?",
        function (b) {
          if (b) {
            LeaveApplication.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load({
                  page: $scope.paginator.page,

                  search: $scope.searchTxt,
                });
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
            "print/leave_application?print=1" +
            $scope.conditionsPrintPending,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printCertify = function () {
      if ($scope.conditionsPrintCertify !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintCertify,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printApproved = function () {
      if ($scope.conditionsPrintApproved !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintApproved,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printDisapproved = function () {
      if ($scope.conditionsPrintDisapproved !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintDisapproved,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printCancelled = function () {
      if ($scope.conditionsPrintCancelled !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintCancelled,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };

    $scope.printConfirmed = function () {
      if ($scope.conditionsPrintConfirmed !== "") {
        printTable(
          base +
            "print/leave_application?print=1" +
            $scope.conditionsPrintConfirmed,
        );
      } else {
        printTable(base + "print/leave_application?print=1");
      }
    };
  },
);

app.controller(
  "AdminLeaveApplicationAddController",
  function ($scope, $http, LeaveApplication, Employee, Select) {
    $("#form").validationEngine("attach");

    // Handles the leave attachment <input type="file"> onchange
    $scope.fileChanged = function (input) {
      var f = input.files && input.files[0];
      if (f) {
        $scope.data = $scope.data || {};
        $scope.data.LeaveApplication = $scope.data.LeaveApplication || {};
        $scope.data.LeaveApplication.attachment =
          "uploads/leave_attachments/" + f.name;
        $scope.data.LeaveApplication.leave_attachment_file = f;
        $scope.$apply();
      }
    };

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
    });

    $scope.data = {
      LeaveApplication: {},
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    Select.get({ code: "leaveapplication" }, function (e) {
      $scope.data.LeaveApplication.reference = e.data;
    });

    Select.get({ code: "type-of-leaves" }, function (e) {
      $scope.type_of_leaves = e.data;
    });

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};
      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;
        $scope.selectedEmployee = {}; // Initialize selected employee
        $scope.paginator = e.data.paginator;
        $scope.pages = paginator($scope.paginator, 10);
        $("#searched-employee-modal").modal("show");
      });
    };

    // This function is called when user clicks radio button in modal
    $scope.selectEmployee = function (employee) {
      $scope.selectedEmployee = {
        id: employee.id,
        code: employee.code,
        name: employee.name,
      };

     
    };

    // This function is called when user clicks OK button in modal
    $scope.confirmEmployee = function () {
      if ($scope.selectedEmployee && $scope.selectedEmployee.id) {
        $scope.employeeData($scope.selectedEmployee.id);
      }
    };

    $scope.employeeData = function (id) {
      // Use the selectedEmployee if available
      if ($scope.selectedEmployee) {
        $scope.data.LeaveApplication.employee_id = $scope.selectedEmployee.id;
        $scope.data.LeaveApplication.employee_name =
          $scope.selectedEmployee.name;
        $scope.data.LeaveApplication.emp_num = $scope.selectedEmployee.code;

        // Parse the name for display in separate fields
        var properName = $scope.selectedEmployee.name || "";

        if (properName) {
          // Assuming format: "LAST_NAME, FIRST_NAME MIDDLE_NAME"
          var nameParts = properName.split(",");

          if (nameParts.length > 0) {
            $scope.data.LeaveApplication.last_name = nameParts[0].trim();

            if (nameParts.length > 1) {
              var firstMiddle = nameParts[1].trim();
              var firstMiddleParts = firstMiddle.split(" ");

              $scope.data.LeaveApplication.first_name =
                firstMiddleParts[0] || "";
              $scope.data.LeaveApplication.middle_name =
                firstMiddleParts.slice(1).join(" ") || "";
            } else {
              $scope.data.LeaveApplication.first_name = "";
              $scope.data.LeaveApplication.middle_name = "";
            }
          }
        }
      }

      Employee.get({ id: id }, function (response) {
        // Populate other fields
        $scope.data.LeaveApplication.contact =
          response.data.Employee.contact_no;
        $scope.data.LeaveApplication.position =
          response.data.PlantillaPosition.name;
        $scope.data.LeaveApplication.designation =
          response.data.Employee.designation;
        $scope.data.LeaveApplication.office =
          response.data.PlantillaOffice.name;
        
        // Fetch salary from salary_grade_id and step
        var salaryGradeId = response.data.PlantillaPosition.salary_grade_id;
        var step = response.data.PlantillaPosition.step;
        
        if (salaryGradeId) {
          // Fetch the salary schedule row
          Select.get({ 
            code: "salary-grade",
            id: salaryGradeId
          }, function (salaryResponse) {
            console.log("Salary Schedule Response:", salaryResponse);
            
            if (salaryResponse && salaryResponse.data) {
              var scheduleData = Array.isArray(salaryResponse.data) ? salaryResponse.data[0] : salaryResponse.data;
              
              if (scheduleData) {
                // Get salary based on step/level
                // Steps usually map to level1, level2, level3, etc.
                var levelKey = "level" + (step || 1);
                var salaryValue = scheduleData[levelKey] || 
                                 scheduleData.salary || 
                                 scheduleData.amount;
                
                if (salaryValue) {
                  $scope.data.LeaveApplication.salary = salaryValue;
                  console.log("Salary set to:", salaryValue, "from", levelKey);
                }
              }
            }
          });
        }
      });
    };
    $scope.getType = function (id, reason_id) {
      // 1. SET THE SELECTED REASON (loop)
      if ($scope.type_of_leaves.length > 0) {
        angular.forEach($scope.type_of_leaves, function (value) {
          if (id == value.id) {
            $scope.data.LeaveApplication.reason = value.value;
          }
        });
      }

      // 2. SHOW/HIDE TEXTAREA (outside loop)
      if (id == 33) {
        $scope.showReasonDetails = true;
      } else {
        $scope.showReasonDetails = false;
        $scope.data.LeaveApplication.other_reason = "";
      }
    };

    $scope.changeVacationLocation = function () {
      if (
        $scope.data.LeaveApplication.vacation_location ===
        "Within the Philippines"
      ) {
        // Enable
        // vacation_location_specify stays active

        // Disable & clear the other field
        $scope.data.LeaveApplication.vacation_abroad = "";
      }

      if ($scope.data.LeaveApplication.vacation_location === "Abroad") {
        // Enable vacation_abroad

        // Disable & clear Philippines field
        $scope.data.LeaveApplication.vacation_location_specify = "";
      }
    };

    // $scope.getType = function(id){
    //   if($scope.type_of_leaves.length > 0){
    //     $.each($scope.type_of_leaves,function(i,value){
    //       if(id == value.id){
    //         $scope.data.LeaveApplication.reason = value.value;
    //       }
    //     });
    //   }
    // }

    $scope.computeDate = function () {
      if (
        $scope.data.LeaveApplication.no_of_days !== undefined &&
        $scope.data.LeaveApplication.no_of_days !== "" &&
        $scope.data.LeaveApplication.no_of_days !== null &&
        $scope.data.LeaveApplication.date_from !== undefined &&
        $scope.data.LeaveApplication.date_from !== "" &&
        $scope.data.LeaveApplication.date_from !== null
      ) {
        var loop = $scope.data.LeaveApplication.no_of_days;
        var days = [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ];

        for (var i = 1; i <= loop; i++) {
          $scope.data.LeaveApplication.date_to = Date.parse(
            Date.parse($scope.data.LeaveApplication.date_from).toString(
              "yyyy-MM-dd",
            ),
          )
            .add(parseInt(i) - 1)
            .days()
            .toString("MM/dd/yyyy");

          var date = new Date($scope.data.LeaveApplication.date_to);
          var dayName = days[date.getDay()];

          if (dayName == "Saturday") {
            loop++;
          }

          if (dayName == "Sunday") {
            loop++;
          }
        }
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LeaveApplication.employee_id == undefined ||
        $scope.data.LeaveApplication.employee_id == null ||
        $scope.data.LeaveApplication.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",
          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        // Combine the names back into employee_name before saving
        if (
          $scope.data.LeaveApplication.last_name &&
          $scope.data.LeaveApplication.first_name
        ) {
          var combinedName =
            $scope.data.LeaveApplication.last_name +
            ", " +
            $scope.data.LeaveApplication.first_name;
          if ($scope.data.LeaveApplication.middle_name) {
            combinedName += " " + $scope.data.LeaveApplication.middle_name;
          }
          $scope.data.LeaveApplication.employee_name = combinedName;
        }

        // // DEBUG: Log salary to verify it's being sent
        // console.log("Saving Leave Application with data:", $scope.data.LeaveApplication);
        // console.log("Salary value being sent:", $scope.data.LeaveApplication.salary);

        Select.get(
          {
            code: "validate-leave",
            date: $scope.data.LeaveApplication.date_filed,
            reason_id: $scope.data.LeaveApplication.reason_id,
            employee_id: $scope.data.LeaveApplication.employee_id,
            no_of_days: $scope.data.LeaveApplication.no_of_days,
          },
          function (respo) {
            if (respo.data.ok) {
              Select.get({ code: "leaveapplication" }, function (e) {
                $scope.data.LeaveApplication.reference = e.data;

                var formData = new FormData();
                angular.forEach($scope.data.LeaveApplication, function (value, key) {
                  if (value === undefined || value === null) {
                    return;
                  }

                  if (key === "leave_attachment_file") {
                    return;
                  }

                  if (angular.isObject(value)) {
                    formData.append("LeaveApplication[" + key + "]", JSON.stringify(value));
                  } else {
                    formData.append("LeaveApplication[" + key + "]", value);
                  }
                });

                if (
                  $scope.data.LeaveApplication.leave_attachment_file &&
                  $scope.data.LeaveApplication.leave_attachment_file.size > 0
                ) {
                  formData.append(
                    "leave_attachment",
                    $scope.data.LeaveApplication.leave_attachment_file,
                  );
                }

                $http
                  .post(api + "leave_applications", formData, {
                    transformRequest: angular.identity,
                    headers: { "Content-Type": undefined },
                  })
                  .then(
                    function (response) {
                      var e = response.data;
                      if (e.ok) {
                        $.gritter.add({
                          title: "Successful!",
                          text: e.msg,
                        });
                        window.location = "#/admin-leave-application";
                      } else {
                        $.gritter.add({
                          title: "Warning!",
                          text: e.msg,
                        });
                      }
                    },
                    function () {
                      $.gritter.add({
                        title: "Error!",
                        text: "An error occurred while saving.",
                      });
                    },
                  );
              });
            } else {
              $.gritter.add({
                title: "Warning!",
                text: respo.data.msg,
              });
            }
          },
        );
      }
    };
  },
);

// app.controller('AdminLeaveApplicationViewController', function($scope, LeaveApplication, $routeParams,LeaveApplicationCertify, LeaveApplicationApprove, LeaveApplicationDisapprove, LeaveApplicationCancel , Select) {

//   $scope.id = $routeParams.id;

//   $scope.load = function() {

//     LeaveApplication.get({ id: $scope.id }, function(e) {

//       $scope.data = e.data;

//     });

//   }

//   $scope.load();
//  Select.get({code: 'type-of-leaves'}, function(e) {
//     $scope.type_of_leaves = e.data;
//   });

//   $scope.certify = function(data){

//     bootbox.confirm('Are you sure you want to certify application ' +  data.reference + '?', function(e){

//       if(e) {

//         LeaveApplicationCertify.get({id:data.id}, function(e){

//           if(e.ok){

//             $scope.load();

//             $.gritter.add({

//               title: 'Successful!',

//               text: e.msg

//             });

//             window.location = "#/admin-leave-application";

//           }else{

//             $.gritter.add({

//               title: 'Warning!',

//               text: e.msg

//             });

//           }

//         });

//       }

//     });

//   }

//   $scope.approve = function(data){

//     bootbox.confirm('Are you sure you want to approve application ' +  data.reference + '?', function(e){

//       if(e) {

//         LeaveApplicationApprove.get({id:data.id}, function(e){

//           if(e.ok){

//             $scope.load();

//             $.gritter.add({

//               title: 'Successful!',

//               text: e.msg

//             });

//             window.location = "#/admin-leave-application";

//           }else{

//             $.gritter.add({

//               title: 'Warning!',

//               text: e.msg

//             });

//           }

//         });

//       }

//     });

//   }

//   $scope.cancel = function(data){

//     bootbox.confirm('Are you sure you want to cancel application ' +  data.reference + '?', function(b){

//       if(b) {

//         bootbox.prompt('REASON ?', function(result){

//           if(result){

//             $scope.data = {

//               explanation : result

//             };

//             LeaveApplicationCancel.update({id:data.id},$scope.data, function(e){

//               if(e.ok){

//                 $.gritter.add({

//                   title : 'Successful!',

//                   text : 'Leave Application has been cancelled.'

//                 });

//                 $scope.load();

//                 window.location = "#/admin-leave-application";

//               }

//             });

//           }

//         });

//       }

//     });

//   }

//   $scope.disapprove = function(data){

//     bootbox.confirm('Are you sure you want to disapprove application ' +  data.reference + '?', function(b){

//       if(b) {

//         bootbox.prompt('REASON ?', function(result){

//           if(result){

//             $scope.data = {

//               explanation : result

//             };

//             LeaveApplicationDisapprove.update({id:data.id},$scope.data, function(e){

//               if(e.ok){

//                 $.gritter.add({

//                   title : 'Successful!',

//                   text : 'Leave Application has been disapproved.'

//                 });

//                 $scope.load();

//                 window.location = "#/admin-leave-application";

//               }

//             });

//           }

//         });

//       }

//     });

//   }

//   $scope.print = function(id){

//     printTable(base + 'print/leave_application_view/'+id);

//   }

//   // remove

//   $scope.remove = function(data) {

//     bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

//       if (c) {

//         LeaveApplication.remove({ id: data.id }, function(e) {

//           if (e.ok) {

//             $.gritter.add({

//               title: 'Successful!',

//               text:  e.msg,

//             });

//             window.location = "#/admin-leave-application";

//           }

//         });

//       }

//     });

//   }

// });

app.controller(
  "AdminLeaveApplicationViewController",
  function (
    $scope,
    LeaveApplication,
    $routeParams,
    LeaveApplicationCertify,
    LeaveApplicationApprove,
    LeaveApplicationDisapprove,
    LeaveApplicationCancel,
    Select,
  ) {
    $scope.id = $routeParams.id;
    $scope.showEndorseForm = false;
    $scope.showApproveForm = false;
    $scope.showDisapproveForm = false;
    $scope.showCancelForm = false;

    // Initialize form data with proper numeric types
    $scope.endorseFormData = {
      vacation_earned: 0,
      sick_earned: 0,
      vacation_less: 0,
      sick_less: 0,
      vacation_balance: 0,
      sick_balance: 0,
      certify_by_id: null,
    };

    $scope.load = function () {
      LeaveApplication.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        // Debug: Check the actual structure
        console.log("Loaded data structure:", e.data);

        // Pre-populate endorseFormData with existing values if available
        if ($scope.data && $scope.data.Leave) {
          $scope.endorseFormData.vacation_earned =
            $scope.data.Leave.vacation_earned || 0;
          $scope.endorseFormData.sick_earned =
            $scope.data.Leave.sick_earned || 0;
          $scope.endorseFormData.vacation_less =
            $scope.data.Leave.vacation_less || 0;
          $scope.endorseFormData.sick_less = $scope.data.Leave.sick_less || 0;
          $scope.endorseFormData.vacation_balance =
            $scope.data.Leave.vacation_balance || 0;
          $scope.endorseFormData.sick_balance =
            $scope.data.Leave.sick_balance || 0;

          $scope.calculateVacationBalance();
          $scope.calculateSickBalance();
        }
      });
    };

    $scope.load();

    Select.get({ code: "type-of-leaves" }, function (e) {
      $scope.type_of_leaves = e.data;
    });

    $scope.approveFormData = {
      days_with_pay: "",
      days_without_pay: "",
      others_specify: "",
      approved_by_id: null,
      recommendation: "approved",
    };

    $scope.disapproveFormData = {
      disapproved_reason: "",
      disapproved_by_id: null,
    };

    $scope.cancelFormData = {
      cancelled_reason: "",
      cancelled_by_id: null,
    };

    // Auto-calculate balances when values change
    $scope.calculateVacationBalance = function () {
      var earned = parseFloat($scope.endorseFormData.vacation_earned) || 0;
      var less = parseFloat($scope.endorseFormData.vacation_less) || 0;
      $scope.endorseFormData.vacation_balance = earned - less;
    };

    $scope.calculateSickBalance = function () {
      var earned = parseFloat($scope.endorseFormData.sick_earned) || 0;
      var less = parseFloat($scope.endorseFormData.sick_less) || 0;
      $scope.endorseFormData.sick_balance = earned - less;
    };

    function parseNumericValue(value) {
      if (value === null || value === undefined || value === '') {
        return undefined;
      }
      var parsed = parseFloat(value);
      return isNaN(parsed) ? undefined : parsed;
    }

    // Helper function to safely get Leave ID
    $scope.getLeaveId = function () {
      if ($scope.data && $scope.data.Leave && $scope.data.Leave.id) {
        return $scope.data.Leave.id;
      }
      return $scope.id; // Fallback to route param
    };

    // ENDORSE - Show form
    $scope.certify = function (data) {
      $scope.showEndorseForm = true;
      $scope.showApproveForm = false;
      $scope.showDisapproveForm = false;
      $scope.showCancelForm = false;
    };

    $scope.submitEndorse = function () {
      // Validate that numeric fields are present
      if (
        !$scope.endorseFormData.vacation_earned &&
        $scope.endorseFormData.vacation_earned !== 0
      ) {
        $.gritter.add({
          title: "Warning!",
          text: "Please enter vacation earned credits",
        });
        return;
      }

      if (
        !$scope.endorseFormData.sick_earned &&
        $scope.endorseFormData.sick_earned !== 0
      ) {
        $.gritter.add({
          title: "Warning!",
          text: "Please enter sick earned credits",
        });
        return;
      }

      // Ensure all values are proper numbers
      var dataToSend = {
        vacation_earned: parseNumericValue($scope.endorseFormData.vacation_earned) || 0,
        sick_earned: parseNumericValue($scope.endorseFormData.sick_earned) || 0,
        certify_by_id: $scope.endorseFormData.certify_by_id,
      };

      var vacationLess = parseNumericValue($scope.endorseFormData.vacation_less);
      var sickLess = parseNumericValue($scope.endorseFormData.sick_less);
      var vacationBalance = parseNumericValue($scope.endorseFormData.vacation_balance);
      var sickBalance = parseNumericValue($scope.endorseFormData.sick_balance);

      if (vacationLess !== undefined) {
        dataToSend.vacation_less = vacationLess;
      }
      if (sickLess !== undefined) {
        dataToSend.sick_less = sickLess;
      }
      if (vacationBalance !== undefined) {
        dataToSend.vacation_balance = vacationBalance;
      }
      if (sickBalance !== undefined) {
        dataToSend.sick_balance = sickBalance;
      }

      var leaveId = $scope.getLeaveId();

      LeaveApplicationCertify.update(
        { id: leaveId },
        dataToSend,
        function (e) {
          if (e.ok) {
            $scope.load();
            $.gritter.add({
              title: "Successful!",
              text: e.msg,
            });
            $scope.showEndorseForm = false;
            window.location = "#/admin-leave-application";
          } else {
            $.gritter.add({
              title: "Warning!",
              text: e.msg,
            });
          }
        },
        function (error) {
          // Error callback
          console.error("Error submitting endorse:", error);
          $.gritter.add({
            title: "Error!",
            text: "Failed to save leave credits. Please try again.",
          });
        },
      );
    };

    $scope.cancelEndorse = function () {
      $scope.showEndorseForm = false;
    };

    // APPROVE - Show form
    $scope.approve = function (data) {
      $scope.showApproveForm = true;
      $scope.showEndorseForm = false;
      $scope.showDisapproveForm = false;
      $scope.showCancelForm = false;
    };

    $scope.submitApprove = function () {
      var leaveId = $scope.getLeaveId();

      var dataToSend = {
        vacation_earned: parseNumericValue($scope.data.Leave.vacation_earned) || 0,
        sick_earned: parseNumericValue($scope.data.Leave.sick_earned) || 0,
        days_with_pay: $scope.approveFormData.days_with_pay,
        days_without_pay: $scope.approveFormData.days_without_pay,
        others_specify: $scope.approveFormData.others_specify,
        approved_by_id: $scope.approveFormData.approved_by_id,
        recommendation: $scope.approveFormData.recommendation,
      };

      var vacationLess = parseNumericValue($scope.data.Leave.vacation_less);
      var sickLess = parseNumericValue($scope.data.Leave.sick_less);
      var vacationBalance = parseNumericValue($scope.data.Leave.vacation_balance);
      var sickBalance = parseNumericValue($scope.data.Leave.sick_balance);

      if (vacationLess !== undefined) {
        dataToSend.vacation_less = vacationLess;
      }
      if (sickLess !== undefined) {
        dataToSend.sick_less = sickLess;
      }
      if (vacationBalance !== undefined) {
        dataToSend.vacation_balance = vacationBalance;
      }
      if (sickBalance !== undefined) {
        dataToSend.sick_balance = sickBalance;
      }

      LeaveApplicationApprove.update(
        { id: leaveId },
        dataToSend,
        function (e) {
          if (e.ok) {
            $scope.load();
            $.gritter.add({
              title: "Successful!",
              text: e.msg,
            });
            $scope.showApproveForm = false;
            window.location = "#/admin-leave-application";
          } else {
            $.gritter.add({
              title: "Warning!",
              text: e.msg,
            });
          }
        },
      );
    };

    $scope.cancelApprove = function () {
      $scope.showApproveForm = false;
    };

    // DISAPPROVE - Show form
    $scope.disapprove = function (data) {
      $scope.showDisapproveForm = true;
      $scope.showEndorseForm = false;
      $scope.showApproveForm = false;
      $scope.showCancelForm = false;
    };

    $scope.submitDisapprove = function () {
      if (!$scope.disapproveFormData.disapproved_reason) {
        $.gritter.add({
          title: "Warning!",
          text: "Please provide a reason for disapproval",
        });
        return;
      }

      var leaveId = $scope.getLeaveId();

      LeaveApplicationDisapprove.update(
        { id: leaveId },
        $scope.disapproveFormData,
        function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",
              text: "Leave Application has been disapproved.",
            });
            $scope.load();
            $scope.showDisapproveForm = false;
            window.location = "#/admin-leave-application";
          }
        },
      );
    };

    $scope.cancelDisapprove = function () {
      $scope.showDisapproveForm = false;
    };

    // CANCEL - Prompt for reason and send to API
    $scope.cancel = function (data) {
      var reference = data.reference || data.emp_num || data.id || '';
      bootbox.confirm(
        'Are you sure you want to cancel application ' + reference + '?',
        function (confirmed) {
          if (!confirmed) {
            return;
          }

          bootbox.prompt('Reason for cancellation:', function (result) {
            if (!result) {
              $.gritter.add({
                title: 'Warning!',
                text: 'Cancellation reason is required.',
              });
              return;
            }

            var leaveId = data && data.id ? data.id : $scope.getLeaveId();
            var payload = {
              explanation: result,
            };

            LeaveApplicationCancel.update(
              { id: leaveId },
              payload,
              function (e) {
                if (e.ok) {
                  $.gritter.add({
                    title: 'Successful!',
                    text: 'Leave Application has been cancelled.',
                  });
                  $scope.load();
                  window.location = '#/admin-leave-application';
                } else {
                  $.gritter.add({
                    title: 'Warning!',
                    text: e.msg || 'Cancellation failed.',
                  });
                }
              },
              function (error) {
                console.error('Cancel request failed', error);
                $.gritter.add({
                  title: 'Error!',
                  text: 'Unable to cancel leave application.',
                });
              },
            );
          });
        },
      );
    };

    $scope.submitCancel = function () {
      if (!$scope.cancelFormData.cancelled_reason) {
        $.gritter.add({
          title: 'Warning!',
          text: 'Please provide a reason for cancellation',
        });
        return;
      }

      var leaveId = $scope.getLeaveId();
      var payload = {
        explanation: $scope.cancelFormData.cancelled_reason,
      };

      LeaveApplicationCancel.update(
        { id: leaveId },
        payload,
        function (e) {
          if (e.ok) {
            $.gritter.add({
              title: 'Successful!',
              text: 'Leave Application has been cancelled.',
            });
            $scope.load();
            $scope.showCancelForm = false;
            window.location = '#/admin-leave-application';
          } else {
            $.gritter.add({
              title: 'Warning!',
              text: e.msg || 'Cancellation failed.',
            });
          }
        },
      );
    };

    $scope.cancelCancelForm = function () {
      $scope.showCancelForm = false;
    };

    $scope.print = function (id) {
      printTable(base + "print/leave_application_view/" + id);
    };

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.code + " ?",
        function (c) {
          if (c) {
            LeaveApplication.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });
                window.location = "#/admin-leave-application";
              }
            });
          }
        },
      );
    };
  },
);
app.controller(
  "AdminLeaveApplicationEditController",
  function ($scope, LeaveApplication, Employee, Select, $routeParams) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
    });

    $scope.data = {
      LeaveApplication: {},
    };

    Select.get({ code: "plantilla_office" }, function (e) {
      $scope.office = e.data;
    });

    // Select.get({ code: "departments" }, function (e) {
    //   $scope.departments = e.data;
    // });

    Select.get({ code: "type-of-leaves" }, function (e) {
      $scope.type_of_leaves = e.data;
    });

    $scope.load = function () {
      LeaveApplication.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        // Parse the employee_name into first, last, and middle name
        if ($scope.data.LeaveApplication.employee_name) {
          var properName = $scope.data.LeaveApplication.employee_name;

          // Assuming format: "LAST_NAME, FIRST_NAME MIDDLE_NAME"
          var nameParts = properName.split(",");

          if (nameParts.length > 0) {
            $scope.data.LeaveApplication.last_name = nameParts[0].trim();

            if (nameParts.length > 1) {
              var firstMiddle = nameParts[1].trim();
              var firstMiddleParts = firstMiddle.split(" ");

              $scope.data.LeaveApplication.first_name =
                firstMiddleParts[0] || "";
              $scope.data.LeaveApplication.middle_name =
                firstMiddleParts.slice(1).join(" ") || "";
            } else {
              $scope.data.LeaveApplication.first_name = "";
              $scope.data.LeaveApplication.middle_name = "";
            }
          }
        }
      });
    };

    $scope.load();

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};
      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;
        $scope.selectedEmployee = {}; // Initialize selected employee
        $scope.paginator = e.data.paginator;
        $scope.pages = paginator($scope.paginator, 10);
        $("#searched-employee-modal").modal("show");
      });
    };

    // This function is called when user clicks radio button in modal
    $scope.selected = function (employee) {
      $scope.selectedEmployee = {
        id: employee.id,
        code: employee.code,
        name: employee.name,
      };
    };

    $scope.employeeData = function (id) {
      // Use the selectedEmployee if available
      if ($scope.selectedEmployee) {
        $scope.data.LeaveApplication.employee_id = $scope.selectedEmployee.id;
        $scope.data.LeaveApplication.employee_name =
          $scope.selectedEmployee.name;
        $scope.data.LeaveApplication.emp_num = $scope.selectedEmployee.code;

        // Parse the name for display in separate fields
        var properName = $scope.selectedEmployee.name || "";

        if (properName) {
          // Assuming format: "LAST_NAME, FIRST_NAME MIDDLE_NAME"
          var nameParts = properName.split(",");

          if (nameParts.length > 0) {
            $scope.data.LeaveApplication.last_name = nameParts[0].trim();

            if (nameParts.length > 1) {
              var firstMiddle = nameParts[1].trim();
              var firstMiddleParts = firstMiddle.split(" ");

              $scope.data.LeaveApplication.first_name =
                firstMiddleParts[0] || "";
              $scope.data.LeaveApplication.middle_name =
                firstMiddleParts.slice(1).join(" ") || "";
            } else {
              $scope.data.LeaveApplication.first_name = "";
              $scope.data.LeaveApplication.middle_name = "";
            }
          }
        }
      }

      Employee.get({ id: id }, function (response) {
        // Populate other fields
        $scope.data.LeaveApplication.contact =
          response.data.Employee.contact_no;
        $scope.data.LeaveApplication.position =
          response.data.PlantillaPosition.name;
        $scope.data.LeaveApplication.designation =
          response.data.Employee.designation;
        $scope.data.LeaveApplication.office =
          response.data.Employee.PlantillaOffice.name;
        
        // Fetch salary from salary_grade_id and step
        var salaryGradeId = response.data.PlantillaPosition.salary_grade_id;
        var step = response.data.PlantillaPosition.step;
        
        if (salaryGradeId) {
          // Fetch the salary schedule row
          Select.get({ 
            code: "salary-grade",
            id: salaryGradeId
          }, function (salaryResponse) {
            console.log("Salary Schedule Response:", salaryResponse);
            
            if (salaryResponse && salaryResponse.data) {
              var scheduleData = Array.isArray(salaryResponse.data) ? salaryResponse.data[0] : salaryResponse.data;
              
              if (scheduleData) {
                // Get salary based on step/level
                // Steps usually map to level1, level2, level3, etc.
                var levelKey = "level" + (step || 1);
                var salaryValue = scheduleData[levelKey] || 
                                 scheduleData.salary || 
                                 scheduleData.amount;
                
                if (salaryValue) {
                  $scope.data.LeaveApplication.salary = salaryValue;
                  console.log("Salary set to:", salaryValue, "from", levelKey);
                }
              }
            }
          });
        }
      });
    };
    $scope.getType = function (id, reason_id) {
      // 1. SET THE SELECTED REASON (loop)
      if ($scope.type_of_leaves.length > 0) {
        angular.forEach($scope.type_of_leaves, function (value) {
          if (id == value.id) {
            $scope.data.LeaveApplication.reason = value.value;
          }
        });
      }

      // 2. SHOW/HIDE TEXTAREA (outside loop)
      if (id == 32) {
        $scope.showReasonDetails = true;
      } else {
        $scope.showReasonDetails = false;
        $scope.data.LeaveApplication.other_reason = "";
      }
    };

    $scope.changeVacationLocation = function () {
      if (
        $scope.data.LeaveApplication.vacation_location ===
        "Within the Philippines"
      ) {
        // Enable
        // vacation_location_specify stays active

        // Disable & clear the other field
        $scope.data.LeaveApplication.vacation_abroad = "";
      }

      if ($scope.data.LeaveApplication.vacation_location === "Abroad") {
        // Enable vacation_abroad

        // Disable & clear Philippines field
        $scope.data.LeaveApplication.vacation_location_specify = "";
      }
    };

    // $scope.getType = function(id){
    //   if($scope.type_of_leaves.length > 0){
    //     $.each($scope.type_of_leaves,function(i,value){
    //       if(id == value.id){
    //         $scope.data.LeaveApplication.reason = value.value;
    //       }
    //     });
    //   }
    // }

    $scope.computeDate = function () {
      if (
        $scope.data.LeaveApplication.no_of_days !== undefined &&
        $scope.data.LeaveApplication.no_of_days !== "" &&
        $scope.data.LeaveApplication.no_of_days !== null &&
        $scope.data.LeaveApplication.date_from !== undefined &&
        $scope.data.LeaveApplication.date_from !== "" &&
        $scope.data.LeaveApplication.date_from !== null
      ) {
        var loop = $scope.data.LeaveApplication.no_of_days;
        var days = [
          "Sunday",
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
        ];

        for (var i = 1; i <= loop; i++) {
          $scope.data.LeaveApplication.date_to = Date.parse(
            Date.parse($scope.data.LeaveApplication.date_from).toString(
              "yyyy-MM-dd",
            ),
          )
            .add(parseInt(i) - 1)
            .days()
            .toString("MM/dd/yyyy");

          var date = new Date($scope.data.LeaveApplication.date_to);
          var dayName = days[date.getDay()];

          if (dayName == "Saturday") {
            loop++;
          }

          if (dayName == "Sunday") {
            loop++;
          }
        }
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (
        $scope.data.LeaveApplication.employee_id == undefined ||
        $scope.data.LeaveApplication.employee_id == null ||
        $scope.data.LeaveApplication.employee_id == ""
      ) {
        $.gritter.add({
          title: "Warning!",
          text: "Please select employee to proceed.",
        });
      } else if (valid) {
        // Combine the names back into employee_name before saving
        if (
          $scope.data.LeaveApplication.last_name &&
          $scope.data.LeaveApplication.first_name
        ) {
          var combinedName =
            $scope.data.LeaveApplication.last_name +
            ", " +
            $scope.data.LeaveApplication.first_name;
          if ($scope.data.LeaveApplication.middle_name) {
            combinedName += " " + $scope.data.LeaveApplication.middle_name;
          }
          $scope.data.LeaveApplication.employee_name = combinedName;
        }

        Select.get(
          {
            code: "validate-leave",
            date: $scope.data.LeaveApplication.date_filed,
            reason_id: $scope.data.LeaveApplication.reason_id,
            employee_id: $scope.data.LeaveApplication.employee_id,
            no_of_days: $scope.data.LeaveApplication.no_of_days,
          },
          function (respo) {
            if (respo.data.ok) {
              LeaveApplication.update(
                { id: $scope.id },
                $scope.data,
                function (e) {
                  if (e.ok) {
                    $.gritter.add({
                      title: "Successful!",
                      text: e.msg,
                    });
                    window.location = "#/admin-leave-application";
                  } else {
                    $.gritter.add({
                      title: "Warning!",
                      text: e.msg,
                    });
                  }
                },
              );
            } else {
              $.gritter.add({
                title: "Warning!",
                text: respo.data.msg,
              });
            }
          },
        );
      }
    };
  },
);