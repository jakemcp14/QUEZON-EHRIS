<?php

class TemplateController extends AppController
{



  // public $layout = null;

  public $autoRender = false;

  public $uses = array(

    'Member',

    'PlantillaSalarySchedule'

  );


  public function beforeFilter()
  {

    parent::beforeFilter();
  }

  public function afterFilter()
  {

    $view = str_replace('__', '/', $this->request->params['action']);

    $view = str_replace('_', '-', $view);

    $this->render($view);
  }

  //OMM

  //filled and unfilled positions

  public function filled_unfilled_positions__index() {}


  //organizational chart

  public function organizational_chart__index() {}

  public function organizational_chart__add() {}

  public function organizational_chart__edit() {}

  public function organizational_chart__view() {}

  //functional chart

  public function functional_chart__index() {}

  public function functional_chart__add() {}

  public function functional_chart__edit() {}

  public function functional_chart__view() {}
  //functional chart

  public function s_and_l__index() {}

  public function s_and_l__add() {}

  public function s_and_l__edit() {}

  public function s_and_l__view() {}

  public function hazard_pay__index() {}

  public function hazard_pay__add() {}

  public function hazard_pay__edit() {}

  public function hazard_pay__view() {}


  public function longevity_pay__index() {}

  public function longevity_pay__add() {}

  public function longevity_pay__edit() {}

  public function longevity_pay__view() {}

    public function action_plan__index() {}

  public function action_plan__add() {}

  public function action_plan__edit() {}

  public function action_plan__view() {}


  //loyalty application

  public function opcr_ipcr__index() {}

  public function opcr_ipcr__add() {}

  public function opcr_ipcr__view() {}

  public function opcr_ipcr__edit() {}

  public function opcr_ipcr__admin_index() {}

  public function opcr_ipcr__admin_add() {}

  public function opcr_ipcr__admin_view() {}

  public function opcr_ipcr__admin_edit() {}


  //opcr 

  public function loyalty_request__index() {}

  public function loyalty_request__add() {}

  public function loyalty_request__view() {}

  public function loyalty_request__edit() {}

  public function loyalty_request__admin_index() {}

  public function loyalty_request__admin_add() {}

  public function loyalty_request__admin_view() {}

  public function loyalty_request__admin_edit() {}



  // lawop
  public function employment_lawop__index() {}

  public function employment_lawop__add() {}

  public function employment_lawop__view() {}

  public function employment_lawop__edit() {}

  public function employment_lawop__admin_index() {}

  public function employment_lawop__admin_add() {}

  public function employment_lawop__admin_view() {}

  public function employment_lawop__admin_edit() {}


  //position chart


  public function position_chart__index() {}

  public function position_chart__add() {}

  public function position_chart__edit() {}

  public function position_chart__view() {}

  //job descriptions

  public function job_descriptions__index() {}

  public function job_descriptions__add() {}

  public function job_descriptions__edit() {}

  public function job_descriptions__view() {}


  //type of incentives

  public function type_of_incentive__index() {}

  public function type_of_incentive__add() {}

  public function type_of_incentive__view() {}

  public function type_of_incentive__edit() {}

  //holiday management
  public function holiday_management__index() {}

  public function holiday_management__add() {}

  public function holiday_management__view() {}

  public function holiday_management__edit() {}

  //pay type

  public function pay_type__index() {}

  public function pay_type__add() {}

  public function pay_type__view() {}

  public function pay_type__edit() {}

  //Civil Service Eligibility

  public function cse__index() {}

  public function cse__add() {}

  public function cse__view() {}

  public function cse__edit() {}

  //agency award

  public function type_of_agency_award__index() {}

  public function type_of_agency_award__add() {}

  public function type_of_agency_award__view() {}

  public function type_of_agency_award__edit() {}

  //national award

  public function type_of_national_award__index() {}

  public function type_of_national_award__add() {}

  public function type_of_national_award__view() {}

  public function type_of_national_award__edit() {}

  //deduction

  public function deduction__index() {}

  public function deduction__add() {}

  public function deduction__view() {}

  public function deduction__edit() {}

  //allowances

  public function type_of_allowances__index() {}

  public function type_of_allowances__add() {}

  public function type_of_allowances__view() {}

  public function type_of_allowances__edit() {}

  //pass slip application

  public function pass_slip__index() {}

  public function pass_slip__add() {}

  public function pass_slip__view() {}

  public function pass_slip__edit() {}

  public function pass_slip__admin_index() {}

  public function pass_slip__admin_add() {}

  public function pass_slip__admin_view() {}

  public function pass_slip__admin_edit() {}

  //SELF DTR

  public function self_daily_time_records__index() {}

