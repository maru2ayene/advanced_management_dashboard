<?php
$active = basename($_SERVER['PHP_SELF']);
$nav = [
 ['dashboard.php','grid-2x2','Overview'],
 ['modules/users.php','users','User Management'],
 ['modules/profile.php','circle-user','My Profile'],
 ['modules/projects.php','briefcase-business','Projects'],
 ['modules/tasks.php','list-checks','Tasks'],
 ['modules/employees.php','contact-round','Employees'],
 ['modules/departments.php','building-2','Departments'],
 ['modules/files.php','folder','File Manager'],
 ['modules/notifications.php','bell','Notifications'],
 ['modules/messages.php','messages-square','Messages'],
 ['modules/calendar.php','calendar-days','Calendar'],
 ['modules/finance.php','wallet','Finance'],
 ['modules/reports.php','chart-no-axes-combined','Reports'],
 ['modules/activity.php','history','Activity Logs'],
 ['modules/search.php','search','Global Search'],
 ['modules/settings.php','sliders-horizontal','Settings'],
 ['modules/support.php','life-buoy','Help & Support']
];
$meId = (int)current_user()['id'];
$unread = (int)db()->query('SELECT COUNT(*) FROM notifications WHERE user_id=' . $meId . ' AND is_read=0')->fetchColumn();

// Profile photo for the sidebar and top bar
$avSt = db()->prepare('SELECT avatar FROM profiles WHERE user_id=?');
$avSt->execute([$meId]);
$meAvatar  = $avSt->fetchColumn();
$avatarUrl = $meAvatar ? url('modules/avatar.php?u=' . $meId . '&v=' . $meAvatar) : null;
$initial   = strtoupper(substr(current_user()['name'], 0, 1));
$imgStyle  = 'width:100%;height:100%;border-radius:50%;object-fit:cover;display:block';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e(APP_NAME)?></title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?=url('assets/style.css')?>"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script src="https://unpkg.com/lucide@latest"></script></head>
<body><div class="app-shell"><aside class="sidebar" id="sidebar"><a class="brand" href="<?=url('dashboard.php')?>"><span class="brand-mark">N</span><span>Nexa<span class="brand-light">.workspace</span></span></a><div class="side-caption">WORKSPACE</div><nav>
<?php foreach($nav as [$href,$icon,$label]): $isActive=($active===basename($href)); ?>
<a class="nav-link <?=$isActive?'active':''?>" href="<?=url($href)?>"><i data-lucide="<?=$icon?>"></i><span><?=e($label)?></span><?php if($label==='Notifications'&&$unread):?><em class="nav-count"><?=$unread?></em><?php endif;?></a>
<?php endforeach; ?>
</nav><div class="sidebar-bottom"><div class="side-caption">YOUR ACCOUNT</div><a class="nav-link" href="<?=url('logout.php')?>"><i data-lucide="log-out"></i><span>Sign out</span></a><div class="side-user"><div class="avatar" style="overflow:hidden"><?php if($avatarUrl):?><img src="<?=e($avatarUrl)?>" alt="" style="<?=$imgStyle?>"><?php else:?><?=e($initial)?><?php endif;?></div><div><b><?=e(current_user()['name'])?></b><small><?=e(current_user()['role'])?></small></div></div></div></aside>
<main class="main-area"><header class="topbar"><button class="icon-btn mobile-menu" id="menuToggle"><i data-lucide="menu"></i></button><div class="breadcrumb">Workspace <span>/</span> <b><?=e(ucfirst(pathinfo($active,PATHINFO_FILENAME)==='dashboard'?'Overview':str_replace('_',' ',pathinfo($active,PATHINFO_FILENAME))))?></b></div><div class="top-actions"><a class="icon-btn" href="<?=url('modules/notifications.php')?>" title="Notifications"><i data-lucide="bell"></i><?php if($unread):?><span class="dot"></span><?php endif;?></a><button class="icon-btn" id="themeToggle" title="Toggle theme"><i data-lucide="moon"></i></button><div class="top-profile"><div class="avatar small" style="overflow:hidden"><?php if($avatarUrl):?><img src="<?=e($avatarUrl)?>" alt="" style="<?=$imgStyle?>"><?php else:?><?=e($initial)?><?php endif;?></div><span><?=e(current_user()['name'])?></span></div></div></header><section class="page-content">