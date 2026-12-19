<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Calendar events','table'=>'events','fields'=>['title'=>['label'=>'Event title', 'required'=>true], 'description'=>['label'=>'Description', 'type'=>'textarea', 'wide'=>true], 'starts_at'=>['label'=>'Starts at', 'type'=>'datetime-local', 'required'=>true], 'ends_at'=>['label'=>'Ends at', 'type'=>'datetime-local'], 'color'=>['label'=>'Color'], 'created_by'=>['label'=>'Created by user ID', 'type'=>'number', 'required'=>true]]]);
