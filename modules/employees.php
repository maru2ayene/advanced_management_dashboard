<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Employees','table'=>'employees','fields'=>['employee_code'=>['label'=>'Employee code', 'required'=>true], 'department_id'=>['label'=>'Department ID', 'type'=>'number'], 'designation'=>['label'=>'Job designation'], 'hire_date'=>['label'=>'Hire date', 'type'=>'date'], 'phone'=>['label'=>'Phone'], 'status'=>['label'=>'Status', 'type'=>'select', 'options'=>['Active', 'On Leave', 'Inactive']]]]);
