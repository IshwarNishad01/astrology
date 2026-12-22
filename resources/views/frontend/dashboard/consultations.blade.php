@extends('frontend.layouts.app')

@section('title', 'My Consultations | Veda Vastu Design Studio')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">


@php
    $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
@endphp

    <div class="dashboard-section py-5">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 mb-4">

                    <button class="dashboard-menu-btn d-inline-flex d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar" aria-label="Dashboard Menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="5" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="12" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="19" cy="12" r="2.2" fill="#d6b46d" />
                        </svg>
                        <span>Menu</span>
                    </button>

                    <div class="d-none d-lg-block">
                        @include('frontend.dashboard.sidebar')
                    </div>

                </div>

                <div class="col-lg-9">

                    <div class="dx" id="dxBookings">

                        <section class="dx-head">
                            <div>
                                <p class="dx-eyebrow">My Consultations</p>
                                <h1>Your Bookings</h1>
                                <p>View upcoming sessions, check status and download your reports in one place.</p>
                            </div>
                            <a class="dx-btn" href="{{ $go('appointment') }}"><i class="fa-solid fa-calendar-plus"></i> Book New Consultation</a>
                        </section>

                        @php
                            $statusBucket = function (?string $status): string {
                                return match (strtolower((string) $status)) {
                                    'confirmed', 'upcoming', 'approved' => 'upcoming',
                                    'completed', 'done' => 'completed',
                                    'cancelled', 'canceled', 'rejected' => 'cancelled',
                                    default => 'pending',
                                };
                            };

                            $statusMeta = [
                                'upcoming' => ['chip' => 'ok', 'label' => 'Confirmed'],
                                'pending' => ['chip' => 'wait', 'label' => 'Awaiting confirmation'],
                                'completed' => ['chip' => 'done', 'label' => 'Completed'],
                                'cancelled' => ['chip' => 'no', 'label' => 'Cancelled'],
                            ];

                            $counts = [
                                'all' => $consultations->count(),
                                'upcoming' => $consultations->filter(fn ($b) => $statusBucket($b->booking_status) === 'upcoming')->count(),
                                'pending' => $consultations->filter(fn ($b) => $statusBucket($b->booking_status) === 'pending')->count(),
                                'completed' => $consultations->filter(fn ($b) => $statusBucket($b->booking_status) === 'completed')->count(),
                                'reviewed' => $consultations->filter(fn ($b) => (bool) $b->review)->count(),
                                'cancelled' => $consultations->filter(fn ($b) => $statusBucket($b->booking_status) === 'cancelled')->count(),
                            ];
                        @endphp

                        <div class="dx-filters" role="group" aria-label="Filter consultations">
                            <button type="button" data-f="all" aria-pressed="true">All <span>{{ $counts['all'] }}</span></button>
                            <button type="button" data-f="upcoming" aria-pressed="false">Upcoming <span>{{ $counts['upcoming'] }}</span></button>
                            <button type="button" data-f="pending" aria-pressed="false">Pending <span>{{ $counts['pending'] }}</span></button>
                            <button type="button" data-f="completed" aria-pressed="false">Completed <span>{{ $counts['completed'] }}</span></button>
                            <button type="button" data-f="reviewed" aria-pressed="false">Reviewed <span>{{ $counts['reviewed'] }}</span></button>
                            <button type="button" data-f="cancelled" aria-pressed="false">Cancelled <span>{{ $counts['cancelled'] }}</span></button>
                        </div>

                        <section class="dx-list">
                            @foreach ($consultations as $booking)
                                @php
                                    $bucket = $statusBucket($booking->booking_status);
                                    $chip = $statusMeta[$bucket] ?? $statusMeta['pending'];
                                    $dateObj = $booking->preferred_date ? \Carbon\Carbon::parse($booking->preferred_date) : $booking->created_at;
                                    $displayTz = session('geo.timezone') ?: ($booking->timezone ?: 'Asia/Kolkata');
                                    $displayTime = $booking->preferred_time;
                                    if ($booking->preferred_date && $booking->preferred_time) {
                                        try {
                                            $istDt = \Carbon\Carbon::parse($booking->preferred_date . ' ' . $booking->preferred_time, 'Asia/Kolkata');
                                            $localDt = $istDt->copy()->setTimezone($displayTz);
                                            $dateObj = $localDt;
                                            $displayTime = $localDt->format('h:i A');
                                        } catch (\Throwable $e) {
                                        }
                                    }
                                    $bookingCode = 'VV-' . str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT);
                                    $modeLabel = $booking->location ?: 'Remote';
                                @endphp
                                <article class="dx-book s-{{ $bucket }}" data-s="{{ $bucket }}" data-reviewed="{{ $booking->review ? '1' : '0' }}">
                                    <div class="dx-row">
                                        <div class="dx-date"><b>{{ $dateObj->format('d') }}</b><span>{{ $dateObj->format('M') }}</span></div>
                                        <div class="dx-info">
                                            <h3>{{ $booking->service ?: 'Consultation' }}</h3>
                                            <div class="dx-meta">
                                                <div><i class="fa-regular fa-clock"></i>{{ $dateObj->format('l') }}{{ $displayTime ? ', ' . $displayTime : '' }}</div>
                                                <div><i class="fa-solid fa-video"></i>{{ $modeLabel }}</div>
                                                <div><i class="fa-solid fa-hashtag"></i>{{ $bookingCode }}</div>
                                                @if (!empty($booking->fee_amount) && (float) $booking->fee_amount > 0)
                                                    <div><i class="fa-solid fa-wallet"></i>{{ format_price($booking->fee_amount) }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="dx-side">
                                            <span class="dx-chip {{ $chip['chip'] }}">{{ ucfirst($booking->booking_status ?: $chip['label']) }}</span>
                                            <div class="dx-btns">
                                                <button class="dx-btn ghost sm" type="button" data-more>View details</button>
                                                @php
                                                    $unreadChat = $booking->messages()->where('sender_type', 'admin')->where('is_read', false)->count();
                                                @endphp
                                                <button class="dx-btn sm" type="button" data-chat-open data-chat-id="{{ $booking->id }}" data-chat-title="{{ $booking->service ?: 'Consultation' }}">
                                                    Chat @if($unreadChat > 0)<span style="background:#fff;color:#263B32;border-radius:10px;padding:0 6px;font-size:11px;margin-left:4px;">{{ $unreadChat }}</span>@endif
                                                </button>
                                                @if (!empty($booking->fee_amount) && (float) $booking->fee_amount > 0 && !in_array(strtolower((string) $booking->payment_status), ['paid', 'completed'], true))
                                                    <button type="button" class="dx-btn sm js-pay-consultation" data-order-url="{{ route('dashboard.consultations.create-order', $booking->id) }}" data-verify-url="{{ route('dashboard.consultations.verify-payment', $booking->id) }}">Pay {{ format_price($booking->fee_amount) }}</button>
                                                @endif
                                                @if (strtolower((string) $booking->booking_status) === 'completed')
                                                    @if ($booking->review)
                                                        <button type="button" class="dx-btn sm outline js-open-review" data-readonly="1" data-rating="{{ $booking->review->rating }}" data-comment="{{ $booking->review->comment }}">Reviewed ({{ $booking->review->rating }}★)</button>
                                                    @else
                                                        <button type="button" class="dx-btn sm outline js-open-review" data-review-url="{{ route('dashboard.consultations.review', $booking->id) }}" data-rating="5" data-comment="">Leave a Review</button>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dx-more" hidden>
                                        <div><small>Service</small><span>{{ $booking->service ?: 'Consultation' }}</span></div>
                                        <div><small>Date and time</small><span>{{ $dateObj->format('d M Y') }}{{ $displayTime ? ', ' . $displayTime : '' }}{{ $displayTz ? ' (' . $displayTz . ')' : '' }}</span></div>
                                        <div><small>Mode / Location</small><span>{{ $modeLabel }}</span></div>
                                        <div><small>Booking ID</small><span>{{ $bookingCode }}</span></div>
                                        @if (!empty($booking->fee_amount) && (float) $booking->fee_amount > 0)
                                            <div><small>Consultation Fee</small><span>{{ format_price($booking->fee_amount) }} ({{ ucfirst($booking->payment_status ?: 'pending') }})</span></div>
                                        @endif
                                        @if (!empty($booking->message))
                                            <div class="full"><small>Your note</small><span>{{ $booking->message }}</span></div>
                                        @endif
                                        @if (!empty($booking->admin_notes))
                                            <div class="full"><small>Admin note</small><span>{{ $booking->admin_notes }}</span></div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </section>

                        @if (method_exists($consultations, 'links'))
                            <div class="dx-pagination mt-3">
                                {{ $consultations->links() }}
                            </div>
                        @endif

                        <div class="dx-empty" id="dxEmpty">
                            <i class="fa-regular fa-calendar"></i>
                            <h3>No consultations here</h3>
                            <p>Nothing matches this filter yet.</p>
                            <a class="dx-btn" href="{{ $go('appointment') }}">Book a Consultation</a>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar">
        <div class="offcanvas-header">
            <h5>Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('frontend.dashboard.sidebar')
        </div>
    </div>

<script>
(function () {
    var root = document.getElementById('dxBookings');
    if (!root) return;
    var buttons = root.querySelectorAll('.dx-filters button');
    var cards = root.querySelectorAll('.dx-book');
    var empty = document.getElementById('dxEmpty');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var f = btn.getAttribute('data-f');
            var shown = 0;
            buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
            cards.forEach(function (c) {
                var ok = f === 'all' || (f === 'reviewed' ? c.getAttribute('data-reviewed') === '1' : c.getAttribute('data-s') === f);
                c.hidden = !ok;
                if (ok) shown++;
            });
            empty.classList.toggle('show', shown === 0);
        });
    });

    root.querySelectorAll('[data-more]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var panel = btn.closest('.dx-book').querySelector('.dx-more');
            panel.hidden = !panel.hidden;
            btn.textContent = panel.hidden ? 'View details' : 'Hide details';
        });
    });
})();
</script>

