<!DOCTYPE html>
<html>
<title> EHRIS - MILAGROS, MASBATE</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss"></style>
<link rel="shortcut icon" href="/assets/img/jelexie.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script>
    var base = '<?php echo $base ?>';
    var api = '<?php echo $api  ?>';
    var tmp = '<?php echo $tmp  ?>';
</script>
<style>
    [ng-cloak] {
        display: none !important;
    }

    .fileUpload {
        position: relative;
        overflow: hidden;
        margin: 10px 3px;
    }

    .fileUpload input.upload {
        position: absolute;
        top: 0;
        right: 0;
        margin: 0;
        padding: 0;
        font-size: 20px;
        cursor: pointer;
        opacity: 0;
        background-color: #fff;
        filter: alpha(opacity=0);
    }

    .filenameupload {
        width: 50%;
    }

    #upload_prev {
        font-size: 12px;
        width: 80%;
        padding: 0.5em 1em 1.5em 1em;
    }

    p.close {
        cursor: pointer;
    }

    #upload_prev span {
        display: flex;
        padding: 0 5px;
        font-size: 14px;
    }

    .required {
        color: red;
    }
</style>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>

<body ng-app="ecms" ng-controller="JobOpportunityApplyController">

    <div class="max-w-screen-2xl mx-auto mt-14 mb-20 mx-5">

        <button class="bg-gray-100 hover:bg-gray200 text-gray-700 rounded-md px-3 py-2"><a href="javascript:history.back()" class="flex items-center text-sm">
                <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#8c8c8c">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="#585858" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                </svg>
                Go Back</a></button>

        <div class="flex flex-col md:flex-row gap-10 mt-3">
            <div class="w-full md:w-1/3 bg-gray-100 rounded-md py-5 px-10">
                <div ng-show="loading == false" ng-cloak>
                    <p class="text-lg font-bold text-gray-800" ng-cloak>{{data.PlantillaPosition.name}}</p>

                    <div class="flex gap-5 mt-3">
                        <p class="w-1/3 text-base">Category:</p>
                        <p class="w-2/3 text-base" ng-cloak>{{data.Category.name}}</p>
                    </div>

                    <div class="flex gap-5 mt-3">

                        <p class="w-1/3 text-base">Department:</p>
                        <p class="w-2/3 text-base" ng-cloak>{{data.PublicationVacantPosition.department}}</p>
                    </div>

                    <div class="flex gap-5 mt-3">
                        <p class="w-1/3 text-base">Daily Rate:</p>
                        <!-- <p class="w-2/3 text-base" ng-if="data.PublicationVacantPosition.salary != 0.00">{{data.PublicationVacantPosition.salary}}</p> -->
                        <p class="w-2/3 text-base" ng-cloak>--</p>
                        <!-- <p class="w-2/3 text-base" ng-if="data.PublicationVacantPosition.salary == 0.00">Salary not disclosed</p> -->
                    </div>

                    <div class="mt-5">
                        <p class="text-base font-semibold mb-2">Description:</p>
                        <p class="text-base" ng-cloak>{{data.PublicationVacantPosition.description}}</p>
                    </div>

                    <div class="flex gap-5 mt-5">
                        <p class="w-1/3 text-base font-semibold">Apply Before:</p>
                        <p class="w-2/3 text-base" ng-cloak>{{data.PublicationVacantPosition.closingDate}}</p>
                    </div>
                </div>

                <div ng-show="loading == true">
                    <div
                        class="flex flex-col w-full h-full animate-pulse gap-4">
                        <div class="bg-neutral-400/50 w-full h-6 animate-pulse rounded-md"></div>
                        <div class="flex flex-col gap-2">
                            <div class="bg-neutral-400/50 w-full h-4 animate-pulse rounded-md"></div>
                            <div class="bg-neutral-400/50 w-4/5 h-4 animate-pulse rounded-md"></div>
                            <div class="bg-neutral-400/50 w-full h-4 animate-pulse rounded-md"></div>
                            <div class="bg-neutral-400/50 w-2/4 h-4 animate-pulse rounded-md"></div>

                            <div class="bg-neutral-400/50 w-26 mt-5 h-4 animate-pulse rounded-md"></div>
                        </div>
                    </div>

                </div>


            </div>
            <div class="w-full md:w-2/3 p-5">
                <p class="text-lg font-bold text-gray-800">Fill-out the form below to apply</p>
                <form id="form">
                    <div class="grid grid-cols-3 gap-4 mt-5">
                        <label for="" class="block text-sm font-medium text-gray-700">
                            1st Choice :
                        </label>

                        <input type="text" name="" id="" class="cursor-disabled border px-3 py-2 border-gray-300 rounded-md shadow-sm" ng-model="data.PlantillaPosition.name" disabled>

                        <!-- <select ng-model="data.WalkInApplicant.position_first_id" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm" ng-options="opt.id as opt.value for opt in post_title">
                            <option value=""></option>
                        </select> -->
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-5">
                        <label for="" class="block text-sm font-medium text-gray-700">
                            2nd Choice :
                        </label>
                        <select ng-model="data.WalkInApplicant.position_second_id" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm" ng-options="opt.id as opt.value for opt in post_title" data-validation-engine="validate[required]" required>
                            <option value=""></option>
                        </select>

                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="lastName">
                                Family Name <span class="text-red-600">*</span>
                            </label>
                            <div class="mt-1">
                                <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="lastName" type="text" name="lastName" id="lastName" ng-model="data.WalkInApplicant.last_name" data-validation-engine="validate[required]" style="border: 1px solid #d1d5db" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="firstName">
                                First Name <span class="text-red-600">*</span>
                            </label>
                            <div class="mt-1">
                                <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="firstName" type="text" name="firstName" id="firstName" ng-model="data.WalkInApplicant.first_name" style="border: 1px solid #d1d5db" data-validation-engine="validate[required]" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="middleName">
                                Middle Name
                            </label>
                            <div class="mt-1">
                                <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" autocomplete="middleName" type="text" name="middleName" id="middleName" ng-model="data.WalkInApplicant.middle_name" style="border: 1px solid #d1d5db" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Age <i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.age" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700" for="sex">
                                    Sex <span class="text-red-600">*</span>
                                </label>
                                <select name="sex" id="sex" ng-model="data.WalkInApplicant.sex" class="block w-full px-3 py-2.5 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm form-control" data-validation-engine="validate[required]" required>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700" for="civilStatus"> Civil Status <i class="required">*</i></label>
                                <select ng-model="data.WalkInApplicant.civil_status" name="civilStatus" id="civilStatus" ng-options="opt.id as opt.value for opt in civilStatus" class="block w-full px-3 py-2.5 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm form-control" data-validation-engine="validate[required]" required>
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        <div ng-show="data.WalkInApplicant.civil_status == '2'" ng-cloak>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700" for="children"> No. of Children <i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.children_count" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Height (in ft.)<i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.height" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Weight (in kgs.)<i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.weight" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div class="col-span-3">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Permanent Address (house no, street, municipality / town, city)<i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.permanent_address" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>
                        <div class="col-span-3">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Present Address (house no, street, municipality / town, city)<i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.present_address" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="dateOfBirth">
                                Date of Birth <span class="text-red-600">*</span>
                            </label>
                            <div class="mt-1">
                                <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.birthdate" autocomplete="dateOfBirth" type="date" name="dateOfBirth" id="dateOfBirth" style="border: 1px solid #d1d5db" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Birth Place <i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.birthdateplace" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>


                        <div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700"> Citizenship <i class="required">*</i></label>
                                <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.citizenship" autocomplete="off" data-validation-engine="validate[required]" required>
                            </div>
                        </div>

                        <div class="col-span-3 flex gap-5">
                            <div class="w-1/2">
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700"> Religion <i class="required">*</i></label>
                                    <select ng-model="data.WalkInApplicant.religion_id" ng-options="opt.id as opt.value for opt in religions" class="form-control block w-full px-3 py-2.5 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-validation-engine="validate[required]" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="w-1/2">
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700" for="contact">
                                        Mobile Number <span class="text-red-600">*</span>
                                    </label>
                                    <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.contact_number" autocomplete="contact" type="text" name="contact" id="contact" style="border: 1px solid #d1d5db" data-validation-engine="validate[required]" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-3">
                            <label class="block text-sm font-medium text-gray-700" for="email">
                                Email address <span class="text-red-600">*</span>
                            </label>
                            <div class="mt-1">
                                <input class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.email" autocomplete="email" type="text" name="email" id="email" style="border: 1px solid #d1d5db" data-validation-engine="validate[required]" required>
                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-5">
                        <div class="space-y-4">
                            <div class="border border-gray-300 rounded-lg shadow-md" style="border: 1px solid #d1d5db">
                                <div class="bg-gray-100 rounded-tl-md rounded-tr-md px-4 cursor-pointer" data-collapse-target="#educational_background">
                                    <p class="text-base font-semibold text-gray-800 py-2">II. EDUCATIONAL BACKGROUND</p>
                                </div>
                                <div id="educational_background" class="hidden p-4 transition-all duration-300 ease-in-out">
                                    <div class="overflow-auto">
                                        <table class="w-full border-collapse border border-gray-300 text-sm text-center">
                                            <thead class="bg-gray-200">
                                                <tr>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">LEVEL</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">NAME OF SCHOOL<br>(Write in full)</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">BASIC EDUCATION/DEGREE/COURSE<br>(Write in full)</th>
                                                    <th colspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">PERIOD OF ATTENDANCE</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">HIGHEST GRADE/UNITS EARNED<br>(if not graduated)</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">YEAR GRADUATED</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">SCHOLARSHIP/ACADEMIC HONORS RECEIVED</th>
                                                </tr>
                                                <tr>
                                                    <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">From</th>
                                                    <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">To</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- ELEMENTARY -->
                                                <tr class="bg-white">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">ELEMENTARY</td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[0]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[1]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[2]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[3]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[4]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[5]"></td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db"><input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.elems[6]"></td>
                                                </tr>

                                                <!-- SECONDARY -->
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">SECONDARY</td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db" ng-repeat="i in [0,1,2,3,4,5,6]"><input type="text" style="border: 1px solid #d1d5db" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" ng-model="data.WalkInApplicantPds.sec[i]"></td>
                                                </tr>

                                                <!-- VOCATIONAL -->
                                                <tr class="bg-white">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">VOCATIONAL/TRADE COURSE</td>
                                                    <td class="p-1" ng-repeat="i in [0,1,2,3,4,5,6]" style="border: 1px solid #d1d5db"><input type="text" style="border: 1px solid #d1d5db" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" ng-model="data.WalkInApplicantPds.voc[i]"></td>
                                                </tr>

                                                <!-- COLLEGE -->
                                                <tr class="bg-gray-50">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">COLLEGE</td>
                                                    <td class="p-1" ng-repeat="i in [0,1,2,3,4,5,6]" style="border: 1px solid #d1d5db"><input type="text" style="border: 1px solid #d1d5db" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" ng-model="data.WalkInApplicantPds.col[i]"></td>
                                                </tr>

                                                <!-- GRADUATE STUDIES -->
                                                <tr class="bg-white">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">GRADUATE STUDIES</td>
                                                    <td class="p-1" ng-repeat="i in [0,1,2,3,4,5,6]" style="border: 1px solid #d1d5db"><input type="text" style="border: 1px solid #d1d5db" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" ng-model="data.WalkInApplicantPds.grad[i]"></td>
                                                </tr>
                                            </tbody>

                                        </table>


                                        <div style="margin-top:20px" class="mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label> Government / License Exam Taken: </label>
                                                    <input type="text" autocomplete="off" class="form-control appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.exam_taken" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-5 mt-3">
                                                <div>
                                                    <div class="form-group">
                                                        <label> Rating: </label>
                                                        <input type="text" autocomplete="off" class="form-control appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.rating" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="form-group">
                                                        <label> Date Taken:</label>
                                                        <input type="date" autocomplete="off" class="form-control exam appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.date_taken" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-5">
                        <div class="space-y-4">
                            <div class="border border-gray-300 rounded-lg shadow-md" style="border: 1px solid #d1d5db">
                                <div class="bg-gray-100 rounded-tl-md rounded-tr-md px-4 cursor-pointer" data-collapse-target="#work_experience">
                                    <p class="text-base font-semibold text-gray-800 py-2">III. WORK EXPERIENCE</p>
                                </div>
                                <div id="work_experience" class="hidden p-4 transition-all duration-300 ease-in-out">
                                    <button type="button" class="btn btn-sm btn-primary bg-sky-700 px-4 py-1.5 text-white rounded-md cursor-pointer" ng-click="addWork()">Add Employer</button>
                                    <div class="overflow-auto mt-5">
                                        <table class="w-full border-collapse border border-gray-300 text-sm text-center">
                                            <thead class="bg-gray-200">
                                                <tr>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">#</th>
                                                    <th colspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Inclusive Dates</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Name of Company / Address</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Contact Person / Contact Nos.</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Position Held</th>

                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Salary <br> <span class="font-normal">(per hour/ day/ month)</span></th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">Reason for leaving</th>
                                                    <!-- <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">SALARY/ JOB/<br>PAY GRADE (if applicable)<br>& STEP (Format "00-0")/<br>INCREMENT</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">STATUS OF APPOINTMENT</th>
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">GOV'T SERVICE (Y/N)</th> -->
                                                    <th rowspan="2" class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;"></th>
                                                </tr>
                                                <tr>
                                                    <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">From</th>
                                                    <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">To</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="sub in data.WalkInApplicantEmployer" class="bg-white" style="border: 1px solid #d1d5db">

                                                    <td class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db">{{ $index + 1 }}</td>
                                                    <td class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db">{{ sub.start_date }}</td>
                                                    <td class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db">{{ sub.end_date }}</td>

                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ sub.name }}</td>

                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ sub.contact }}</td>

                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ sub.department }}</td>

                                                    <td class="border border-gray-300 px-2 py-1 text-right" style="border: 1px solid #d1d5db">{{ sub.salary | number : 2 }}</td>

                                                    <td class="border border-gray-300 px-2 py-1 text-right" style="border: 1px solid #d1d5db">{{ sub.reason}}</td>
                                                    <!-- <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ sub.grade }}</td>
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ sub.description }}</td>
                                                    <td class="border border-gray-300 px-2 py-1 text-center" style="border: 1px solid #d1d5db">{{ sub.service }}</td> -->
                                                    <td class="border border-gray-300 px-2 py-1 text-center" style="border: 1px solid #d1d5db">
                                                        <div class="flex justify-center space-x-1 gap-1">
                                                            <button class="bg-green-500 text-white px-2 cursor-pointer py-1 mr-1 rounded" ng-click="editWork($index, sub)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            <button class="bg-red-500 text-white px-2 py-1 cursor-pointer rounded" ng-click="removeWork($index)">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr ng-if="data.WalkInApplicantEmployer == '' || data.WalkInApplicantEmployer == null" class="bg-gray-50">
                                                    <td class="border border-gray-300 px-2 py-2 text-center" style="border: 1px solid #d1d5db;" colspan="10">No data available.</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-5 mt-5">

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700"> SSS #</label>
                            <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.sss" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700"> PHILHEALTH</label>
                            <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.philhealt" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700"> PAGIBIG</label>
                            <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.pagibig" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700"> TIN #</label>
                            <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.tin" autocomplete="off">
                        </div>

                        <div class="form-group col-span-4">
                            <label class="block text-sm font-medium text-gray-700"> Other Skills (e.g driving, welding, etc.)</label>
                            <input type="text" autocomplete="off" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicant.other_skill" autocomplete="off">
                        </div>

                        <div class="form-group col-span-4 flex gap-3">
                            <label class="block text-sm font-medium text-gray-700">Do you have a valid driver's license? <i class="required">*</i></label>

                            <label for="yes">
                                <input type="radio" name="license" id="yes" class="form-control"
                                    ng-model="data.WalkInApplicant.driver_license"
                                    ng-value="true"
                                    ng-click="license(true)" data-validation-engine="validate[required]" required>
                                Yes
                            </label>

                            <label for="no">
                                <input type="radio" name="license" id="no" class="form-control"
                                    ng-model="data.WalkInApplicant.driver_license"
                                    ng-value="false"
                                    ng-click="license(false)">
                                No
                            </label>
                        </div>

                    </div>

                    <div class="grid grid-cols-3 gap-5 mt-5" ng-show="data.WalkInApplicant.driver_license">
                        <div>
                            <label for="student">
                                <input type="radio" id="student" ng-model="data.WalkInApplicant.license_type"
                                    ng-value="'student'" ng-click="license_list('student')">
                                Student Permit
                            </label>
                        </div>

                        <div>
                            <label for="pro">
                                <input type="radio" id="pro" ng-model="data.WalkInApplicant.license_type"
                                    ng-value="'pro'" ng-click="license_list('pro')">
                                Professional
                            </label>
                        </div>

                        <div>
                            <label for="non">
                                <input type="radio" id="non" ng-model="data.WalkInApplicant.license_type"
                                    ng-value="'non'" ng-click="license_list('non')">
                                Non-Professional
                            </label>
                        </div>

                        <div class="col-span-3">
                            <label for="res" class="block text-sm font-medium text-gray-700">Resitriction Code/s</label>
                            <input class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" style="margin-left:5px" type="text" id="res"
                                ng-model="data.WalkInApplicant.restriction_code">
                        </div>
                    </div>

                    <div class="w-full mt-5">
                        <div class="space-y-4">
                            <div class="border border-gray-300 rounded-lg shadow-md" style="border: 1px solid #d1d5db">
                                <div class="bg-gray-100 rounded-tl-md rounded-tr-md px-4 cursor-pointer" data-collapse-target="#familyDetails">
                                    <p class="text-base font-semibold text-gray-800 py-2">IV. Family Details (Note: For deceased family member/s or relatives, please write "+" after the name) </p>
                                </div>
                                <div id="familyDetails" class="hidden p-4 transition-all duration-300 ease-in-out">
                                    <div class="overflow-auto mt-5">
                                        <table class="w-full border-collapse border border-gray-300 text-sm text-center">
                                            <thead class="bg-gray-200">
                                                <tr>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;"></th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">NAME</th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">SEX</th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">AGE</th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">CIVIL STATUS</th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;">OCCUPATION / COMPANY</th>
                                                    <th class="border border-gray-300 px-2 text-sm py-1" style="border: 1px solid #d1d5db;"></th>
                                                </tr>

                                            </thead>
                                            <tbody>
                                                <tr class="bg-white">

                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">Father's Name</td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.father_name">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700 form-control" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.father_sex">
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                        </select>
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.father_age">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" ng-model="data.WalkInApplicantPds.father_civil_status" ng-options="opt.id as opt.value for opt in civilStatus" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db">
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.father_occupation">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">Mother's Name</td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.mother_name">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700 form-control" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.mother_sex">
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                        </select>
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.mother_age">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" ng-model="data.WalkInApplicantPds.mother_civil_status" ng-options="opt.id as opt.value for opt in civilStatus" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db">
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantPds.mother_occupation">
                                                    </td>
                                                </tr>

                                                <tr ng-repeat="sibling in data.WalkInApplicant.siblings track by $index">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">Sibling / s</td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="sibling.name">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700 form-control" style="border: 1px solid #d1d5db" ng-model="sibling.sex">
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                        </select>
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="sibling.age">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" ng-model="sibling.civil_status" ng-options="opt.id as opt.value for opt in civilStatus" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db">
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="sibling.occupation">
                                                    </td>
                                                    <td ng-if="$index == 0">
                                                        <button type="button" href="javascript:void(0);" ng-click="addSibling()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </td>
                                                    <td ng-if="$index != 0">
                                                        <button type="button" href="javascript:void(0);" ng-click="removeSibling($index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">Spouse Name</td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantSpouse.name">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700 form-control" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantSpouse.sex">
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                        </select>
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantSpouse.age">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" ng-model="data.WalkInApplicantSpouse.civil_status" ng-options="opt.id as opt.value for opt in civilStatus" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db">
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="data.WalkInApplicantSpouse.occupation">
                                                    </td>
                                                </tr>

                                                <tr ng-repeat="child in data.WalkInApplicant.children track by $index">
                                                    <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">Child / s</td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="child.name">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700 form-control" style="border: 1px solid #d1d5db" ng-model="child.sex">
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                        </select>
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="child.age">
                                                    </td>

                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <select name="" id="" ng-model="child.civil_status" ng-options="opt.id as opt.value for opt in civilStatus" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db">
                                                            <option value=""></option>
                                                        </select>
                                                    </td>
                                                    <td class="p-1" style="border: 1px solid #d1d5db">
                                                        <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="child.occupation">
                                                    </td>
                                                    <td ng-if="$index == 0">
                                                        <button type="button" href="javascript:void(0);" ng-click="addChild()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </td>
                                                    <td ng-if="$index != 0">
                                                        <button type="button" href="javascript:void(0);" ng-click="removeChild($index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </td>
                                                </tr>

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-span-3 flex gap-3 mt-4">
                        <label class="block text-sm font-medium text-gray-700">Do you know anyone of the following in JVP breaking food corp or within? <i class="required">*</i></label>

                        <label for="yes_pers">
                            <input type="radio" name="know_anyone" id="yes_pers" class="form-control"
                                ng-model="data.WalkInApplicant.peer_yes"
                                ng-value="true"
                                ng-click="peersCheck('yes')" data-validation-engine="validate[required]" required>
                            Yes
                        </label>

                        <label for="no_pers">
                            <input type="radio" name="know_anyone" id="no_pers" class="form-control"
                                ng-model="data.WalkInApplicant.peer_no"
                                ng-value="false"
                                ng-click="peersCheck('no')">
                            No
                        </label>
                    </div>

                    <div class="mt-3" ng-show="data.WalkInApplicant.peer_yes == true && data.WalkInApplicant.peer_no == false" ng-cloak>
                        <label style="margin:5px 10px" for="friend">
                            <input type="checkbox" id="friend" class="form-control" name="friend" ng-model="friend">
                            FRIENDS
                        </label>

                        <label for="relatives" style="margin:5px 10px">
                            <input type="checkbox" id="relatives" class="form-control" name="relatives" ng-model="relatives">
                            RELATIVES
                        </label>

                        <label for="schoolmates" style="margin:5px 10px">
                            <input type="checkbox" id="schoolmates" class="form-control" name="schoolmates" ng-model="schoolmate">
                            SCHOOLMATES
                        </label>

                        <label for="associate" style="margin:5px 10px">
                            <input type="checkbox" id="associate" class="form-control" name="associate" ng-model="associate">
                            ACQUAINTANCES / ASSOCIATES
                        </label>

                        <label for="other_specify" style="margin:5px 10px">
                            <input type="checkbox" id="other_specify" class="form-control" name="other_specify" ng-model="other_specify">
                            OTHERS (pls. specify)
                        </label>

                        <div class=" mt-3">
                            <div style="margin:5px 10px" ng-show="friend == true">
                                <label for=""> Friend </label>
                                <input type="text" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.friend_name">
                            </div>
                            <div style="margin:5px 10px" ng-show="relatives == true">
                                <label for=""> Relative </label>

                                <input type="text" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.relatives_name">
                            </div>
                            <div style="margin:5px 10px" ng-show="schoolmate == true">
                                <label for=""> Schoolmate </label>

                                <input type="text" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.schoolmate_name">
                            </div>
                            <div style="margin:5px 10px" ng-show="associate == true">
                                <label for=""> Associate </label>

                                <input type="text" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.associate_name">
                            </div>
                            <div style="margin:5px 10px" ng-show="other_specify == true">
                                <label for=""> Others (please specify)
                                </label>
                                <input type="text" class="form-control block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" ng-model="data.WalkInApplicantPds.other_name">
                            </div>
                        </div>
                    </div>

                    <div class="w-full mt-5">
                        <div class="space-y-4">
                            <div class="border border-gray-300 rounded-lg shadow-md" style="border: 1px solid #d1d5db">
                                <div class="bg-gray-100 rounded-tl-md rounded-tr-md px-4 cursor-pointer" data-collapse-target="#character_reference">
                                    <p class="text-base font-semibold text-gray-800 py-2">VII: CHARACTER REFERENCE (Person we can inquire from about you who are not your relatives or former employers. (at least 3 person)) </p>
                                </div>
                                <div id="character_reference" class="hidden p-4 transition-all duration-300 ease-in-out">
                                    <table class="w-full border-collapse border border-gray-300 text-sm text-center">
                                        <thead class="bg-gray-200">
                                            <tr>
                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">#</th>
                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">NAME</th>
                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">ADDRESS / TELEPHONE NO.</th>
                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">OCCUPATION</th>
                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;">YEARS KNOWN</th>

                                                <th class="border border-gray-300 px-2 py-1" style="border: 1px solid #d1d5db;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="bg-white" ng-repeat="reference in data.WalkInApplicant.references track by $index">

                                                <td class="border border-gray-300 px-2 py-1 text-left" style="border: 1px solid #d1d5db">{{ $index + 1 }}</td>

                                                <td class="p-1" style="border: 1px solid #d1d5db">
                                                    <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="reference.name">
                                                </td>

                                                <td class="p-1" style="border: 1px solid #d1d5db">
                                                    <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="reference.address">

                                                </td>

                                                <td class="p-1" style="border: 1px solid #d1d5db">
                                                    <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="reference.occupation">
                                                </td>

                                                <td class="p-1" style="border: 1px solid #d1d5db">
                                                    <input type="text" class="w-full border-gray-300 rounded px-2 py-1 text-gray-700" style="border: 1px solid #d1d5db" ng-model="reference.years_known">

                                                </td>
                                                <td class="flex gap-1 items-center h-full mt-1">
                                                    <button type="button" href="javascript:void(0);" ng-click="addReference()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                    <button type="button" href="javascript:void(0);" ng-click="removeReference($index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="mt-6">
                            <label for="resume" class="block text-sm font-medium text-gray-700">Upload Resume</label>
                            <input
                                type="file"
                                id="resume"
                                name="resume"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:ring-indigo-500 focus:border-indigo-500"
                                style="border: 1px solid #d1d5db"
                                ng-model="files"
                                accept=".pdf,.doc,.docx,.txt">
                            <small class="text-gray-500 mt-1 block">Accepted formats: .pdf, .doc, .docx, .txt</small>
                        </div> -->

                        <div class="space-y-4 mt-5">
                            <div class="border border-gray-300 rounded-lg shadow-md" style="border: 1px solid #d1d5db">
                                <div class="bg-gray-100 rounded-tl-md rounded-tr-md px-4 cursor-pointer" data-collapse-target="#file">
                                    <p class="text-base font-semibold text-gray-800 py-2">UPLOAD RESUME<span class="text-red-700">*</span></p>
                                </div>
                                <div id="file" class="hidden p-4 transition-all duration-300 ease-in-out">
                                    <div class="panel-body">
                                        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                                            <ul class="list-group">
                                                <div class="col-md-3">
                                                    <span id="uploadBtn" class="btn btn-sm btn-primary bg-sky-700 px-4 py-1.5 text-white rounded-md cursor-pointer">
                                                        UPLOAD FILE
                                                        <input id="applicantImage" ng-file-model="files" multiple="multiple" name="picture" class="form-control" type="file" style="display: none;" data-validation-engine="validate[required]" required>
                                                    </span>
                                                </div>

                                            </ul>
                                            <div class="clearfix"></div>
                                            <div id="upload_prev" ng-show="successfulApplication"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 cursor-pointer"
                                ng-click="saveImages(files); save()"
                                type="submit"
                                ng-disabled="isSaving"
                                class="transition-colors duration-300"
                                ng-class="{'bg-indigo-300 cursor-not-allowed opacity-50': isSaving}">

                                <span ng-if="!isApplying">APPLY</span>
                                <span ng-if="isApplying" class="flex items-center" ng-cloak>
                                    <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l4-4-4-4v4a8 8 0 00-8 8z"></path>
                                    </svg>
                                    Applying
                                </span>

                            </button>
                        </div>

                        <div class="mt-6" ng-cloak>
                            <div ng-show="successMessageVisible" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md flex items-center justify-between">
                                <span>{{ successMessage }}</span>
                                <button class="ml-4 text-green-800 font-bold cursor-pointer" ng-click="closeSuccessMessage()"><i class="fa fa-times"></i></button>
                            </div>
                            <div ng-show="errorMessageVisible" class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-md flex items-center justify-between">
                                <span>{{ errorMessage }}</span>
                                <button class="ml-4 text-red-800 font-bold cursor-pointer" ng-click="closeErrorMessage()"><i class="fa fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>

    </div>

    <div id="add-work-modal" class="modal fade fixed inset-0 z-50 flex items-center justify-center hidden mx-auto bg-gray-800" style="background-color: rgba(31, 41, 55, 0.5);" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog bg-white rounded-lg shadow-lg p-4 max-w-2xl w-full mx-auto mt-12 my-auto" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);">
            <div class="modal-content">
                <div class="modal-header flex justify-between items-center p-4 border-b border-gray-200">
                    <h4 class="modal-title text-xl font-semibold uppercase">ADD EMPLOYER</h4>

                    <button type="button" class="close text-gray-500 cursor-pointer hover:text-gray-700" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <form id="work_form" ng-submit="saveWork(work)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="start_date" class="block text-sm font-medium text-gray-700">From <span class="text-red-500">*</span></label>
                                <input type="date" id="start_date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.start_date" style="border: 1px solid #d1d5db" required="">
                            </div>
                            <div class="form-group">
                                <label for="end_date" class="block text-sm font-medium text-gray-700">To <span class="text-red-500">*</span></label>
                                <input type="date" id="end_date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.end_date" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="department" class="block text-sm font-medium text-gray-700">Company <span class="text-red-500">*</span></label>
                                <input type="text" id="department" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.department" style="border: 1px solid #d1d5db" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="contact" class="block text-sm font-medium text-gray-700">
                                    Contact Person / Contact Nos.<span class="text-red-500">*</span></label>
                                <input type="text" id="contact" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.contact" style="border: 1px solid #d1d5db" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">Position Title <span class="text-red-500">*</span></label>
                                <input type="text" id="name" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.name" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="salary" class="block text-sm font-medium text-gray-700">Monthly Salary <span class="text-red-500">*</span></label>
                                <input type="text" id="salary" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.salary" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="reason" class="block text-sm font-medium text-gray-700">Reason for leaving <span class="text-red-500">*</span></label>
                                <input type="text" id="reason" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.reason" required>
                            </div>
                            <!-- <div class="form-group col-span-2">
                                <label for="grade" class="block text-sm font-medium text-gray-700">PAY GRADE <span class="text-red-500">*</span></label>
                                <input type="text" id="grade" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.grade" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700">STATUS OF APPOINTMENT <span class="text-red-500">*</span></label>
                                <input type="text" id="description" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.description" style="border: 1px solid #d1d5db" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="service" class="block text-sm font-medium text-gray-700">GOV'T SERVICE <span class="text-red-500">*</span></label>
                                <input type="text" id="service" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.service" required>
                            </div> -->
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-4 border-t border-gray-200">
                    <div class="btn-group flex justify-end space-x-2 gap-3">
                        <button type="button" class="btn btn-danger py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 cursor-pointer" ng-click="closeModal()" data-dismiss="modal">
                            CLOSE
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 cursor-pointer" ng-click="saveWork(work)">
                            SAVE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-work-modal" class="modal fade fixed inset-0 z-50 flex items-center justify-center hidden mx-auto bg-gray-800" style="background-color: rgba(31, 41, 55, 0.5);" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog bg-white rounded-lg shadow-lg p-4 max-w-lg w-full mx-auto mt-12 my-auto" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);">
            <div class="modal-content">
                <div class="modal-header flex justify-between items-center p-4 border-b">
                    <h4 class="modal-title text-xl font-semibold uppercase">UPDATE EMPLOYER</h4>

                    <button type="button" class="close text-gray-500 cursor-pointer hover:text-gray-700" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <form id="work_form" ng-submit="saveWork(work)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="start_date" class="block text-sm font-medium text-gray-700">FROM <span class="text-red-500">*</span></label>
                                <input type="date" id="start_date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.start_date" style="border: 1px solid #d1d5db" required="">
                            </div>
                            <div class="form-group">
                                <label for="end_date" class="block text-sm font-medium text-gray-700">TO <span class="text-red-500">*</span></label>
                                <input type="date" id="end_date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.end_date" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">POSITION TITLE <span class="text-red-500">*</span></label>
                                <input type="text" id="name" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.name" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="department" class="block text-sm font-medium text-gray-700">DEPARTMENT / AGENCY / OFFICE / COMPANY <span class="text-red-500">*</span></label>
                                <input type="text" id="department" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.department" style="border: 1px solid #d1d5db" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="salary" class="block text-sm font-medium text-gray-700">MONTHLY SALARY <span class="text-red-500">*</span></label>
                                <input type="text" id="salary" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.salary" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="grade" class="block text-sm font-medium text-gray-700">PAY GRADE <span class="text-red-500">*</span></label>
                                <input type="text" id="grade" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.grade" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700">STATUS OF APPOINTMENT <span class="text-red-500">*</span></label>
                                <input type="text" id="description" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" ng-model="work.description" style="border: 1px solid #d1d5db" required>
                            </div>
                            <div class="form-group col-span-2">
                                <label for="service" class="block text-sm font-medium text-gray-700">GOV'T SERVICE <span class="text-red-500">*</span></label>
                                <input type="text" id="service" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" ng-model="work.service" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-4 border-t">
                    <div class="btn-group flex justify-end space-x-2 gap-3">
                        <button type="button" class="btn btn-danger py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 cursor-pointer" ng-click="closeModal()" data-dismiss="modal">
                            <i class="fa fa-close"></i> CLOSE
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 cursor-pointer" ng-click="updateWork(work)">
                            <i class="fa fa-save"></i> UPDATE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="add-learning-modal" class="modal fade fixed inset-0 z-50 flex items-center justify-center hidden mx-auto bg-gray-800" style="background-color: rgba(31, 41, 55, 0.5);" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog bg-white rounded-lg shadow-lg p-4 max-w-lg w-full mx-auto mt-12 my-auto" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);">
            <div class="modal-content">
                <div class="modal-header flex justify-between items-center p-4 border-b">
                    <h4 class="modal-title text-xl font-semibold uppercase">ADD LEARNING AND DEVELPMENT</h4>

                    <button type="button" class="close text-gray-500 cursor-pointer hover:text-gray-700" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <form id="learning_form" ng-submit="saveLearning(learning)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">TITLE OF LEARNING <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" autocomplete="off" ng-model="learning.name">
                            </div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700">FROM <span class="text-red-500">*</span></label>
                                <input type="date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.start_date" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700">TO <span class="text-red-500">*</span></label>
                                <input type="date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.end_date" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">NUMBER OF HOURS <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.hours" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">TYPE OF LD <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.type" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">CONDUCTED/ SPONSORED BY <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.conducted" style="border: 1px solid #d1d5db">
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer p-4 border-t">
                    <div class="btn-group flex justify-end space-x-2 gap-3">
                        <button type="button" class="btn btn-danger py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 cursor-pointer" ng-click="closeModal()" data-dismiss="modal">
                            <i class="fa fa-close"></i> CLOSE
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 cursor-pointer" ng-click="saveLearning(learning)">
                            <i class="fa fa-save"></i> SAVE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-learning-modal" class="modal fade fixed inset-0 z-50 flex items-center justify-center hidden mx-auto bg-gray-800" style="background-color: rgba(31, 41, 55, 0.5);" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog bg-white rounded-lg shadow-lg p-4 max-w-lg w-full mx-auto mt-12 my-auto" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);">
            <div class="modal-content">
                <div class="modal-header flex justify-between items-center p-4 border-b">
                    <h4 class="modal-title text-xl font-semibold uppercase">UPDATE LEARNING AND DEVELPMENT</h4>

                    <button type="button" class="close text-gray-500 cursor-pointer hover:text-gray-700" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <form id="learning_form" ng-submit="saveLearning(learning)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">TITLE OF LEARNING <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" style="border: 1px solid #d1d5db" autocomplete="off" ng-model="learning.name">
                            </div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700">FROM <span class="text-red-500">*</span></label>
                                <input type="date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.start_date" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700">TO <span class="text-red-500">*</span></label>
                                <input type="date" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.end_date" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">NUMBER OF HOURS <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.hours" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">TYPE OF LD <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.type" style="border: 1px solid #d1d5db">
                            </div>
                            <div class="form-group col-span-2">
                                <label class="block text-sm font-medium text-gray-700">CONDUCTED/ SPONSORED BY <span class="text-red-500">*</span></label>
                                <input type="text" class="form-control mt-1 block w-full p-2 border border-gray-300 rounded-md" autocomplete="off" ng-model="learning.conducted" style="border: 1px solid #d1d5db">
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer p-4 border-t">
                    <div class="btn-group flex justify-end space-x-2 gap-3">
                        <button type="button" class="btn btn-danger py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 cursor-pointer" ng-click="closeModal()" data-dismiss="modal">
                            <i class="fa fa-close"></i> CLOSE
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 cursor-pointer" ng-click="updateLearning(learning)">
                            <i class="fa fa-save"></i> SAVE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <?php echo $this->element('angularjs') ?>
    <?php echo $this->element('scripts') ?>

    <script>
        app.controller('JobOpportunityApplyController', function($scope, JobOpportunityApply, WalkInApplicant, PublicationVacantPosition, JobApplicationApi, Select, $routeParams) {
            const pathParts = window.location.pathname.split('/');
            const id = pathParts[pathParts.length - 1];
            $scope.id = id;

            $('#form').validationEngine('attach');


            $scope.today = Date.parse('today').toString('MM/dd/yyyy');

            $('.datepicker').datepicker({

                format: 'mm/dd/yyyy',

                autoclose: true,

                todayHighlight: true

            });

            // $scope.data = {};


            $scope.data = {

                WalkInApplicant: {

                    date: $scope.today,

                    siblings: [{
                        name: null,
                        sex: '',
                        age: '',
                        civil_status: '',
                        occupation: ''
                    }],
                    spouses: [{
                        name: null,
                        sex: '',
                        age: '',
                        civil_status: '',
                        occupation: ''
                    }],
                    references: [{
                        name: null,
                        address: '',
                        occupation: '',
                        years_known: '',
                    }],
                    children: [{
                        name: null,
                        address: '',
                        occupation: '',
                        years_known: '',
                    }],
                },

                WalkInApplicantPds: {},

                WalkInApplicantEmployer: [],

                WalkInApplicantLearning: [],

                WalkInApplicantService: [],

                WalkInApplicantImage: [],

                WalkInApplicantSpouse: {}

            };

            // load data

            document.querySelectorAll("[data-collapse-target]").forEach(item => {
                item.addEventListener("click", () => {
                    const target = document.querySelector(item.getAttribute("data-collapse-target"));
                    target.classList.toggle("hidden");
                });
            });


            Select.get({
                code: 'vacant-position',
                online: true
            }, function(e) {
                $scope.post_title = e.data;
            });

            Select.get({
                code: 'civil-statuses'
            }, function(e) {
                $scope.civilStatus = e.data;
            });

            Select.get({
                code: 'religions'
            }, function(e) {

                $scope.religions = e.data;

            });

            JobApplicationApi.get({
                pos: 'vacant-position'

            }, function(e) {
                // console.log(e.data);

                // $scope.religions = e.data;

            });

            $scope.loading = false;

            $scope.load = function() {

                $scope.loading = true;
                PublicationVacantPosition.get({
                    id: $scope.id
                }, function(e) {
                    // $scope.data = e.data;
                    $scope.data.Category = e.data.Category;
                    $scope.data.PublicationVacantPosition = e.data.PublicationVacantPosition;
                    $scope.data.PlantillaPosition = e.data.PlantillaPosition;

                    $scope.loading = false;
                });
            };

            Select.get({
                code: "offices"
            }, function(e) {
                $scope.offices = e.data;
            });


            $scope.peersCheck = function(data) {

                if (data == 'yes') {
                    $scope.data.WalkInApplicant.peer_no = false; // Uncheck NO if YES is checked
                } else {
                    $scope.data.WalkInApplicant.peer_yes = false; // Uncheck YES if NO is checked
                }
            }

            $scope.addWork = function() {
                $('#work_form').validationEngine('attach');

                $scope.work = {};

                if (!$scope.data.WalkInApplicantEmployer || $scope.data.WalkInApplicantEmployer.length === 0) {
                    $scope.data.WalkInApplicantEmployer = [];
                }

                $('#add-work-modal').modal('show');

            }

            $scope.closeModal = function() {
                $('#add-work-modal').modal('hide');
            };

            $scope.saveWork = function(data) {

                valid = $("#work_form").validationEngine('validate');

                // console.log($scope.data.WalkInApplicantEmployer);


                if (valid) {

                    data.salary = number_format(data.salary, 2, '.', '');

                    $scope.data.WalkInApplicantEmployer.push(data);

                    $('#add-work-modal').modal('hide');

                }

            }

            $scope.addSibling = function() {
                $scope.data.WalkInApplicant.siblings.push({
                    name: '',
                    sex: '',
                    age: '',
                    civil: '',
                    occupation: ''
                });
            };

            $scope.removeSibling = function(index) {
                $scope.data.WalkInApplicant.siblings.splice(index, 1);
            };

            $scope.addChild = function() {
                $scope.data.WalkInApplicant.children.push({
                    name: '',
                    sex: '',
                    age: '',
                    civil: '',
                    occupation: ''
                });
            };

            $scope.removeChild = function(index) {
                $scope.data.WalkInApplicant.children.splice(index, 1);
            };


            $scope.editWork = function(index, data) {

                $('#edit_work_form').validationEngine('attach');

                data.index = index;

                $scope.work = data;

                $('#edit-work-modal').modal('show');

            }

            $scope.updateWork = function(data) {

                valid = $("#edit_work_form").validationEngine('validate');

                if (valid) {

                    data.salary = number_format(data.salary, 2, '.', '');

                    $scope.data.WalkInApplicantEmployer[data.index] = data;

                    $('#edit-work-modal').modal('hide');

                }

            }

            $scope.removeWork = function(index) {

                $scope.data.WalkInApplicantEmployer.splice(index, 1);

            }

            $scope.load();


            // $scope.license = function(selected) {

            //     $scope.data.WalkInApplicant = {};
            //     if (selected === 'yes') {
            //         $scope.data.WalkInApplicant.driver_license_no = false; 
            //         $scope.data.WalkInApplicant.driver_license_yes = true;
            //     } else {
            //         $scope.data.WalkInApplicant.driver_license_yes = false; 
            //         $scope.data.WalkInApplicant.driver_license_no = true;
            //     }
            // };

            $scope.license = function(hasLicense) {
                $scope.data.WalkInApplicant.driver_license = hasLicense;

                if (hasLicense == true) {
                    $scope.data.WalkInApplicant.driver_license_no = false;
                    $scope.data.WalkInApplicant.driver_license_yes = true;

                } else {
                    $scope.data.WalkInApplicant.driver_license_yes = false;
                    $scope.data.WalkInApplicant.driver_license_no = true;
                }
                // console.log("yes", $scope.data.WalkInApplicant.driver_license_yes);
                // console.log("no", $scope.data.WalkInApplicant.driver_license_no);

            };

            $scope.license_list = function(selected) {
                // console.log("selected", selected);
                if (selected === 'student') {
                    $scope.data.WalkInApplicant.student_permit_yes = true;
                    $scope.data.WalkInApplicant.pro_yes = false;
                    $scope.data.WalkInApplicant.non_yes = false;
                } else if (selected === 'pro') {
                    $scope.data.WalkInApplicant.non_yes = false;
                    $scope.data.WalkInApplicant.student_permit_yes = false;
                    $scope.data.WalkInApplicant.pro_yes = true;
                } else if (selected === 'non') {
                    $scope.data.WalkInApplicant.student_permit_yes = false;
                    $scope.data.WalkInApplicant.pro_yes = false;
                    $scope.data.WalkInApplicant.non_yes = true;
                }
            };

            $scope.addReference = function() {
                $scope.data.WalkInApplicant.references.push({
                    name: '',
                    address: '',
                    occupation: '',
                    years_known: ''
                });
            };

            $scope.removeReference = function(index) {
                if (index != 0) {
                    $scope.data.WalkInApplicant.references.splice(index, 1);
                }
            };
            // $scope.addSibling = function() {
            //     $scope.data.WalkInApplicant.siblings.push({
            //         name: '',
            //         sex: '',
            //         age: '',
            //         civil_status: '',
            //         occupation: ''
            //     });
            // };


            // add learning

            $scope.addLearning = function() {

                $('#learning_form').validationEngine('attach');

                $scope.learning = {};

                if (!$scope.data.WalkInApplicantLearning || $scope.data.WalkInApplicantLearning.length === 0) {
                    $scope.data.WalkInApplicantLearning = [];
                }

                $('#add-learning-modal').modal('show');

            }

            $scope.saveLearning = function(data) {

                valid = $("#learning_form").validationEngine('validate');

                if (valid) {

                    $scope.data.WalkInApplicantLearning.push(data);

                    $('#add-learning-modal').modal('hide');

                }

            }

            $scope.editLearning = function(index, data) {

                $('#edit_learning_form').validationEngine('attach');

                $scope.learning = {

                    index: index,

                    name: data.name,

                    start_date: data.start_date,

                    end_date: data.end_date,

                    hours: data.hours,

                    type: data.type,

                    conducted: data.conducted,

                };

                $('#edit-learning-modal').modal('show');

            }

            $scope.updateLearning = function(data) {

                valid = $("#edit_learning_form").validationEngine('validate');

                if (valid) {

                    $scope.data.WalkInApplicantLearning[data.index] = data;

                    $('#edit-learning-modal').modal('hide');

                }

            }

            $scope.removeLearning = function(index) {

                let text = "Are you sure you want to this record ?";

                if (confirm(text) == true) {

                    $scope.data.WalkInApplicantLearning.splice(index, 1);

                }

            }

            // files

            $scope.saveImages = function(files) {

                if (!$scope.data.WalkInApplicantImage) {

                    $scope.data.WalkInApplicantImage = [];
                }

                if (files !== undefined) {

                    if (files.length > 0) {

                        $scope.data.WalkInApplicantImage.push({

                            images: $scope.files,

                        });

                    }

                }

            }
            $scope.successMessage = "";
            $scope.errorMessage = "";
            $scope.successMessageVisible = false;
            $scope.errorMessageVisible = false;
            $scope.successfulApplication = true;

            $scope.isSaving = false;
            $scope.isApplying = false;

            $scope.save = function() {

                valid = $("#form").validationEngine('validate');

                $scope.isApplying = true;

                if (valid) {
                    $scope.isSaving = true;

                    Select.get({
                        code: 'wia-code'
                    }, function(e) {
                        $scope.data.WalkInApplicant.reference = e.data;
                        $scope.data.WalkInApplicant.position_first_id = $scope.id;
                        $scope.data.WalkInApplicant.position_name = $scope.data.PlantillaPosition.name;
                        $scope.data.WalkInApplicant.date = $scope.today;
                        // console.log($scope.data.WalkInApplicantImage);
                        // $scope.data.WalkInApplicant.position_first_id = 
                        if ($scope.data.WalkInApplicantImage.length <= 0 || $scope.data.WalkInApplicantImage === undefined || $scope.data.WalkInApplicantImage === null) {
                            $scope.isSaving = false;
                            $scope.isApplying = false;
                            // $scope.errorMessage = "Please upload your resume.";
                            // $scope.errorMessageVisible = true;
                            Swal.fire({
                                title: "Error!",
                                text: "Please upload your resume.",
                                icon: "error"
                            });
                        } else {
                            WalkInApplicant.save($scope.data, function(e) {
                                if (e.ok) {
                                    // $scope.successMessage = "Your application has been successfully saved. We will call or text you if you qualify.";
                                    // $scope.errorMessageVisible = false;
                                    // $scope.successMessageVisible = true;
                                    $scope.data.WalkInApplicant = {};
                                    $scope.data.WalkInApplicantPds = {};
                                    $scope.data.WalkInApplicantEmployer = [];
                                    $scope.data.WalkInApplicantLearning = [];
                                    $scope.data.WalkInApplicantImage = [];
                                    $scope.isApplying = false;
                                    $scope.isSaving = false;
                                    $scope.successfulApplication = false;

                                    Swal.fire({
                                        title: "Application Saved!",
                                        text: "Your application has been successfully saved. We will call or text you if you qualify.",
                                        icon: "success",
                                        confirmButtonColor: "#3085d6",
                                        cancelButtonColor: "#d33",
                                        confirmButtonText: "Ok",
                                        allowOutsideClick: false,
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = base + 'job-opportunity';
                                        }
                                    });

                                } else {
                                    $scope.isSaving = false;
                                    $scope.isApplying = false;
                                }

                                $scope.$apply();
                            });
                        }

                    });
                } else {
                    $scope.isApplying = false;
                }
            };

            $scope.closeSuccessMessage = function() {
                $scope.successMessageVisible = false;
            };
            $scope.closeErrorMessage = function() {
                $scope.errorMessageVisible = false;
            };

        });
    </script>

    <script>
        $(document).on('click', '#close', function() {
            $(this).parents('span').remove();

        })
        document.getElementById('applicantImage').onchange = uploadOnChange;

        function uploadOnChange() {

            var filename = this.value;

            var lastIndex = filename.lastIndexOf("\\");

            if (lastIndex >= 0) {

                filename = filename.substring(lastIndex + 1);

            }

            var files = $('#applicantImage')[0].files;

            for (var i = 0; i < files.length; i++) {

                $("#upload_prev").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id="close" class="btn btn-danger xbutton cursor-pointer fa fa-times flex justify-center items-center p-1 " style="background-color :red !important; color : white !important;"></p></span>');

            }
        }

        document.getElementById('uploadBtn').addEventListener('click', function() {
            document.getElementById('applicantImage').click();
        });

        document.getElementById('applicantImage').addEventListener('change', function() {
            document.getElementById('applicantImage').style.display = 'none';
        });
    </script>


</body>

</html>