  public function self_daily_time_records__view() {}


  //trave order application

  public function official_travel_request__index() {}

  public function official_travel_request__add() {}

  public function official_travel_request__view() {}

  public function official_travel_request__edit() {}

  public function official_travel_request__admin_index() {}

  public function official_travel_request__admin_add() {}

  public function official_travel_request__admin_view() {}

  public function official_travel_request__admin_edit() {}

  //AUTHORITY TO RENDER OVERTIME

  public function authority_to_render_overtime__index() {}

  public function authority_to_render_overtime__add() {}

  public function authority_to_render_overtime__view() {}

  public function authority_to_render_overtime__edit() {}

  public function authority_to_render_overtime__admin_index() {}

  public function authority_to_render_overtime__admin_add() {}

  public function authority_to_render_overtime__admin_view() {}

  public function authority_to_render_overtime__admin_edit() {}

  //special payroll generation

  public function special_payroll_generation__index() {}

  public function special_payroll_generation__add() {}

  public function special_payroll_generation__view() {}

  public function special_payroll_generation__edit() {}

  //disbursement voucher

  public function disbursement_voucher__index() {}

  public function disbursement_voucher__add() {}

  public function disbursement_voucher__edit() {}

  public function disbursement_voucher__view() {}

  // salaries

  public function salary__index() {}

  public function salary__view() {}

  public function salary__edit() {}

  public function salary__add() {}

  //leave without pay

  public function leave_without_pay__index() {}

  public function leave_without_pay__add() {}

  public function leave_without_pay__view() {}

  public function leave_without_pay__edit() {}


  //strp increments

  public function generation_step_increment__index() {}

  public function generation_step_increment__add() {}

  public function generation_step_increment__add_multiple() {}

  public function generation_step_increment__view() {}

  public function generation_step_increment__edit() {}


  //generation of salary adjustment

  public function generation_salary_adjustment__index() {}

  public function generation_salary_adjustment__add() {}

  public function generation_salary_adjustment__add_multiple() {}

  public function generation_salary_adjustment__view() {}

  public function generation_salary_adjustment__edit() {}

  //promotion

  public function promotion__index() {}

  public function promotion__add() {}

  public function promotion__view() {}

  public function promotion__edit() {}


  //personal pds

  public function personal_pds_index__index() {}

  public function personal_pds_index__view() {}

  public function personal_pds_index__edit() {}

  public function personal_pds_index__admin_index() {}

  public function personal_pds_index__admin_view() {}


  //number of leave credit

  public function leave_credit__index() {}

  public function leave_credit__add() {}

  public function leave_credit__view() {}

  public function leave_credit__edit() {}

  public function leave_credit__employee() {}

  public function leave_credit__coc() {}

  //vehicle requests

  public function vehicle_requests__index() {}

  public function vehicle_requests__add() {}

  public function vehicle_requests__view() {}

  public function vehicle_requests__edit() {}

  public function vehicle_requests__admin_index() {}

  public function vehicle_requests__admin_add() {}

  public function vehicle_requests__admin_view() {}

  public function vehicle_requests__admin_edit() {}

  //locator slip

  public function locator_slip__index() {}

  public function locator_slip__add() {}

  public function locator_slip__view() {}

  public function locator_slip__edit() {}

  public function locator_slip__admin_index() {}

  public function locator_slip__admin_add() {}

  public function locator_slip__admin_view() {}

  public function locator_slip__admin_edit() {}

  //accomplishment report

  public function accomplishment_reports__index() {}

  public function accomplishment_reports__add() {}

  public function accomplishment_reports__view() {}

  public function accomplishment_reports__edit() {}

  public function accomplishment_reports__admin_index() {}

  public function accomplishment_reports__admin_add() {}

  public function accomplishment_reports__admin_view() {}

  public function accomplishment_reports__admin_edit() {}

  //

  public function compensatory_time_off__index() {}

  public function compensatory_time_off__add() {}

  public function compensatory_time_off__view() {}

  public function compensatory_time_off__edit() {}

  public function compensatory_time_off__admin_index() {}

  public function compensatory_time_off__admin_add() {}

  public function compensatory_time_off__admin_view() {}

  public function compensatory_time_off__admin_edit() {}


  //plantilla_personels

  public function plantilla_personel__index() {}

  public function plantilla_personel__add() {}

  public function plantilla_personel__view() {}

  public function plantilla_personel__edit() {}


  public function walk_in_applicant__index() {}

  public function walk_in_applicant__add() {}

  public function walk_in_applicant__view() {}

  public function walk_in_applicant__edit() {}

  //online job application

  public function online_job_applicants__index() {}

