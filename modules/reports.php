<?php
require_once __DIR__.'/../config.php';require_login();$pdo=db();$data=[
 ['Users',(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()],
 ['Employees',(int)$pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn()],
 ['Projects',(int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn()],
 ['Tasks',(int)$pdo->query('SELECT COUNT(*) FROM tasks')->fetchColumn()],
 ['Income',(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='Income'")->fetchColumn()],
 ['Expenses',(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='Expense'")->fetchColumn()]
];require __DIR__.'/../includes/header.php';?>
<div class="module-head"><div><p class="eyebrow">INSIGHTS & EXPORTS</p><h1>Reports center</h1><p>Live totals calculated from your MySQL records.</p></div><button class="btn primary" onclick="window.print()">Print report</button></div><div class="panel"><div class="table-wrap"><table id="reportTable"><thead><tr><th>Metric</th><th>Current total</th></tr></thead><tbody><?php foreach($data as [$label,$value]):?><tr><td><?=e($label)?></td><td><?=e($value)?></td></tr><?php endforeach;?></tbody></table></div><div class="form-actions"><button class="btn secondary" onclick="downloadCSV()">Download CSV</button></div></div><script>function downloadCSV(){let rows=[...document.querySelectorAll('#reportTable tr')].map(r=>[...r.children].map(c=>'"'+c.innerText.replaceAll('"','""')+'"').join(','));let a=document.createElement('a');a.href=URL.createObjectURL(new Blob(['\uFEFF'+rows.join('\n')],{type:'text/csv;charset=utf-8'}));a.download='workspace-report.csv';a.click();}</script><?php require __DIR__.'/../includes/footer.php';?>
