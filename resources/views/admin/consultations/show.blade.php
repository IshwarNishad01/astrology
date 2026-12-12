@extends('admin.layouts.app')

@section('title', 'Manage Consultation #' . $consultation->id)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Consultation Request #{{ $consultation->id }}</h4>
        <div class="d-flex gap-2">
            @php
                $unreadClientCount = $consultation->messages()->where('sender_type', 'client')->where('is_read', false)->count();
            @endphp
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adminChatModal">Booking Chat <span class="badge bg-danger text-white ms-1 {{ $unreadClientCount > 0 ? '' : 'd-none' }}" id="adminChatCount">{{ $unreadClientCount }}</span></button>
            <a href="{{ route('admin.consultations.index') }}" class="btn btn-sm btn-secondary">&larr; Back to List</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><strong>Client &amp; Request Details</strong></div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><th width="160">Source</th><td><span class="badge bg-secondary">{{ $consultation->source }}</span></td></tr>
                        <tr><th>Service</th><td><strong>{{ $consultation->service }}</strong></td></tr>
                        <tr><th>Name</th><td>{{ $consultation->name }}</td></tr>
                        <tr><th>Email</th><td><a href="mailto:{{ $consultation->email }}">{{ $consultation->email }}</a></td></tr>
                        <tr><th>Phone / WhatsApp</th><td>{{ $consultation->phone }}</td></tr>
                        <tr><th>Location</th><td>{{ $consultation->location }}</td></tr>
                        <tr><th>Preferred Schedule</th><td>{{ $consultation->preferred_date }} {{ $consultation->preferred_time }} ({{ $consultation->timezone }})</td></tr>
                        @if ($consultation->property_status)
                            <tr><th>Property Status</th><td>{{ $consultation->property_status }}</td></tr>
                        @endif
                        @if ($consultation->property_type)
                            <tr><th>Property Type</th><td>{{ $consultation->property_type }}</td></tr>
                        @endif
                        @if ($consultation->area_of_interest)
                            <tr><th>Area of Interest</th><td>{{ $consultation->area_of_interest }}</td></tr>
                        @endif
                        <tr><th>Requirement</th><td>{{ $consultation->message }}</td></tr>
                        <tr><th>Submitted At</th><td>{{ $consultation->created_at?->format('d M Y, h:i A') }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><strong>Manage Booking &amp; Payment</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.consultations.update', $consultation->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Booking Status</label>
                                <select name="booking_status" class="form-select">
                                    @foreach (['pending', 'confirmed', 'rescheduled', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" @selected($consultation->booking_status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Status</label>
                                <select name="payment_status" class="form-select" @disabled($consultation->payment_status === 'completed')>
                                    <option value="pending" @selected($consultation->payment_status === 'pending')>Pending</option>
                                    <option value="completed" @selected($consultation->payment_status === 'completed')>Paid</option>
                                </select>
                                @if ($consultation->payment_status === 'completed')
                                    <input type="hidden" name="payment_status" value="completed">
                                @endif
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Consultation Fee (₹)</label>
                                <input type="number" step="0.01" min="0" name="fee_amount" value="{{ old('fee_amount', $consultation->fee_amount) }}" class="form-control" placeholder="e.g. 2500" @readonly($consultation->payment_status === 'completed')>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Appointment Date</label>
                                <input type="date" name="preferred_date" value="{{ old('preferred_date', $consultation->preferred_date) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Appointment Time</label>
                                <input type="time" name="preferred_time" value="{{ old('preferred_time', $consultation->preferred_time) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Admin Notes / Instructions</label>
                                <textarea name="admin_notes" rows="3" class="form-control" placeholder="Scope, meeting link, or internal notes...">{{ old('admin_notes', $consultation->admin_notes) }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Update Booking</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#adminChatModal .modal-content { background: var(--bs-body-bg, #ffffff); color: var(--bs-body-color, #212529); }
#adminChatModal #adminChatBox { background: rgba(0, 0, 0, 0.03); }
#adminChatModal .chat-recv { background: #ffffff; color: #212529; border: 1px solid #dee2e6; }
#adminChatModal .chat-form-bar { background: var(--bs-body-bg, #ffffff); }
[data-bs-theme="dark"] #adminChatModal .modal-content,
body.dark #adminChatModal .modal-content,
.dark-mode #adminChatModal .modal-content { background: #1e222b; color: #e5e7eb; border: 1px solid #2d323e; }
[data-bs-theme="dark"] #adminChatModal .modal-header,
body.dark #adminChatModal .modal-header,
.dark-mode #adminChatModal .modal-header,
[data-bs-theme="dark"] #adminChatModal .chat-form-bar,
body.dark #adminChatModal .chat-form-bar,
.dark-mode #adminChatModal .chat-form-bar { background: #1a1d24; border-color: #2d323e !important; color: #e5e7eb; }
[data-bs-theme="dark"] #adminChatModal #adminChatBox,
body.dark #adminChatModal #adminChatBox,
.dark-mode #adminChatModal #adminChatBox { background: #14171d; }
[data-bs-theme="dark"] #adminChatModal .chat-recv,
body.dark #adminChatModal .chat-recv,
.dark-mode #adminChatModal .chat-recv { background: #262b36; color: #f3f4f6; border: 1px solid #353b48; }
[data-bs-theme="dark"] #adminChatModal #adminChatInput,
body.dark #adminChatModal #adminChatInput,
.dark-mode #adminChatModal #adminChatInput { background: #262b36; color: #f3f4f6; border-color: #353b48; }
[data-bs-theme="dark"] #adminChatModal #adminChatInput::placeholder,
body.dark #adminChatModal #adminChatInput::placeholder,
.dark-mode #adminChatModal #adminChatInput::placeholder { color: #9ca3af; }
#adminChatModal .msg-arrow { opacity: 0; transition: opacity 0.15s ease; white-space: normal; line-height: 1; }
#adminChatModal .msg-wrap:hover .msg-arrow { opacity: 1; }
#adminChatModal .admin-msg-menu { display:none; position:absolute; top:18px; min-width:135px; padding:4px 0; background:#fff; border:1px solid #dee2e6; border-radius:8px; box-shadow:0 8px 20px rgba(0,0,0,.16); z-index:50; overflow:hidden; white-space:normal; line-height:1.25; }
[data-bs-theme="dark"] #adminChatModal .admin-msg-menu,
body.dark #adminChatModal .admin-msg-menu,
.dark-mode #adminChatModal .admin-msg-menu { background:#1e222b; border-color:#353b48; }
#adminChatModal .admin-msg-menu button { display:block; width:100%; text-align:left; background:none; border:none; padding:6px 14px; font-size:12.5px; line-height:1.3; white-space:nowrap; cursor:pointer; }
#adminChatModal .admin-msg-menu button:hover { background:rgba(128,128,128,0.12); }
</style>
<!-- Booking Chat Modal (Instagram-style, Dark & Light theme aware) -->
<div class="modal fade" id="adminChatModal" tabindex="-1" aria-labelledby="adminChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;font-size:14px;">
                        {{ strtoupper(substr($consultation->name ?? 'C', 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="modal-title mb-0 fw-semibold" id="adminChatModalLabel">{{ $consultation->name ?? 'Client' }}</h6>
                        <small class="text-muted" style="font-size:11.5px;">Booking #{{ $consultation->id }} • {{ $consultation->service ?? 'Consultation' }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="position:relative;">
                <div id="adminChatBox" class="p-3" style="height:min(62vh, 480px);overflow-y:auto;">
                    <p class="text-muted text-center my-5" style="font-size:13px;">Loading messages...</p>
                </div>
                <div id="adminChatEditPreview" class="px-3 py-1 border-top bg-body-tertiary small text-primary d-none align-items-center justify-content-between">
                    <span>Editing message...</span>
                    <button type="button" id="adminChatEditCancel" class="btn btn-sm btn-link text-danger p-0 text-decoration-none">&times; Cancel</button>
                </div>
                <div id="adminChatFilePreview" class="px-3 py-1 border-top bg-body-tertiary small text-muted d-none align-items-center justify-content-between">
                    <span id="adminChatFileName"></span>
                    <button type="button" id="adminChatFileClear" class="btn btn-sm btn-link text-danger p-0 text-decoration-none">&times; Remove</button>
                </div>
                <div id="adminEmojiPicker" class="p-3 border bg-body d-none flex-wrap gap-2 shadow-lg" style="position:absolute;bottom:70px;left:16px;z-index:20;width:320px;border-radius:14px;max-height:200px;overflow-y:auto;"></div>
                <form id="adminChatForm" class="d-flex align-items-end gap-2 p-3 border-top chat-form-bar" style="position:relative;">
                    @csrf
                    <input type="file" id="adminChatFile" class="d-none" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
                    <button type="button" id="adminChatAttachBtn" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0" style="width:38px;height:38px;flex-shrink:0;" title="Attach image or document">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                    </button>
                    <button type="button" id="adminEmojiBtn" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0" style="width:38px;height:38px;flex-shrink:0;font-size:16px;" title="Insert emoji">&#128522;</button>
                    <textarea id="adminChatInput" rows="1" class="form-control px-3 py-2" placeholder="Message or paste link..." maxlength="2000" style="border-radius:18px;resize:none;overflow-y:hidden;max-height:120px;line-height:1.4;scrollbar-width:none;"></textarea>
                    <button type="submit" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold" style="flex-shrink:0;height:38px;">Send</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const box = document.getElementById('adminChatBox');
    const form = document.getElementById('adminChatForm');
    const input = document.getElementById('adminChatInput');
    const fileInput = document.getElementById('adminChatFile');
    const attachBtn = document.getElementById('adminChatAttachBtn');
    const filePreview = document.getElementById('adminChatFilePreview');
    const fileNameEl = document.getElementById('adminChatFileName');
    const fileClearBtn = document.getElementById('adminChatFileClear');
    const emojiBtn = document.getElementById('adminEmojiBtn');
    const emojiPicker = document.getElementById('adminEmojiPicker');

    const emojis = ['😊','🙏','👍','❤️','🎉','✨','🔥','✅','❌','📄','💰','📅','⏰','🏠','🔮','⭐','💬','👋','🙌','👌'];
    emojiPicker.innerHTML = emojis.map(e => `<button type="button" class="btn btn-sm border-0 p-1" style="font-size:22px;line-height:1;">${e}</button>`).join('');
    emojiBtn.addEventListener('click', e => {
        e.stopPropagation();
        emojiPicker.classList.toggle('d-none');
        emojiPicker.classList.toggle('d-flex');
    });
    document.addEventListener('click', e => {
        if (!emojiPicker.contains(e.target) && e.target !== emojiBtn) {
            emojiPicker.classList.add('d-none');
            emojiPicker.classList.remove('d-flex');
        }
    });
    emojiPicker.addEventListener('click', e => {
        if (e.target.tagName !== 'BUTTON') return;
        const start = input.selectionStart ?? input.value.length;
        const end = input.selectionEnd ?? input.value.length;
        input.value = input.value.slice(0, start) + e.target.textContent + input.value.slice(end);
        input.focus();
        input.dispatchEvent(new Event('input'));
    });
    const countEl = document.getElementById('adminChatCount');
    const fetchUrl = "{{ route('admin.consultations.messages', $consultation) }}";
    const postUrl = "{{ route('admin.consultations.messages.store', $consultation) }}";
    const csrf = "{{ csrf_token() }}";

    let cachedMessages = [];
    let editingId = null;
    const editPreview = document.getElementById('adminChatEditPreview');
    const editCancelBtn = document.getElementById('adminChatEditCancel');

    function cancelEdit() {
        editingId = null;
        editPreview.classList.add('d-none');
        editPreview.classList.remove('d-flex');
        input.value = '';
        input.style.height = 'auto';
    }
    editCancelBtn.addEventListener('click', cancelEdit);

    function linkify(text, isAdmin) {
        const escaped = String(text || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const urlRegex = /(https?:\/\/[^\s<]+)/g;
        const linkColor = isAdmin ? '#ffffff' : '#6366f1';
        return escaped.replace(urlRegex, `<a href="$1" target="_blank" rel="noopener noreferrer" style="color:${linkColor};text-decoration:underline;">$1</a>`);
    }

    attachBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) {
            fileNameEl.textContent = 'Attached: ' + fileInput.files[0].name;
            filePreview.classList.remove('d-none');
            filePreview.classList.add('d-flex');
        }
    });
    fileClearBtn.addEventListener('click', () => {
        fileInput.value = '';
        filePreview.classList.add('d-none');
        filePreview.classList.remove('d-flex');
    });

    function render(messages, forceScroll) {
        cachedMessages = messages;
        if (!messages.length) {
            box.innerHTML = '<p class="text-muted text-center my-5" style="font-size:13px;">No messages yet. Say hello to start the discussion!</p>';
            return;
        }
        const atBottom = forceScroll || (box.scrollTop + box.clientHeight >= box.scrollHeight - 40);
        box.innerHTML = messages.map(m => {
            const isAdmin = m.sender_type === 'admin';
            const bubbleStyle = isAdmin
                ? 'max-width:75%;padding:9px 14px;border-radius:18px 18px 4px 18px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#ffffff;font-size:13.5px;line-height:1.45;white-space:pre-wrap;word-break:break-word;'
                : 'max-width:75%;padding:9px 14px;border-radius:18px 18px 18px 4px;font-size:13.5px;line-height:1.45;white-space:pre-wrap;word-break:break-word;';
            let attachHtml = '';
            if (m.attachment_url) {
                if (m.attachment_type === 'image') {
                    attachHtml = `<a href="${m.attachment_url}" target="_blank" rel="noopener" class="d-block mt-1"><img src="${m.attachment_url}" alt="attachment" style="max-width:220px;max-height:180px;border-radius:10px;object-fit:cover;"></a>`;
                } else {
                    attachHtml = `<a href="${m.attachment_url}" target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-1 mt-1 px-2 py-1 rounded ${isAdmin ? 'bg-white text-dark' : 'bg-body-secondary text-body'} text-decoration-none" style="font-size:12px;">&#128196; ${(m.attachment_name || 'Document').replace(/</g, '&lt;')}</a>`;
                }
            }
            const msgHtml = m.message ? `<div>${linkify(m.message, isAdmin)}</div>` : '';
            const editItem = (isAdmin && m.message) ? `<button type="button" class="text-body" data-edit-id="${m.id}">Edit</button>` : '';
            const menuBtn = isAdmin ? `<span class="msg-arrow" style="position:absolute;top:4px;right:8px;">
                <button type="button" data-admin-menu-btn class="border-0 bg-transparent p-0 text-white" style="font-size:12px;line-height:1;cursor:pointer;" title="Options">&#9662;</button>
                <div class="admin-msg-menu" style="right:0;">
                    ${editItem}
                    <button type="button" class="text-danger" data-del-id="${m.id}">Delete for everyone</button>
                </div>
            </span>` : '';
            return `<div class="d-flex flex-column ${isAdmin ? 'align-items-end' : 'align-items-start'} mb-2 msg-wrap">
                <div class="${isAdmin ? '' : 'chat-recv'}" style="position:relative;${isAdmin ? 'padding-right:26px !important;' : ''}${bubbleStyle}">${menuBtn}${msgHtml}${attachHtml}</div>
                <small class="text-muted mt-1 px-1" style="font-size:10.5px;">${m.time}</small>
            </div>`;
        }).join('');
        if (atBottom) box.scrollTop = box.scrollHeight;
    }

    function load(forceScroll) {
        fetch(fetchUrl, { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(d => render(d.messages || [], forceScroll))
            .catch(() => {});
    }

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
        input.style.overflowY = input.scrollHeight > 120 ? 'auto' : 'hidden';
    });

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const msg = input.value.trim();
        if (editingId) {
            if (!msg) return;
            const targetId = editingId;
            input.disabled = true;
            fetch(postUrl + '/' + targetId, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ message: msg })
            })
            .then(r => { if (r.ok) { cancelEdit(); load(false); } })
            .finally(() => { input.disabled = false; input.focus(); });
            return;
        }
        const hasFile = fileInput.files.length > 0;
        if (!msg && !hasFile) return;

        const fd = new FormData();
        if (msg) fd.append('message', msg);
        if (hasFile) fd.append('attachment', fileInput.files[0]);

        input.disabled = true;
        fetch(postUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd
        })
        .then(async r => {
            const d = await r.json().catch(() => ({}));
            if (!r.ok) throw new Error(d.message || 'Failed to send message');
            return d;
        })
        .then(d => {
            input.value = '';
            input.style.height = 'auto';
            fileClearBtn.click();
            if (d.message) {
                render([...cachedMessages, d.message], true);
            } else {
                box.addEventListener('click', function (e) {
        const menuBtn = e.target.closest('[data-admin-menu-btn]');
        if (menuBtn) {
            e.stopPropagation();
            const menu = menuBtn.nextElementSibling;
            const isOpen = menu.style.display === 'block';
            box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
            menu.style.display = isOpen ? 'none' : 'block';
            return;
        }
        const editBtn = e.target.closest('[data-edit-id]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-edit-id');
            const current = cachedMessages.find(m => String(m.id) === String(id));
            if (!current) return;
            editingId = id;
            input.value = current.message || '';
            input.dispatchEvent(new Event('input'));
            input.focus();
            editPreview.classList.remove('d-none');
            editPreview.classList.add('d-flex');
            box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
            return;
        }
        const btn = e.target.closest('[data-del-id]');
        if (!btn) return;
        if (!confirm('Delete this message for everyone?')) return;
        const id = btn.getAttribute('data-del-id');
        fetch(postUrl + '/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        })
        .then(r => { if (r.ok) render(cachedMessages.filter(m => String(m.id) !== String(id)), false); });
    });
    document.addEventListener('click', () => {
        box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
    });

    const modalEl = document.getElementById('adminChatModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            countEl.textContent = '0';
            countEl.classList.add('d-none');
            box.scrollTop = box.scrollHeight;
            requestAnimationFrame(() => { box.scrollTop = box.scrollHeight; });
            load(true);
        });
    }

    load(true);
            }
        })
        .catch(err => alert(err.message || 'Could not send message.'))
        .finally(() => { input.disabled = false; input.focus(); });
    });

    box.addEventListener('click', function (e) {
        const menuBtn = e.target.closest('[data-admin-menu-btn]');
        if (menuBtn) {
            e.stopPropagation();
            const menu = menuBtn.nextElementSibling;
            const isOpen = menu.style.display === 'block';
            box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
            menu.style.display = isOpen ? 'none' : 'block';
            return;
        }
        const editBtn = e.target.closest('[data-edit-id]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-edit-id');
            const current = cachedMessages.find(m => String(m.id) === String(id));
            if (!current) return;
            editingId = id;
            input.value = current.message || '';
            input.dispatchEvent(new Event('input'));
            input.focus();
            editPreview.classList.remove('d-none');
            editPreview.classList.add('d-flex');
            box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
            return;
        }
        const btn = e.target.closest('[data-del-id]');
        if (!btn) return;
        if (!confirm('Delete this message for everyone?')) return;
        const id = btn.getAttribute('data-del-id');
        fetch(postUrl + '/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        })
        .then(r => { if (r.ok) render(cachedMessages.filter(m => String(m.id) !== String(id)), false); });
    });
    document.addEventListener('click', () => {
        box.querySelectorAll('.admin-msg-menu').forEach(m => m.style.display = 'none');
    });

    const modalEl = document.getElementById('adminChatModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            countEl.textContent = '0';
            countEl.classList.add('d-none');
            box.scrollTop = box.scrollHeight;
            requestAnimationFrame(() => { box.scrollTop = box.scrollHeight; });
            load(true);
        });
    }

    load(true);
    setInterval(() => load(false), 6000);
})();
</script>
@endsection