  public function online_job_applicants__add() {}

  public function online_job_applicants__view() {}

  public function online_job_applicants__edit() {}

  //short lists

  public function short_lists__index() {}

  public function short_lists__add() {}

  public function short_lists__view() {}

  public function short_lists__edit() {}

  //approval of applicants

  public function approval_applicants__index() {}

  public function approval_applicants__add() {}

  public function approval_applicants__view() {}

  public function approval_applicants__edit() {}

  //selection process

  public function selection_process__index() {}

  public function selection_process__add() {}

  public function selection_process__view() {}

  public function selection_process__edit() {}

  //publication vacant position

  public function publication_vacant_position__index() {}

  public function publication_vacant_position__add() {}

  public function publication_vacant_position__view() {}

  public function publication_vacant_position__edit() {}

  public function publication_vacant_position__index_register() {}

  public function publication_vacant_position__view_register() {}

  //register
  public function register__index() {}

  public function register__add() {}

  public function register__view() {}

  public function register__edit() {}

  //plantilla service

  public function plantilla_service__index() {}

  public function plantilla_service__add() {}

  public function plantilla_service__view() {}

  public function plantilla_service__edit() {}

  //plantilla unit

  public function plantilla_unit__index() {}

  public function plantilla_unit__add() {}

  public function plantilla_unit__view() {}

  public function plantilla_unit__edit() {}

  //partition

  public function partitions__index() {}

  //plantilla_office

  public function plantilla_office__index() {}

  public function plantilla_office__add() {}

  public function plantilla_office__view() {}

  public function plantilla_office__edit() {}


  //plantilla_division

  public function plantilla_division__index() {}

  public function plantilla_division__add() {}

  public function plantilla_division__view() {}

  public function plantilla_division__edit() {}


  //plantilla_section

  public function plantilla_section__index() {}

  public function plantilla_section__add() {}

  public function plantilla_section__view() {}

  public function plantilla_section__edit() {}


  //plantilla_position

  public function plantilla_position__index() {}

  public function plantilla_position__add() {}

  public function plantilla_position__view() {}

  public function plantilla_position__edit() {}

  //rater build up

  public function rater_build_up__index() {}

  public function rater_build_up__add() {}

  public function rater_build_up__view() {}

  public function rater_build_up__edit() {}

  //evaluations

  public function evaluations__index() {}

  public function evaluations__add() {}

  public function evaluations__view() {}

  public function evaluations__edit() {}

  //PTWAR PERFORMANCE EVALUATION

  public function ptwar_performance_evaluation__index() {}

  public function ptwar_performance_evaluation__add() {}

  public function ptwar_performance_evaluation__view() {}

  public function ptwar_performance_evaluation__edit() {}

  //FACTORS

  public function factors__index() {}

  public function factors__add() {}

  public function factors__edit() {}

  //EDIT ACCESS PERIOD

  public function edit_access_period__index() {}

  public function edit_access_period__add() {}

  public function edit_access_period__edit() {}

  //build odp

  public function build_opcr__index() {}

  public function build_opcr__add() {}

  public function build_opcr__view() {}

  public function build_opcr__edit() {}


    public function opcr__index() {}

  public function opcr__add() {}

  public function opcr__view() {}

  public function opcr__edit() {}

  //PTWAR KRAS AND KPIS

  public function ptwar_kras_kpis__index() {}

  public function ptwar_kras_kpis__add() {}

  public function ptwar_kras_kpis__view() {}

  public function ptwar_kras_kpis__edit() {}

  //generation idp

  public function generation_idp__index() {}

  public function generation_idp__add() {}

  public function generation_idp__view() {}

  public function generation_idp__edit() {}

  //generation odp

  public function generation_odp__index() {}

  public function generation_odp__add() {}

  public function generation_odp__view() {}

  public function generation_odp__edit() {}

  //pdpfp

  public function pdpfp__index() {}

  public function pdpfp__add() {}

  public function pdpfp__view() {}

  public function pdpfp__edit() {}

  //pdpfp

  public function pdip__index() {}

  public function pdip__add() {}

  public function pdip__view() {}

  public function pdip__edit() {}

  //ela

  public function ela__index() {}

  public function ela__add() {}

  public function ela__view() {}

  public function ela__edit() {}

  //ela

  public function bsc__index() {}

  public function bsc__add() {}

  public function bsc__view() {}

  public function bsc__edit() {}

  //aip

  public function aip__index() {}

  public function aip__add() {}

  public function aip__view() {}

  public function aip__edit() {}

  //pcc

  public function pcc__index() {}

  public function pcc__add() {}

  public function pcc__view() {}

  public function pcc__edit() {}

  //gantt chart