<style>
#dxChatModal .dx-msg-arrow { opacity: 0; transition: opacity 0.15s ease; }
#dxChatModal .dx-msg-wrap:hover .dx-msg-arrow { opacity: 1; }
.dx-pagination nav{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.dx-pagination .pagination{display:flex;list-style:none;padding:0;margin:0;gap:6px;flex-wrap:wrap}
.dx-pagination .page-item .page-link{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:8px;border:1px solid rgba(38,59,50,.22);background:#fffdf8;color:#263B32;font-size:13px;font-weight:600;text-decoration:none;transition:all .15s ease}
.dx-pagination .page-item .page-link:hover{background:#f3efe4;border-color:#263B32;color:#263B32}
.dx-pagination .page-item.active .page-link{background:#263B32;border-color:#263B32;color:#fff}
.dx-pagination .page-item.disabled .page-link{opacity:.45;pointer-events:none;background:#f7f4ec}
.dx-pagination .small,.dx-pagination p{margin:0;font-size:12.5px;color:#5c6b63}
</style>
<div id="dxChatModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.5);align-items:center;justify-content:center;padding:16px;">
    <div style="position:relative;width:100%;max-width:780px;background:#fffdf8;border:1px solid #d8caa9;border-radius:16px;overflow:hidden;box-shadow:0 20px 45px rgba(0,0,0,.2);">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:#263B32;color:#fff;">
            <div>
                <div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;opacity:.8;">Booking Discussion</div>
                <strong id="dxChatTitle" style="font-size:16px;">Consultation Chat</strong>
            </div>
            <button type="button" id="dxChatClose" style="background:none;border:none;color:#fff;font-size:22px;line-height:1;cursor:pointer;">&times;</button>
        </div>
        <div id="dxChatBox" style="height:min(65vh, 500px);overflow-y:auto;padding:18px;background:#F4F0E7;">
            <p style="text-align:center;color:#6b6c66;margin:40px 0;">Loading messages...</p>
        </div>
        <div id="dxChatEditPreview" style="display:none;padding:6px 14px;background:#efe9db;border-top:1px solid #e3d9c3;font-size:12.5px;color:#263B32;align-items:center;justify-content:space-between;">
            <span>Editing message...</span>
            <button type="button" id="dxChatEditCancel" style="background:none;border:none;color:#b42318;cursor:pointer;font-size:12px;">&times; Cancel</button>
        </div>
        <div id="dxChatFilePreview" style="display:none;padding:6px 14px;background:#efe9db;border-top:1px solid #e3d9c3;font-size:12.5px;color:#263B32;align-items:center;justify-content:space-between;">
            <span id="dxChatFileName"></span>
            <button type="button" id="dxChatFileClear" style="background:none;border:none;color:#b42318;cursor:pointer;font-size:12px;">&times; Remove</button>
        </div>
        <div id="dxEmojiPicker" style="display:none;flex-wrap:wrap;gap:6px;padding:12px;background:#fffdf8;border:1px solid #d8caa9;border-radius:14px;box-shadow:0 10px 25px rgba(0,0,0,.15);position:absolute;bottom:70px;left:16px;z-index:20;width:320px;max-height:200px;overflow-y:auto;"></div>
        <form id="dxChatForm" style="display:flex;align-items:flex-end;gap:8px;padding:12px;background:#fffdf8;border-top:1px solid #e3d9c3;">
            <input type="file" id="dxChatFile" style="display:none;" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
            <button type="button" id="dxChatAttachBtn" title="Attach image or document" style="width:36px;height:36px;border-radius:50%;border:1px solid #d8caa9;background:#fff;color:#263B32;cursor:pointer;flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;padding:0;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            </button>
            <button type="button" id="dxEmojiBtn" title="Insert emoji" style="width:36px;height:36px;border-radius:50%;border:1px solid #d8caa9;background:#fff;cursor:pointer;flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;padding:0;font-size:16px;">&#128522;</button>
            <textarea id="dxChatInput" rows="1" placeholder="Write a message or paste link..." maxlength="2000" style="flex:1;min-width:0;padding:9px 14px;border:1px solid #d8caa9;border-radius:18px;font-size:14px;line-height:1.4;resize:none;overflow-y:hidden;max-height:120px;font-family:inherit;scrollbar-width:none;"></textarea>
            <button type="submit" style="width:auto;flex:0 0 auto;background:#263B32;color:#fff;border:none;padding:9px 18px;font-size:13.5px;font-weight:600;border-radius:999px;cursor:pointer;height:38px;">Send</button>
        </form>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('dxChatModal');
    var box = document.getElementById('dxChatBox');
    var titleEl = document.getElementById('dxChatTitle');
    var form = document.getElementById('dxChatForm');
    var input = document.getElementById('dxChatInput');
    var fileInput = document.getElementById('dxChatFile');
    var attachBtn = document.getElementById('dxChatAttachBtn');
    var filePreview = document.getElementById('dxChatFilePreview');
    var fileNameEl = document.getElementById('dxChatFileName');
    var fileClearBtn = document.getElementById('dxChatFileClear');
    var emojiBtn = document.getElementById('dxEmojiBtn');
    var emojiPicker = document.getElementById('dxEmojiPicker');

    var emojis = ['😊','🙏','👍','❤️','🎉','✨','🔥','✅','❌','📄','💰','📅','⏰','🏠','🔮','⭐','💬','👋','🙌','👌'];
    emojiPicker.innerHTML = emojis.map(function (e) {
        return '<button type="button" style="background:none;border:none;font-size:22px;padding:5px;cursor:pointer;line-height:1;">' + e + '</button>';
    }).join('');
    emojiBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        emojiPicker.style.display = emojiPicker.style.display === 'flex' ? 'none' : 'flex';
    });
    document.addEventListener('click', function (e) {
        if (!emojiPicker.contains(e.target) && e.target !== emojiBtn) {
            emojiPicker.style.display = 'none';
        }
    });
    emojiPicker.addEventListener('click', function (e) {
        if (e.target.tagName !== 'BUTTON') return;
        var start = input.selectionStart || input.value.length;
        var end = input.selectionEnd || input.value.length;
        input.value = input.value.slice(0, start) + e.target.textContent + input.value.slice(end);
        input.focus();
        input.dispatchEvent(new Event('input'));
    });
    var closeBtn = document.getElementById('dxChatClose');
    var csrf = "{{ csrf_token() }}";
    var currentId = null;
    var timer = null;
    var cachedMessages = [];
    var editingId = null;
    var editPreview = document.getElementById('dxChatEditPreview');
    var editCancelBtn = document.getElementById('dxChatEditCancel');

    function cancelEdit() {
        editingId = null;
        editPreview.style.display = 'none';
        input.value = '';
        input.style.height = 'auto';
    }
    editCancelBtn.addEventListener('click', cancelEdit);

    function linkify(text, isClient) {
        var escaped = String(text || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        var color = isClient ? '#ffffff' : '#85693a';
        return escaped.replace(/(https?:\/\/[^\s<]+)/g, '<a href="$1" target="_blank" rel="noopener noreferrer" style="color:' + color + ';text-decoration:underline;">$1</a>');
    }

    attachBtn.addEventListener('click', function () { fileInput.click(); });
    fileInput.addEventListener('change', function () {
        if (fileInput.files.length) {
            fileNameEl.textContent = 'Attached: ' + fileInput.files[0].name;
            filePreview.style.display = 'flex';
        }
    });
    fileClearBtn.addEventListener('click', function () {
        fileInput.value = '';
        filePreview.style.display = 'none';
    });

    function render(messages, forceScroll) {
        cachedMessages = messages;
        if (!messages.length) {
            box.innerHTML = '<p style="text-align:center;color:#6b6c66;margin:40px 0;">No messages yet. Say hello to discuss price or details!</p>';
            return;
        }
        var atBottom = forceScroll || (box.scrollTop + box.clientHeight >= box.scrollHeight - 40);
        box.innerHTML = messages.map(function (m) {
            var isClient = m.sender_type === 'client';
            var attachHtml = '';
            if (m.attachment_url) {
                if (m.attachment_type === 'image') {
                    attachHtml = '<a href="' + m.attachment_url + '" target="_blank" rel="noopener" style="display:block;margin-top:6px;"><img src="' + m.attachment_url + '" alt="attachment" style="max-width:210px;max-height:170px;border-radius:10px;object-fit:cover;"></a>';
                } else {
                    attachHtml = '<a href="' + m.attachment_url + '" target="_blank" rel="noopener" style="display:inline-block;margin-top:6px;padding:5px 10px;border-radius:8px;background:' + (isClient ? 'rgba(255,255,255,0.18)' : '#F4F0E7') + ';color:' + (isClient ? '#fff' : '#263B32') + ';font-size:12.5px;text-decoration:none;">&#128196; ' + String(m.attachment_name || 'Document').replace(/</g, '&lt;') + '</a>';
                }
            }
            var msgHtml = m.message ? '<div>' + linkify(m.message, isClient) + '</div>' : '';
            var menuBtn = '';
            if (isClient) {
                var editItem = m.message ? '<button type="button" data-dx-edit="' + m.id + '" style="display:block;width:100%;text-align:left;background:none;border:none;padding:6px 12px;font-size:12.5px;color:#263B32;cursor:pointer;">Edit</button>' : '';
                menuBtn = '<span class="dx-msg-arrow" style="position:absolute;top:4px;right:8px;">' +
                    '<button type="button" data-dx-menu-btn style="background:none;border:none;color:rgba(255,255,255,0.85);font-size:13px;padding:0 2px;cursor:pointer;line-height:1;" title="Options">&#9662;</button>' +
                    '<div data-dx-menu style="display:none;position:absolute;right:0;top:18px;min-width:140px;background:#fffdf8;border:1px solid #d8caa9;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.14);z-index:30;overflow:hidden;">' +
                        editItem +
                        '<button type="button" data-dx-del="' + m.id + '" style="display:block;width:100%;text-align:left;background:none;border:none;padding:6px 12px;font-size:12.5px;color:#b42318;cursor:pointer;">Delete for everyone</button>' +
                    '</div></span>';
            }
            return '<div class="dx-msg-wrap" style="display:flex;flex-direction:column;align-items:' + (isClient ? 'flex-end' : 'flex-start') + ';margin-bottom:10px;">' +
                '<div style="position:relative;max-width:80%;padding:9px ' + (isClient ? '26px' : '14px') + ' 9px 14px;border-radius:' + (isClient ? '18px 18px 4px 18px' : '18px 18px 18px 4px') + ';background:' + (isClient ? '#263B32' : '#ffffff') + ';color:' + (isClient ? '#ffffff' : '#393A36') + ';border:' + (isClient ? 'none' : '1px solid #d8caa9') + ';font-size:14px;white-space:pre-wrap;word-break:break-word;">' +
                menuBtn + msgHtml + attachHtml +
                '</div>' +
                '<small style="font-size:11px;color:#6b6c66;margin-top:3px;">' + (isClient ? 'You' : 'Studio') + ' • ' + m.time + '</small>' +
            '</div>';
        }).join('');
        if (atBottom) box.scrollTop = box.scrollHeight;
    }

    function load(forceScroll) {
        if (!currentId) return;
        fetch('/dashboard/consultations/' + currentId + '/messages', { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { render(d.messages || [], forceScroll); box.style.visibility = 'visible'; })
            .catch(function () { box.style.visibility = 'visible'; });
    }

    function close() {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        currentId = null;
        if (timer) { clearInterval(timer); timer = null; }
    }

    box.addEventListener('click', function (e) {
        var menuBtn = e.target.closest('[data-dx-menu-btn]');
        if (menuBtn) {
            e.stopPropagation();
            var menu = menuBtn.nextElementSibling;
            var isOpen = menu.style.display === 'block';
            box.querySelectorAll('[data-dx-menu]').forEach(function (m) { m.style.display = 'none'; });
            menu.style.display = isOpen ? 'none' : 'block';
            return;
        }
        var editBtn = e.target.closest('[data-dx-edit]');
        if (editBtn && currentId) {
            var eid = editBtn.getAttribute('data-dx-edit');
            var current = cachedMessages.find(function (m) { return String(m.id) === String(eid); });
            if (!current) return;
            editingId = eid;
            input.value = current.message || '';
            input.dispatchEvent(new Event('input'));
            input.focus();
            editPreview.style.display = 'flex';
            box.querySelectorAll('[data-dx-menu]').forEach(function (m) { m.style.display = 'none'; });
            return;
        }
        var btn = e.target.closest('[data-dx-del]');
        if (!btn || !currentId) return;
        if (!confirm('Delete this message for everyone?')) return;
        var id = btn.getAttribute('data-dx-del');
        fetch('/dashboard/consultations/' + currentId + '/messages/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        })
        .then(function (r) { if (r.ok) load(false); });
    });
    document.addEventListener('click', function () {
        box.querySelectorAll('[data-dx-menu]').forEach(function (m) { m.style.display = 'none'; });
    });

    document.querySelectorAll('[data-chat-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentId = btn.getAttribute('data-chat-id');
            titleEl.textContent = btn.getAttribute('data-chat-title') || 'Consultation Chat';
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            box.innerHTML = '';
            box.style.visibility = 'hidden';
            load(true);
            if (timer) clearInterval(timer);
            timer = setInterval(function () { load(false); }, 6000);
        });
    });

    closeBtn.addEventListener('click', close);
    modal.addEventListener('click', function (e) { if (e.target === modal) close(); });

    input.addEventListener('input', function () {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
        input.style.overflowY = input.scrollHeight > 120 ? 'auto' : 'hidden';
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var msg = input.value.trim();
        if (editingId && currentId) {
            if (!msg) return;
            var targetId = editingId;
            input.disabled = true;
            fetch('/dashboard/consultations/' + currentId + '/messages/' + targetId, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ message: msg })
            })
            .then(function (r) { if (r.ok) { cancelEdit(); load(false); } })
            .finally(function () { input.disabled = false; input.focus(); });
            return;
        }
        var hasFile = fileInput.files.length > 0;
        if ((!msg && !hasFile) || !currentId) return;

        var fd = new FormData();
        if (msg) fd.append('message', msg);
        if (hasFile) fd.append('attachment', fileInput.files[0]);

        input.disabled = true;
        fetch('/dashboard/consultations/' + currentId + '/messages', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd
        })
        .then(function (r) { return r.json(); })
        .then(function () { input.value = ''; input.style.height = 'auto'; fileClearBtn.click(); load(true); })
        .finally(function () { input.disabled = false; input.focus(); });
    });
})();
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.querySelectorAll('.js-pay-consultation').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var orderUrl = btn.getAttribute('data-order-url');
        var verifyUrl = btn.getAttribute('data-verify-url');
        var csrf = '{{ csrf_token() }}';
        var origText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Please wait...';

        fetch(orderUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (!res.ok) {
                alert(res.data.message || 'Unable to start payment.');
                btn.disabled = false;
                btn.textContent = origText;
                return;
            }
            var rzp = new Razorpay({
                key: res.data.key,
                amount: res.data.amount,
                currency: res.data.currency || 'INR',
                name: 'Veda Vastu Design',
                description: 'Consultation Fee',
                order_id: res.data.order_id,
                prefill: {
                    name: res.data.name || '',
                    email: res.data.email || '',
                    contact: res.data.phone || ''
                },
                handler: function (response) {
                    fetch(verifyUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(response)
                    })
                    .then(function (vr) { return vr.json().then(function (vd) { return { ok: vr.ok, data: vd }; }); })
                    .then(function (vres) {
                        if (vres.ok && vres.data.ok) {
                            location.reload();
                        } else {
                            alert(vres.data.message || 'Payment verification failed.');
                            btn.disabled = false;
                            btn.textContent = origText;
                        }
                    });
                },
                modal: {
                    ondismiss: function () {
                        btn.disabled = false;
                        btn.textContent = origText;
                    }
                }
            });
            rzp.open();
        })
        .catch(function () {
            alert('Something went wrong. Please try again.');
            btn.disabled = false;
            btn.textContent = origText;
        });
    });
});
</script>

