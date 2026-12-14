<?php
class MealPayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
    'Meal'  =>  array(
      'foreignKey' => 'meal_id'
    )
  );
   

}