  public function gantt_chart__index() {}

  //pcc

  public function posting_dar__index() {}

  public function posting_dar__add() {}

  public function posting_dar__view() {}

  public function posting_dar__edit() {}

  //gantt chart

  public function performance_monitoring__index() {}

  //gantt chart

  public function calendar_activities__index() {}

  //pcc

  public function activities__index() {}

  public function activities__add() {}

  public function activities__view() {}

  public function activities__edit() {}

  //per

  public function per__index() {}

  public function per__add() {}

  public function per__view() {}

  public function per__edit() {}


  //plantilla_items

  public function plantilla_item__index() {}

  public function plantilla_item__add() {}

  public function plantilla_item__view() {}

  public function plantilla_item__edit() {}


  //plantilla_salary_schedule

  public function plantilla_salary_schedule__index() {}

  public function plantilla_salary_schedule__add() {}

  public function plantilla_salary_schedule__view() {}

  public function plantilla_salary_schedule__edit() {}

  //training recomendation

  public function training_recomendation__index() {}

  public function training_recomendation__view() {}

  public function training_recomendation__edit() {}

  public function training_recomendation__add() {}

  //training activities

  public function training_activity__index() {}

  public function training_activity__add() {}

  public function training_activity__view() {}

  public function training_activity__edit() {}

  //training title

  public function training_title__index() {}

  public function training_title__view() {}

  public function training_title__edit() {}

  public function training_title__add() {}

  //training evaluation

  public function training_evaluation__index() {}

  public function training_evaluation__add() {}

  public function training_evaluation__view() {}

  public function training_evaluation__edit() {}

  //training nomination

  public function training_nomination__index() {}

  public function training_nomination__view() {}

  public function training_nomination__edit() {}

  public function training_nomination__add() {}


  //Training title

  public function training_facility__index() {}

  public function training_facility__view() {}

  public function training_facility__edit() {}

  public function training_facility__add() {}

  //resource people

  public function resource_people__index() {}

  public function resource_people__view() {}

  public function resource_people__edit() {}

  public function resource_people__add() {}

  //training provider

  public function training_provider__index() {}

  public function training_provider__view() {}

  public function training_provider__edit() {}

  public function training_provider__add() {}

  //training provider

  public function training_calendar__index() {}

  //ATTENDANCE

  public function attendance__index() {}

  //SELF training calendar

  public function self_calendar__index() {}

  public function self_calendar__view() {}

  public function self_calendar__view_incentives() {}

  public function self_calendar__view_national_award() {}

  public function self_calendar__view_agency_level_award() {}

  //training attendance

  public function training_attendance__index() {}

  public function training_attendance__view() {}

  public function training_attendance__edit() {}

  public function training_attendance__add() {}

  //training summary

  public function training_summary__index() {}

  //LAP

  public function lap__index() {}

  public function lap__view() {}

  public function lap__edit() {}

  public function lap__add() {}

  //national award

  public function national_award__index() {}

  public function national_award__view() {}

  public function national_award__edit() {}

  public function national_award__add() {}

  //national award nomination

  public function national_award_nomination__index() {}

  public function national_award_nomination__add() {}

  public function national_award_nomination__view() {}

  public function national_award_nomination__edit() {}

  //national award beneficiary

  public function national_award_beneficiary__index() {}

  public function national_award_beneficiary__add() {}

  public function national_award_beneficiary__view() {}

  public function national_award_beneficiary__edit() {}

  //AGENCY LEVEL AWARD

  public function agency_level_award__index() {}

  public function agency_level_award__view() {}

  public function agency_level_award__edit() {}

  public function agency_level_award__add() {}

  //AGENCY LEVEL AWARD BENEFICIAARY

  public function agency_level_award_nomination__index() {}

  public function agency_level_award_nomination__view() {}

  public function agency_level_award_nomination__edit() {}

  public function agency_level_award_nomination__add() {}

  //AGENCY LEVEL AWARD BENEFICIAARY

  public function agency_level_award_beneficiary__index() {}

  public function agency_level_award_beneficiary__view() {}

  public function agency_level_award_beneficiary__edit() {}

  public function agency_level_award_beneficiary__add() {}

  //INCENTIVES

  public function incentives__index() {}

  public function incentives__view() {}

  public function incentives__edit() {}

  public function incentives__add() {}

  //INCENTIVE BENEFICIARY

  public function incentives_nomination__index() {}

  public function incentives_nomination__view() {}

  public function incentives_nomination__edit() {}

  public function incentives_nomination__add() {}

  //INCENTIVE BENEFICIARY

  public function incentive_beneficiary__index() {}

  public function incentive_beneficiary__view() {}

