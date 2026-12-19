<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Financial transactions','table'=>'transactions','fields'=>['type'=>['label'=>'Type', 'type'=>'select', 'options'=>['Income', 'Expense'], 'required'=>true], 'category'=>['label'=>'Category', 'required'=>true], 'description'=>['label'=>'Description'], 'amount'=>['label'=>'Amount', 'type'=>'number', 'required'=>true], 'transaction_date'=>['label'=>'Transaction date', 'type'=>'date', 'required'=>true], 'created_by'=>['label'=>'Created by user ID', 'type'=>'number', 'required'=>true]]]);
