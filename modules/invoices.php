<?php
require_once __DIR__.'/_crud.php';
render_crud(['title'=>'Invoices','table'=>'invoices','fields'=>['invoice_number'=>['label'=>'Invoice number', 'required'=>true], 'client_name'=>['label'=>'Client name', 'required'=>true], 'amount'=>['label'=>'Amount', 'type'=>'number', 'required'=>true], 'status'=>['label'=>'Status', 'type'=>'select', 'options'=>['Draft', 'Sent', 'Paid', 'Overdue']], 'issue_date'=>['label'=>'Issue date', 'type'=>'date', 'required'=>true], 'due_date'=>['label'=>'Due date', 'type'=>'date']]]);