  public function incentive_beneficiary__edit() {}

  public function incentive_beneficiary__add() {}

  //new applicant

  public function new_aplicant__index() {}

  public function new_applicant__view() {}

  public function new_applicant__edit() {}

  public function new_applicant__add() {}


  //performance management

  public function performance_management__index() {}

  public function performance_management__view() {}

  public function performance_management__edit() {}

  public function performance_management__add() {}


  // DASHBOARD

  public function dashboard__index() {}

  //SETTINGS

  public function work_suspension_management__index() {}

  public function work_suspension_management__add() {}

  public function work_suspension_management__edit() {}

  //signatories

  public function signatory__index() {}

  public function signatory__add() {}

  public function signatory__edit() {}

  public function signatory__view() {}

  //accounts

  public function accounts__index() {}

  public function accounts__add() {}

  public function accounts__edit() {}

  public function accounts__view() {}

  // settings

  public function settings__index() {}

  public function settings__edit() {}

  public function settings__add() {}



  // type of leave

  public function type_of_leave__index() {}

  public function type_of_leave__view() {}

  public function type_of_leave__edit() {}

  public function type_of_leave__add() {}

  // departments

  public function departments__index() {}

  public function departments__view() {}

  public function departments__edit() {}

  public function departments__add() {}

  //permissions

  public function permissions__index() {}

  public function permissions__view() {}

  public function permissions__edit() {}

  public function permissions__add() {}

  //user logs

  public function user_logs__index() {}

  // users

  public function users__index() {}

  public function users__view() {}

  public function users__edit() {}

  public function users__edit_profile() {}

  public function users__add() {}

  public function backups__index() {}

  public function backups__view() {}


  // employee service records

  public function employee_service_records__index() {}

  public function employee_service_records__view() {}

  public function employee_service_records__edit() {}

  public function employee_service_records__add() {}

  // employee career history

  public function employee_career_history__index() {}

  public function employee_career_history__view() {}

  public function employee_career_history__edit() {}

  public function employee_career_history__add() {}

  // employee positions

  public function employee_positions__index() {}

  public function employee_positions__view() {}

  public function employee_positions__edit() {}

  public function employee_positions__add() {}

  // employee documents

  public function employee_documents__index() {}

  public function employee_documents__view() {}

  public function employee_documents__edit() {}

  public function employee_documents__add() {}

  // employees

  public function employees__index() {}

  public function employees__view() {}

  public function employees__edit() {}

  public function employees__add() {}

  // dibars

  public function dibar__index() {}

  public function dibar__view() {}

  public function dibar__edit() {}

  public function dibar__add() {}

  // seminars

  public function seminars__index() {}

  public function seminars__view() {}

  public function seminars__edit() {}

  public function seminars__add() {}

  // trainings

  public function trainings__index() {}

  public function trainings__view() {}

  public function trainings__edit() {}

  public function trainings__add() {}

  // leaves

  public function leaves__index() {}

  public function leaves__view() {}

  public function leaves__edit() {}

  public function leaves__add() {}

  // advances

  public function advances__index() {}

  public function advances__view() {}

  public function advances__edit() {}

  public function advances__add() {}

  // cash advances

  public function cash_advances__index() {}

  public function cash_advances__view() {}

  public function cash_advances__edit() {}

  public function cash_advances__add() {}

  // meals

  public function meals__index() {}

  public function meals__view() {}

  public function meals__edit() {}

  public function meals__add() {}

  // vales

  public function vales__index() {}

  public function vales__view() {}

  public function vales__edit() {}

  public function vales__add() {}

  // stores

  public function stores__index() {}

  public function stores__view() {}

  public function stores__edit() {}

  public function stores__add() {}

  // overtime requests

  public function overtime_requests__index() {}

  public function overtime_requests__view() {}

  public function overtime_requests__edit() {}

  public function overtime_requests__add() {}

  //employee assignment

  public function employee_assignment__index() {}

  public function employee_assignment__add() {}

  public function employee_assignment__edit() {}

  //loan types

  public function type_of_loan__index() {}

  public function type_of_loan__add() {}

  public function type_of_loan__view() {}

  public function type_of_loan__edit() {}

  // loans

  public function loans__index() {}

  public function loans__view() {}

  public function loans__edit() {}

  public function loans__add() {}

  public function loan_request__index() {}

  public function loan_request__view() {}

  public function loan_request__edit() {}
  public function loan_request__admin_loan_request() {}
  public function loan_request__admin_view_loan_request() {}




  public function loan_request__add() {}

  public function loans__self_index() {}

  public function loans__self_view() {}


  //employment statuses management

