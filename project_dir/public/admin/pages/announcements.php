<?php require_once __DIR__ . '/../auth_logic.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>公告管理 - 东爷国际 PRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: -apple-system, sans-serif; }
        .card-p { background: white; border-radius: 2rem; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .sidebar-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: 1.25rem; transition: 0.2s; color: #94a3b8; font-weight: 900; font-size: 11px; text-transform: uppercase; }
        .sidebar-item.active { background: #2563eb; color: white; box-shadow: 0 10px 15px -3px rgba(37,99,235,0.2); }
        .input-group label { display: block; font-size: 9px; font-weight: 900; text-transform: uppercase; color: #94a3b8; margin-bottom: 8px; margin-left: 8px; letter-spacing: 0.1em; }
        .form-input { width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 20px; border-radius: 1rem; font-size: 13px; font-weight: 700; outline: none; transition: 0.2s; }
        .form-input:focus { border-color: #2563eb; background: white; }
        .toggle-switch { position: relative; width: 50px; height: 28px; display: inline-block; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #e2e8f0; transition: .3s; border-radius: 28px; }
        .toggle-slider:before { position: absolute; content: ""; height: 22px; width: 22px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input:checked + .toggle-slider { background-color: #2563eb; }
        input:checked + .toggle-slider:before { transform: translateX(22px); }
        .announcement-card { background: white; border-radius: 1.5rem; border: 1px solid #e2e8f0; padding: 20px; margin-bottom: 12px; transition: 0.2s; }
        .announcement-card:hover { border-color: #2563eb; }
        .badge { padding: 3px 10px; border-radius: 99px; font-size: 9px; font-weight: 900; text-transform: uppercase; }
        .badge-popup { background: #fef3c7; color: #d97706; }
        .badge-marquee { background: #dbeafe; color: #2563eb; }
        .badge-both { background: #d1fae5; color: #059669; }
        .badge-disabled { background: #f1f5f9; color: #94a3b8; }
    </style>
</head>
<body class="pb-32">
    <header class="bg-white border-b border-slate-200 p-6 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fas fa-bullhorn"></i></div>
            <div>
                <h1 class="text-sm font-black text-slate-800 uppercase tracking-widest">公告管理</h1>
                <p class="text-[8px] font-black text-amber-500 uppercase tracking-widest">Announcement Control</p>
            </div>
        </div>
        <button onclick="openAddModal()" class="px-5 py-3 bg-blue-600 text-white rounded-xl text-[10px] font-black shadow-lg">+ 新建公告</button>
    </header>

    <main class="p-6">
        <div id="announcement-list" class="space-y-3">
            <div class="p-20 text-center text-slate-200 font-black text-[10px] uppercase italic tracking-widest">Loading announcements...</div>
        </div>
    </main>

    <!-- Add/Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-[1000] bg-slate-900/60 backdrop-blur-sm hidden flex flex-col justify-end">
        <div class="bg-white rounded-t-[3rem] h-[90vh] flex flex-col shadow-2xl p-8 overflow-y-auto">
            <div class="flex justify-between items-center mb-8 shrink-0">
                <div>
                    <h3 class="text-xl font-black text-slate-800" id="modal-title">新建公告</h3>
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest">Create Announcement</p>
                </div>
                <button onclick="closeModal()" class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-300 flex items-center justify-center"><i class="fas fa-times"></i></button>
            </div>

            <div class="space-y-6 flex-1">
                <input type="hidden" id="edit-id" value="">
                <div class="input-group">
                    <label>公告标题</label>
                    <input type="text" id="edit-title" class="form-input" placeholder="输入公告标题...">
                </div>
                <div class="input-group">
                    <label>公告内容</label>
                    <textarea id="edit-content" class="form-input h-40" placeholder="输入公告内容..."></textarea>
                </div>
                <div class="input-group">
                    <label>显示类型</label>
                    <select id="edit-type" class="form-input">
                        <option value="popup">仅弹窗</option>
                        <option value="marquee">仅滚动条</option>
                        <option value="both">弹窗 + 滚动条</option>
                    </select>
                </div>
                <div class="flex items-center justify-between p-5 bg-slate-50 rounded-2xl">
                    <div>
                        <p class="text-xs font-black text-slate-800">启用公告</p>
                        <p class="text-[8px] text-slate-400 font-bold uppercase tracking-widest">是否在前台显示</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="edit-enabled" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between p-5 bg-slate-50 rounded-2xl">
                    <div>
                        <p class="text-xs font-black text-slate-800">登录时显示</p>
                        <p class="text-[8px] text-slate-400 font-bold uppercase tracking-widest">用户登录后弹出</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="edit-login" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            <div class="pt-8 flex flex-col gap-3 shrink-0">
                <button onclick="saveAnnouncement()" class="w-full py-5 bg-blue-600 text-white rounded-[1.5rem] font-black text-sm shadow-xl shadow-blue-100">保存公告</button>
                <button onclick="closeModal()" class="w-full py-5 bg-slate-50 text-slate-400 rounded-[1.5rem] font-black text-[10px] uppercase tracking-widest border border-slate-100">取消</button>
            </div>
        </div>
    </div>

    <!-- Admin Nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 pb-8 flex justify-around items-center z-50">
        <a href="/admin/index.php" class="sidebar-item"><i class="fas fa-th-large"></i></a>
        <a href="/admin/pages/users.php" class="sidebar-item"><i class="fas fa-users"></i></a>
        <a href="/admin/pages/finance.php" class="sidebar-item"><i class="fas fa-money-check-alt"></i></a>
        <a href="/admin/pages/announcements.php" class="sidebar-item active"><i class="fas fa-bullhorn"></i></a>
        <a href="/admin/pages/settings.php" class="sidebar-item"><i class="fas fa-cog"></i></a>
    </nav>

    <script>
        let currentEditId = null;

        async function loadAnnouncements() {
            try {
                const res = await fetch('/admin/api/announcements.php').then(r => r.json());
                const container = document.getElementById('announcement-list');
                if(res.success && res.data && res.data.length > 0) {
                    container.innerHTML = res.data.map(a => {
                        const typeBadge = a.type === 'popup' ? '<span class="badge badge-popup">弹窗</span>' :
                                         (a.type === 'marquee' ? '<span class="badge badge-marquee">滚动条</span>' : '<span class="badge badge-both">全部</span>');
                        const statusBadge = a.is_enabled == 1 ? '' : '<span class="badge badge-disabled ml-2">已禁用</span>';
                        return `
                            <div class="announcement-card">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-2">
                                        ${typeBadge}${statusBadge}
                                        ${a.show_on_login == 1 ? '<span class="badge badge-popup ml-2">登录显示</span>' : ''}
                                    </div>
                                    <div class="flex gap-2">
                                        <button onclick="editAnnouncement(${a.id})" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fas fa-edit text-xs"></i></button>
                                        <button onclick="deleteAnnouncement(${a.id})" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center"><i class="fas fa-trash text-xs"></i></button>
                                    </div>
                                </div>
                                <h4 class="text-sm font-black text-slate-800 mb-2">${a.title}</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">${a.content}</p>
                                <p class="text-[8px] text-slate-300 font-bold uppercase mt-3 tracking-widest">${a.updated_at}</p>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<div class="p-16 text-center text-slate-200 font-black text-[10px] uppercase italic tracking-widest">暂无公告，点击右上角新建</div>';
                }
            } catch(e) {
                document.getElementById('announcement-list').innerHTML = '<div class="p-16 text-center text-rose-400 font-black text-[10px] uppercase italic tracking-widest">加载失败: ' + e.message + '</div>';
            }
        }

        function openAddModal() {
            currentEditId = null;
            document.getElementById('modal-title').innerText = '新建公告';
            document.getElementById('edit-id').value = '';
            document.getElementById('edit-title').value = '';
            document.getElementById('edit-content').value = '';
            document.getElementById('edit-type').value = 'both';
            document.getElementById('edit-enabled').checked = true;
            document.getElementById('edit-login').checked = true;
            document.getElementById('editModal').classList.remove('hidden');
        }

        async function editAnnouncement(id) {
            try {
                const res = await fetch('/admin/api/announcements.php?id=' + id).then(r => r.json());
                if(res.success && res.data) {
                    const a = res.data;
                    currentEditId = a.id;
                    document.getElementById('modal-title').innerText = '编辑公告';
                    document.getElementById('edit-id').value = a.id;
                    document.getElementById('edit-title').value = a.title;
                    document.getElementById('edit-content').value = a.content;
                    document.getElementById('edit-type').value = a.type;
                    document.getElementById('edit-enabled').checked = a.is_enabled == 1;
                    document.getElementById('edit-login').checked = a.show_on_login == 1;
                    document.getElementById('editModal').classList.remove('hidden');
                }
            } catch(e) {
                alert('加载失败: ' + e.message);
            }
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        async function saveAnnouncement() {
            const payload = {
                id: currentEditId,
                title: document.getElementById('edit-title').value.trim(),
                content: document.getElementById('edit-content').value.trim(),
                type: document.getElementById('edit-type').value,
                is_enabled: document.getElementById('edit-enabled').checked ? 1 : 0,
                show_on_login: document.getElementById('edit-login').checked ? 1 : 0
            };

            if(!payload.title || !payload.content) {
                alert('请填写标题和内容');
                return;
            }

            try {
                const res = await fetch('/admin/api/announcements.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(payload)
                }).then(r => r.json());

                if(res.success) {
                    closeModal();
                    loadAnnouncements();
                } else {
                    alert(res.message || '保存失败');
                }
            } catch(e) {
                alert('保存失败: ' + e.message);
            }
        }

        async function deleteAnnouncement(id) {
            if(!confirm('确定删除此公告？')) return;
            try {
                const res = await fetch('/admin/api/announcements.php?id=' + id, { method: 'DELETE' }).then(r => r.json());
                if(res.success) loadAnnouncements();
                else alert(res.message || '删除失败');
            } catch(e) {
                alert('删除失败: ' + e.message);
            }
        }

        loadAnnouncements();
    </script>
</body>
</html>
