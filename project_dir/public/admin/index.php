<?php require_once __DIR__ . '/check_auth.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - 东爷国际 PRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: -apple-system, sans-serif; }
        .card-p { background: white; border-radius: 2rem; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .sidebar-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: 1.25rem; transition: 0.2s; color: #94a3b8; font-weight: 900; font-size: 11px; text-transform: uppercase; }
        .sidebar-item.active { background: #2563eb; color: white; box-shadow: 0 10px 15px -3px rgba(37,99,235,0.2); }
        .menu-card { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; padding: 2rem; border-radius: 2rem; background: white; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: 0.2s; }
        .menu-card:active { transform: scale(0.98); }
    </style>
</head>
<body class="pb-32">
    <header class="bg-white border-b border-slate-200 p-6 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fas fa-shield-alt"></i></div>
            <div>
                <h1 class="text-sm font-black text-slate-800 uppercase tracking-widest">Dashboard</h1>
                <p class="text-[8px] font-black text-indigo-500 uppercase tracking-widest">Admin Control Center</p>
            </div>
        </div>
        <button onclick="location.reload()" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center"><i class="fas fa-sync-alt"></i></button>
    </header>

    <main class="p-6">
        <div class="grid grid-cols-2 gap-4">
            <a href="/admin/pages/users.php" class="menu-card">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-users"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">会员管理</span>
            </a>
            <a href="/admin/pages/finance.php" class="menu-card">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-money-check-alt"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">财务管理</span>
            </a>
            <a href="/admin/pages/finance_list.php" class="menu-card">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-clipboard-check"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">充值审核</span>
            </a>
            <a href="/admin/pages/odds.php" class="menu-card">
                <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-percentage"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">赔率管理</span>
            </a>
            <a href="/admin/pages/lottery_control.php" class="menu-card">
                <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-gamepad"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">开奖控制</span>
            </a>
            <a href="/admin/pages/rooms.php" class="menu-card">
                <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-gift"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">红包房管理</span>
            </a>
            <a href="/admin/pages/chat.php" class="menu-card">
                <div class="w-14 h-14 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-headset"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">客服私聊</span>
            </a>
            <a href="/admin/pages/bets.php" class="menu-card">
                <div class="w-14 h-14 bg-violet-50 text-violet-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-dice"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">下注管理</span>
            </a>
            <a href="/admin/pages/announcements.php" class="menu-card">
                <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-bullhorn"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">公告管理</span>
            </a>
            <a href="/admin/pages/settings.php" class="menu-card">
                <div class="w-14 h-14 bg-slate-50 text-slate-600 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-cog"></i></div>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">系统设置</span>
            </a>
        </div>
    </main>

    <!-- Admin Nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 pb-8 flex justify-around items-center z-50">
        <a href="/admin/index.php" class="sidebar-item active"><i class="fas fa-th-large"></i></a>
        <a href="/admin/pages/users.php" class="sidebar-item"><i class="fas fa-users"></i></a>
        <a href="/admin/pages/finance.php" class="sidebar-item"><i class="fas fa-money-check-alt"></i></a>
        <a href="/admin/pages/odds.php" class="sidebar-item"><i class="fas fa-percentage"></i></a>
        <a href="/admin/pages/lottery_control.php" class="sidebar-item"><i class="fas fa-gamepad"></i></a>
    </nav>
</body>
</html>