  public function employment_status_management__index() {}
  public function employment_status_management__edit() {}
  public function employment_status_management__view() {}
  public function employment_status_management__add() {}

  //employment certificate request






  public function employment_certificate__index() {}

  public function employment_certificate__add() {}

  public function employment_certificate__view() {}

  public function employment_certificate__edit() {}

  public function employment_certificate__admin_index() {}

  public function employment_certificate__admin_add() {}

  public function employment_certificate__admin_view() {}

  public function employment_certificate__admin_edit() {}



  // clearance
  public function employment_clearance__index() {}

  public function employment_clearance__add() {}

  public function employment_clearance__view() {}

  public function employment_clearance__edit() {}

  public function employment_clearance__admin_index() {}

  public function employment_clearance__admin_add() {}

  public function employment_clearance__admin_view() {}

  public function employment_clearance__admin_edit() {}

  // outside serives

  public function outside_services__index() {}

  public function outside_services__view() {}

  public function outside_services__edit() {}

  public function outside_services__add() {}

  // daily time records

  public function daily_time_records__index() {}

  public function daily_time_records__view() {}

  public function daily_time_records__edit() {}

  public function daily_time_records__add() {}

  // employee perfomances

  public function employee_performances__index() {}

  public function employee_performances__view() {}

  public function employee_performances__edit() {}

  public function employee_performances__add() {}

  // philhealth

  public function philhealth__index() {}

  public function philhealth__view() {}

  public function philhealth__edit() {}

  public function philhealth__add() {}

  // pagibig

  public function pag_ibig__index() {}

  public function pag_ibig__view() {}

  public function pag_ibig__edit() {}

  public function pag_ibig__add() {}

  // tax

  public function tax__index() {}

  public function tax__view() {}

  public function tax__edit() {}

  public function tax__add() {}

  // gsis

  public function government_service__index() {}

  public function government_service__view() {}

  public function government_service__edit() {}

  public function government_service__add() {}

  // social security system

  public function social_security_system__index() {}

  public function social_security_system__view() {}

  public function social_security_system__edit() {}

  public function social_security_system__add() {}

  // reports

  public function reports__headcount() {}

  public function reports__reports_2() {}

  public function reports__reports_3() {}

  public function reports__reports_4() {}

  public function reports__reports_5() {}

  public function reports__employee_masterlists() {}

  public function reports__employee_demographics() {}

  public function reports__personnel_lists() {}

  public function reports__casual_appointments() {}

  public function reports__regular_appointments() {}

  public function reports__jo_appointments() {}

  public function reports__cos_appointments() {}

  public function reports__nosa() {}

  public function reports__plantilla_template() {}

  public function reports__pay_register() {}

  public function reports__step_increment_monitoring() {}

  public function reports__job_order_monitoring() {}

  public function reports__attendance_report() {}

  public function reports__monthly_attendance_report() {}

  public function reports__monthly_leave_credits_accrual() {}

  public function reports__salaries_tax() {}

  //payrolls\

  public function payrolls__index() {}

  public function payrolls__record() {}

  public function payrolls__add() {}

  public function payrolls__edit() {}

  public function payrolls__view() {}

  //bank account information

  public function bank_accounts__index() {}

  public function bank_accounts__add() {}

  public function bank_accounts__edit() {}

  public function bank_accounts__view() {}

  //membership policies

  public function membership_policy__index() {}

  public function membership_policy__add() {}

  public function membership_policy__edit() {}

  public function membership_policy__view() {}

  //allowances

  public function allowances__index() {}

  public function allowances__add() {}

  public function allowances__add_multiple() {}

  public function allowances__edit() {}

  public function allowances__view() {}

  //payroll generation

  public function payroll_generation__index() {}

  public function payroll_generation__add() {}

  public function payroll_generation__edit() {}

  public function payroll_generation__view() {}

  //other income registry

  public function other_income_registry__index() {}

  public function other_income_registry__add() {}

  public function other_income_registry__edit() {}

  public function other_income_registry__view() {}

  //or posting

  public function or_posting__index() {}

  public function or_posting__add() {}

  public function or_posting__edit() {}

  public function or_posting__view() {}

  //appointments

  public function appointments__index() {}

  public function appointments__view() {}

  public function appointments__edit() {}

  public function appointments__add() {}

  //rewards

  public function rewards__index() {}

  public function rewards__view() {}

  public function rewards__edit() {}

  public function rewards__add() {}


  //competency assesments

  public function competencies_maintenance__index() {}

  public function competencies_maintenance__add() {}

  public function competencies_maintenance__view() {}

  public function competencies_maintenance__edit() {}

  //position profiling

  public function position_profiling__index() {}

  public function position_profiling__add() {}

