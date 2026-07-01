<?php require_once __DIR__ . '/../check_auth.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>充值审核记录 - 东爷国际 PRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: -apple-system, sans-serif; }
        .card-p { background: white; border-radius: 2rem; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .sidebar-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: 1.25rem; transition: 0.2s; color: #94a3b8; font-weight: 900; font-size: 11px; text-transform: uppercase; }
        .sidebar-item.active { background: #2563eb; color: white; box-shadow: 0 10px 15px -3px rgba(37,99,235,0.2); }
        .proof-img { max-width: 120px; max-height: 120px; border-radius: 1rem; cursor: pointer; border: 1px solid #e2e8f0; }
    </style>
</head>
<body class="pb-32">
    <header class="bg-white border-b border-slate-200 p-6 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fas fa-money-check-alt"></i></div>
            <div>
                <h1 class="text-sm font-black text-slate-800 uppercase tracking-widest">Finance Review</h1>
                <p class="text-[8px] font-black text-blue-500 uppercase tracking-widest">Deposit & Withdrawal Logs</p>
            </div>
        </div>
        <button onclick="loadList()" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center"><i class="fas fa-sync-alt"></i></button>
    </header>

    <main id="list-container" class="p-6 space-y-4">
        <div class="p-20 text-center text-slate-200 font-black text-[10px] uppercase italic tracking-[0.2em]">Loading records...</div>
    </main>

    <!-- Image Preview Modal -->
    <div id="imgModal" class="fixed inset-0 z-[1000] bg-slate-900/80 backdrop-blur-sm hidden flex items-center justify-center p-6" onclick="this.classList.add('hidden')">
        <img id="imgPreview" class="max-w-full max-h-[80vh] rounded-2xl shadow-2xl border border-white/10" src="">
    </div>

    <!-- Admin Nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 pb-8 flex justify-around items-center z-50">
        <a href="/admin/index.php" class="sidebar-item"><i class="fas fa-th-large"></i></a>
        <a href="/admin/pages/users.php" class="sidebar-item"><i class="fas fa-users"></i></a>
        <a href="/admin/pages/finance.php" class="sidebar-item active"><i class="fas fa-money-check-alt"></i></a>
        <a href="/admin/pages/odds.php" class="sidebar-item"><i class="fas fa-percentage"></i></a>
        <a href="/admin/pages/lottery_control.php" class="sidebar-item"><i class="fas fa-gamepad"></i></a>
    </nav>

    <script>
        function isBase64Image(str) {
            return typeof str === 'string' && str.indexOf('data:image') !== -1;
        }

        function renderProof(proof) {
            if (!proof) return '<span class="text-[9px] text-slate-300 font-black uppercase">No Proof</span>';
            if (isBase64Image(proof)) {
                return `<img src="${proof}" class="proof-img" onclick="openImg('${proof.replace(/'/g, "\\'")}')" />`;
            }
            // Textual proof (token etc)
            return `<p class="text-[10px] font-black text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-100 whitespace-pre-wrap">${proof.replace(/</g, '&lt;')}</p>`;
        }

        function openImg(src) {
            document.getElementById('imgPreview').src = src;
            document.getElementById('imgModal').classList.remove('hidden');
        }

        async function loadList() {
            const res = await fetch('/admin/api/finance_list_all.php').then(r => r.json());
            const container = document.getElementById('list-container');
            if(res.success && res.data.length > 0) {
                container.innerHTML = res.data.map(r => `
                    <div class="card-p p-6 space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-widest ${r.type === 'deposit' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600'}">${r.type}</span>
                                    <span class="px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-widest ${r.status === 'pending' ? 'bg-slate-100 text-slate-500' : (r.status === 'approved' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600')}">${r.status}</span>
                                </div>
                                <p class="text-sm font-black text-slate-800">¥ ${parseFloat(r.amount).toFixed(2)}</p>
                                <p class="text-[9px] text-slate-300 font-black uppercase mt-1">ID: ${r.id} | ${r.username || 'User #' + r.user_id}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] text-slate-300 font-black uppercase">${r.created_at}</p>
                            </div>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                            <p class="text-[8px] font-black text-slate-400 uppercase mb-2 tracking-widest">Proof / Detail</p>
                            ${renderProof(r.proof_img)}
                        </div>
                        ${r.status === 'pending' ? `
                        <div class="flex gap-3 pt-2">
                            <button onclick="review(${r.id}, 'approved')" class="flex-1 py-3 bg-emerald-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-emerald-100">Approve</button>
                            <button onclick="review(${r.id}, 'rejected')" class="flex-1 py-3 bg-rose-50 text-rose-500 rounded-xl font-black text-[10px] uppercase tracking-widest border border-rose-100">Reject</button>
                        </div>
                        ` : ''}
                        ${r.status === 'rejected' && r.refusal_reason ? `<p class="text-[9px] text-rose-500 font-black">Reason: ${r.refusal_reason}</p>` : ''}
                    </div>
                `).join('');
            } else {
                container.innerHTML = `<div class="p-16 text-center text-slate-200 font-black text-[10px] uppercase italic tracking-widest">No Records Found</div>`;
            }
        }

        async function review(id, status) {
            const reason = status === 'rejected' ? prompt('Enter rejection reason:') : '';
            if (status === 'rejected' && !reason) return;

            const form = new FormData();
            form.append('id', id);
            form.append('status', status);
            form.append('reason', reason || '');

            const res = await fetch('/admin/api/finance_review.php', {
                method: 'POST', body: form
            }).then(r => r.json());

            if(res.success) { loadList(); }
            else alert(res.message);
        }

        loadList();
    </script>
</body>
</html>
