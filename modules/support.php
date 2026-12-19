<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Support tickets','table'=>'support_tickets','fields'=>['subject'=>['label'=>'Subject', 'required'=>true], 'message'=>['label'=>'Message', 'type'=>'textarea', 'wide'=>true, 'required'=>true], 'user_id'=>['label'=>'User ID', 'type'=>'number', 'required'=>true], 'status'=>['label'=>'Status', 'type'=>'select', 'options'=>['Open', 'In Progress', 'Resolved', 'Closed']]]]);