  public function position_profiling__view() {}

  public function position_profiling__edit() {}


  //category

  public function category__index() {}

  public function category__add() {}

  public function category__view() {}

  public function category__edit() {}


  //learning

  public function learning_development__index() {}

  public function learning_development__add() {}

  public function learning_development__view() {}

  public function learning_development__edit() {}


  //plantillas

  public function plantillas__index() {}

  public function plantillas__add() {}

  public function plantillas__view() {}

  public function plantillas__edit() {}


  //password_request

  public function password_request__index() {}

  public function password_request__add() {}

  public function password_request__view() {}

  public function password_request__edit() {}


  //leave_applications

  public function leave_application__index() {}

  public function leave_application__add() {}

  public function leave_application__view() {}

  public function leave_application__edit() {}

  public function leave_application__admin_index() {}

  public function leave_application__admin_add() {}

  public function leave_application__admin_view() {}

  public function leave_application__admin_edit() {}


  //leave_permit_applications

  public function leave_permit_application__index() {}

  public function leave_permit_application__add() {}

  public function leave_permit_application__view() {}

  public function leave_permit_application__edit() {}


  //service_records

  public function service_record__index() {}

  public function service_record__add() {}

  public function service_record__view() {}

  public function service_record__edit() {}


  //leave_indexes

  public function leave_index__index() {}

  public function leave_index__add() {}

  public function leave_index__view() {}

  public function leave_index__edit() {}


  //personal_informations

  public function personal_information__index() {}

  public function personal_information__add() {}

  public function personal_information__view() {}

  public function personal_information__edit() {}


  //id_requests

  public function id_request__index() {}

  public function id_request__add() {}

  public function id_request__view() {}

  public function id_request__edit() {}


  //payroll_certifications

  public function payroll_certification__index() {}

  public function payroll_certification__add() {}

  public function payroll_certification__view() {}

  public function payroll_certification__edit() {}

  //payroll_certifications

  public function payroll_deductions__index() {}

  //casuals

  public function casuals__index() {}

  public function casuals__add() {}

  public function casuals__view() {}

  public function casuals__edit() {}

  //job orders

  public function job_orders__index() {}

  public function job_orders__add() {}

  public function job_orders__view() {}

  public function job_orders__edit() {}

  //plantilla personnels

  public function plantilla_personnels__index() {}

  public function plantilla_personnels__add() {}

  public function plantilla_personnels__view() {}

  public function plantilla_personnels__edit() {}

  //contractual

  public function contractual__index() {}

  public function contractual__add() {}

  public function contractual__view() {}

  public function contractual__edit() {}

  //probationary

  public function probationary__index() {}

  public function probationary__add() {}

  public function probationary__view() {}

  public function probationary__edit() {}

  //outsource

  public function outsource__index() {}

  public function outsource__add() {}

  public function outsource__view() {}

  public function outsource__edit() {}

  //coterminous

  public function coterminous__index() {}

  public function coterminous__add() {}

  public function coterminous__edit() {}

  public function coterminous__view() {}

  //permanent

  public function permanent__index() {}

  public function permanent__add() {}

  public function permanent__edit() {}

  public function permanent__view() {}

  //contract services

  public function contract_service__index() {}

  public function contract_service__add() {}

  public function contract_service__view() {}

  public function contract_service__edit() {}

  //expired contracts

  public function expired_contracts__index() {}

  //personal deductions

  public function personal_deductions__index() {}

  public function personal_deductions__add() {}

  public function personal_deductions__add_multiple() {}

  public function personal_deductions__view() {}

  public function personal_deductions__edit() {}

  //remittance repayment

  public function remittance_repayments__index() {}

  public function remittance_repayments__add() {}

  public function remittance_repayments__view() {}

  public function remittance_repayments__edit() {}

  //leave station

  public function leave_stations__index() {}

  public function leave_stations__add() {}

  public function leave_stations__view() {}

  public function leave_stations__edit() {}

  public function leave_stations__admin_index() {}

  public function leave_stations__admin_add() {}

  public function leave_stations__admin_view() {}

  public function leave_stations__admin_edit() {}

  //id print requests

  public function id_print_requests__index() {}

  public function id_print_requests__add() {}

  public function id_print_requests__view() {}

  public function id_print_requests__edit() {}

  //self id print requests

  public function self_id_print_requests__index() {}

  public function self_id_print_requests__add() {}

  public function self_id_print_requests__view() {}

  public function self_id_print_requests__edit() {}

  //pasco applications

  public function pasco_applications__index() {}

  public function pasco_applications__add() {}

  public function pasco_applications__view() {}

  public function pasco_applications__edit() {}

  //service records

