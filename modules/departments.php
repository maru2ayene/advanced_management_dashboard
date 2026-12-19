<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Departments','table'=>'departments','fields'=>[
'name'=>['label'=>'Department name','required'=>true],
'description'=>['label'=>'Description','type'=>'textarea','wide'=>true]
]]);
