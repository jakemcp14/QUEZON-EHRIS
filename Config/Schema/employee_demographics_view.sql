-- Apply to the configured application database; rows always reflect employees.
CREATE OR REPLACE ALGORITHM=UNDEFINED
SQL SECURITY INVOKER
VIEW `employee_demographics` AS
SELECT
  `Employee`.`id` AS `id`,
  CASE
    WHEN LOWER(TRIM(COALESCE(`Employee`.`gender`, ''))) = 'male' THEN 1
    ELSE 0
  END AS `male`,
  CASE
    WHEN LOWER(TRIM(COALESCE(`Employee`.`gender`, ''))) = 'female' THEN 1
    ELSE 0
  END AS `female`,
  1 AS `total`,
  `Employee`.`visible` AS `visible`,
  `Employee`.`employmentStatusId` AS `status_id`,
  `Employee`.`type` AS `employee_type`
FROM `employees` AS `Employee`;