  public function service_records__index() {}

  //SALN

  public function saln__index() {}

  public function saln__edit() {}

  //PROPERTY

  public function purchase_requests__index() {}

  public function purchase_requests__add() {}

  public function purchase_requests__view() {}

  public function purchase_requests__edit() {}

  public function canvass__index() {}

  public function canvass__add() {}

  public function canvass__view() {}

  public function canvass__edit() {}

  public function purchase_order__index() {}

  public function purchase_order__add() {}

  public function purchase_order__view() {}

  public function purchase_order__edit() {}

  public function property_acknowledgement_receipt__index() {}

  public function property_acknowledgement_receipt__view() {}

  public function property_acknowledgement_receipt__edit() {}

  public function property_acknowledgement_receipt__add() {}

  public function inventory_custodian_slip__index() {}

  public function inventory_custodian_slip__view() {}

  public function inventory_custodian_slip__edit() {}

  public function inventory_custodian_slip__add() {}

  public function acceptance_and_inspection_report__index() {}

  public function acceptance_and_inspection_report__view() {}

  public function acceptance_and_inspection_report__edit() {}

  public function acceptance_and_inspection_report__add() {}

  public function requisition_and_issuance_slip__index() {}

  public function requisition_and_issuance_slip__add() {}

  public function requisition_and_issuance_slip__view() {}

  public function requisition_and_issuance_slip__edit() {}

  public function fund_clusters__index() {}

  public function fund_clusters__add() {}

  public function fund_clusters__edit() {}

  public function fund_clusters__view() {}

  //Registry of suppliers

  public function registry_of_supplier__index() {}

  public function registry_of_supplier__add() {}

  public function registry_of_supplier__edit() {}

  public function registry_of_supplier__view() {}


  public function purchase_management__index() {}

  public function purchase_management__add() {}

  public function purchase_management__view() {}

  public function purchase_management__edit() {}

  public function stock_card__index() {}

  public function stock_card__view() {}

  public function property_card__index() {}

  public function purchase_management__equipment_add() {}

  public function purchase_management__equipment_index() {}

  public function purchase_management__fixture_add() {}

  public function purchase_management__repair_add() {}

  public function purchase_management__vehicle_add() {}

  public function purchase_management__equipment_view() {}

  public function purchase_management__equipment_edit() {}

  public function purchase_management__benefit_add() {}

  public function purchase_management__irsupplies_add() {}

  //Registry of suppliers

  public function posts__index() {}

  public function posts__add() {}

  public function posts__edit() {}

  public function posts__view() {}

  public function post_category__index() {}

  public function post_category__add() {}

  public function post_category__edit() {}

  public function post_category__view() {}

  public function post_subcategory__index() {}

  public function post_subcategory__add() {}

  public function post_subcategory__edit() {}

  public function post_subcategory__view() {}

  public function post_comments__index() {}


  public function news_and_events__index() {}

  public function news_and_events__view() {}

  //role management

  public function roles__index() {}

  public function roles__view() {}

  public function roles__add() {}

  public function roles__edit() {}

  //bonuses

  public function bonuses__index() {}

  public function bonuses__add() {}

  public function bonuses__add_multiple() {}

  public function bonuses__edit() {}

  public function bonuses__view() {}

  //type of bonus

  public function type_of_bonus__index() {}

  public function type_of_bonus__add() {}

  public function type_of_bonus__view() {}

  public function type_of_bonus__edit() {}

  //dtr manual entry request

  public function dtr_manual_entry_requests__index() {}

  public function dtr_manual_entry_requests__add() {}

  public function dtr_manual_entry_requests__view() {}

  public function dtr_manual_entry_requests__edit() {}

  public function dtr_manual_entry_requests__admin_index() {}

  public function dtr_manual_entry_requests__admin_add() {}

  public function dtr_manual_entry_requests__admin_view() {}

  public function dtr_manual_entry_requests__admin_edit() {}

  //leave cancellation request

  public function leave_cancellation_requests__index() {}

  public function leave_cancellation_requests__add() {}

  public function leave_cancellation_requests__view() {}

  public function leave_cancellation_requests__edit() {}

  public function leave_cancellation_requests__admin_index() {}

  public function leave_cancellation_requests__admin_add() {}

  public function leave_cancellation_requests__admin_view() {}

  public function leave_cancellation_requests__admin_edit() {}

  //contributions

  public function contributions__index() {}

  public function contributions__philhealth() {}

  public function contributions__sss() {}



  public function profile__index() {}

  public function profile__edit() {}


  public function retro__index() {}

  public function retro__record() {}

  public function retro__add() {}

  public function retro__edit() {}

  public function retro__view() {}
}