<div id="dxReviewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;max-width:460px;width:100%;padding:24px;box-shadow:0 20px 50px rgba(0,0,0,.25);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;color:#263B32;font-size:18px;">Leave a Review</h3>
            <button type="button" id="dxReviewClose" style="border:0;background:none;font-size:22px;cursor:pointer;color:#666;">&times;</button>
        </div>
        <form id="dxReviewForm" method="POST" action="">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Rating</label>
                <select name="rating" required style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;">
                    <option value="5">5 ★ - Excellent</option>
                    <option value="4">4 ★ - Very Good</option>
                    <option value="3">3 ★ - Good</option>
                    <option value="2">2 ★ - Fair</option>
                    <option value="1">1 ★ - Poor</option>
                </select>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;">Your Feedback</label>
                <textarea name="comment" rows="4" required maxlength="1000" placeholder="Share your experience..." style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;"></textarea>
            </div>
            <button type="submit" class="dx-btn" style="width:100%;color:#fff !important;">Submit Review</button>
        </form>
    </div>
</div>
<script>
(function () {
    var rModal = document.getElementById('dxReviewModal');
    var rForm = document.getElementById('dxReviewForm');
    var rClose = document.getElementById('dxReviewClose');
    if (!rModal || !rForm) return;
    document.querySelectorAll('.js-open-review').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var isReadonly = btn.getAttribute('data-readonly') === '1';
            var ratingEl = rForm.querySelector('[name="rating"]');
            var commentEl = rForm.querySelector('[name="comment"]');
            var submitBtn = rForm.querySelector('button[type="submit"]');
            rForm.setAttribute('action', btn.getAttribute('data-review-url') || '');
            if (ratingEl) {
                ratingEl.value = btn.getAttribute('data-rating') || '5';
                ratingEl.disabled = isReadonly;
            }
            if (commentEl) {
                commentEl.value = btn.getAttribute('data-comment') || '';
                commentEl.readOnly = isReadonly;
            }
            if (submitBtn) submitBtn.style.display = isReadonly ? 'none' : 'block';
            rModal.style.display = 'flex';
        });
    });
    if (rClose) rClose.addEventListener('click', function () { rModal.style.display = 'none'; });
    rModal.addEventListener('click', function (e) { if (e.target === rModal) rModal.style.display = 'none'; });
})();
</script>
@endsection
