{{--
  Unified full-screen task detail panel — Light Theme
  Include once per page: @include('tasks._task_panel')
  Open with JS: tpOpen('local', id)  or  tpOpen('b24', id)
--}}

<style>
@keyframes tpSlideUp   { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
@keyframes tpSlideIn   { from{opacity:0;transform:translateX(40px)} to{opacity:1;transform:translateX(0)} }
@keyframes tpPulse     { 0%,100%{opacity:.35} 50%{opacity:.65} }
#tp-overlay { transition:opacity .25s ease; }
#tp-panel   { transition:transform .28s cubic-bezier(.4,0,.2,1), opacity .25s ease; }
#tp-panel.tp-entering { animation:tpSlideIn .28s cubic-bezier(.4,0,.2,1) both; }
.tp-msg-bubble { animation:tpSlideUp .16s ease; }
.tp-skel { animation:tpPulse 1.4s ease-in-out infinite; background:rgba(0,0,0,.07); border-radius:6px; }
.tp-pill {
    display:inline-flex;align-items:center;gap:5px;padding:5px 14px;border-radius:20px;
    font-size:11.5px;font-weight:600;cursor:pointer;border:1.5px solid transparent;
    transition:all .15s ease;user-select:none;
}
.tp-pill:hover { filter:brightness(.94); }
.tp-pill.active { box-shadow:0 0 0 2px rgba(0,0,0,.18); }
.tp-member-chip {
    display:inline-flex;align-items:center;gap:5px;background:#f1f5f9;
    border:1px solid #e2e8f0;border-radius:20px;padding:3px 8px 3px 3px;
    font-size:11.5px;color:#374151;
}
.tp-member-chip .rm {
    margin-left:3px;color:#9ca3af;cursor:pointer;font-size:10px;transition:color .12s;
}
.tp-member-chip .rm:hover { color:#ef4444; }
.tp-people-dropdown {
    position:absolute;z-index:10;background:#fff;border:1px solid #e2e8f0;
    border-radius:10px;padding:6px;min-width:220px;max-height:220px;overflow-y:auto;
    box-shadow:0 8px 30px rgba(0,0,0,.12);
}
.tp-people-dropdown input {
    width:100%;background:#f8fafc;border:1px solid #e2e8f0;
    border-radius:7px;padding:6px 10px;color:#111827;font-size:12px;outline:none;margin-bottom:5px;
    box-sizing:border-box;
}
.tp-people-dropdown .opt {
    display:flex;align-items:center;gap:8px;padding:6px 8px;border-radius:7px;cursor:pointer;
    transition:background .12s;font-size:12.5px;color:#374151;
}
.tp-people-dropdown .opt:hover { background:#f1f5f9; }
.tp-people-dropdown .opt.selected { color:#0ea5e9; }
/* ── Bitrix-style look ── */
#tp-overlay { inset:0 calc(64px * var(--uz, 1)) 0 0 !important; }              /* keep the user rail visible, like Bitrix */
@media (max-width:1024px){ #tp-overlay { inset:0 !important; } }
#tp-desc-content a, #tp-left-body .tp-card a { color:#2067b0 !important; text-decoration:none !important; }
#tp-desc-content a:hover { text-decoration:underline !important; }
.tp-lnk { color:#2067b0; cursor:pointer; font-size:15px; display:inline-flex; align-items:center; }
.tp-lnk:hover { text-decoration:underline; }
.tp-card { background:#fff; border-radius:12px; margin:0 0 13px; }
.tp-chip { display:inline-flex; align-items:center; gap:8px; height:34px; padding:0 13px; border-radius:9px; font-size:14px; cursor:pointer; white-space:nowrap; transition:background .12s,border-color .12s; background:#fff; border:1px solid #e6e9ec; color:#5f6670; font-family:inherit; }
.tp-chip i { font-size:13px; color:#8a9099; }
.tp-chip:hover { background:#f6f8f9; }
.tp-chip.on { background:#eaf6fd; border-color:#b9e0f5; color:#0a9be0; }
.tp-chip.on i { color:#0a9be0; }
.tp-member-chip { background:transparent !important; border:none !important; padding:2px 12px 2px 0 !important; font-size:15px !important; color:#2d2d2d !important; }
.tp-member-chip .rm { opacity:0; margin-left:6px; }
.tp-member-chip:hover .rm { opacity:1; }
.tp-add { color:#2067b0; font-size:14px; cursor:pointer; display:inline-flex; align-items:center; gap:4px; }
.tp-add:hover { text-decoration:underline; }
.tp-btn { height:38px; padding:0 18px; border-radius:8px; font-size:15px; font-family:inherit; cursor:pointer; display:inline-flex; align-items:center; gap:7px; transition:opacity .15s,background .15s; }
.tp-btn-primary { background:#0075fd; border:none; color:#fff; font-weight:600; padding:0 20px; }
.tp-btn-primary:hover { opacity:.88; }
.tp-btn-ghost { background:#fff; border:1px solid #d8dde1; color:#333; font-weight:500; }
.tp-btn-ghost:hover { background:#f4f6f7; }

.tp-side-btn{width:44px;height:30px;border-radius:15px 0 0 15px;background:#2b8fd6;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0 0 0 4px;font-size:13px;box-shadow:-2px 1px 4px rgba(0,0,0,.2);transition:background .15s;}
.tp-side-btn:hover{background:#1f7dc0;}

/* Phones/tablets: stack the two columns so the 660px detail column fits */
@media (max-width:768px){
    #tp-panel{ left:0 !important; top:46px !important; flex-direction:column !important; overflow-y:auto !important; border-radius:0 !important; }
    #tp-left{ flex:none !important; width:100% !important; height:auto !important; border-right:none !important; border-bottom:1px solid #e5e5e5; }
    #tp-left-body{ overflow:visible !important; }
    #tp-right{ flex:none !important; width:100% !important; min-height:65vh; }
}
</style>

{{-- Full-screen overlay --}}
<div id="tp-overlay"
     style="display:none;opacity:0;position:fixed;inset:0;z-index:3000;background:rgba(15,23,42,.55);backdrop-filter:blur(4px);overflow:hidden;">

    {{-- Side action pills (Bitrix style) — tucked half under the panel edge --}}
    <div id="tp-side-actions" style="position:absolute;left:14px;top:22px;z-index:10;display:flex;flex-direction:column;gap:12px;">
        <button class="tp-side-btn" onclick="tpClose()" title="Close"><i class="fas fa-times"></i></button>
        <button class="tp-side-btn" onclick="tpSideCopyLink()" title="Copy link"><i class="fas fa-link"></i></button>
        <button class="tp-side-btn" onclick="tpSideOpenTab()" title="Open in new tab"><i class="far fa-window-restore"></i></button>
    </div>

    {{-- Two-column panel --}}
    <div id="tp-panel"
         style="position:absolute;top:10px;left:58px;right:0;bottom:0;display:flex;background:#fff;border-radius:14px 14px 0 0;overflow:hidden;box-shadow:0 -4px 40px rgba(0,0,0,.15);">

        {{-- ===== LEFT COLUMN ===== --}}
        <div id="tp-left"
             style="flex:0 0 660px;width:660px;display:flex;flex-direction:column;border-right:none;overflow:hidden;background:#eef2f3;">

            {{-- Left header --}}
            <div id="tp-left-header"
                 style="flex-shrink:0;padding:24px 26px 14px 22px;display:flex;align-items:flex-start;gap:12px;background:#eef2f3;">
                <div style="flex:1;min-width:0;">
                    <div id="tp-source-badge" style="display:none;"></div>
                    <span id="tp-task-id" style="display:none;"></span>
                    <h2 id="tp-title" style="color:#000;font-size:21px;font-weight:500;margin:0;line-height:1.3;word-break:break-word;"></h2>
                </div>
                <div id="tp-header-actions" style="flex-shrink:0;display:flex;gap:4px;margin-top:0;"></div>
            </div>

            {{-- Left scrollable body --}}
            <div id="tp-left-body"
                 style="flex:1;overflow-y:auto;padding:0 22px 8px;scrollbar-width:thin;scrollbar-color:#cfd6da transparent;background:#eef2f3;">
            </div>

            {{-- Bottom action bar --}}
            <div id="tp-left-footer"
                 style="flex-shrink:0;padding:20px 22px;background:#fff;box-shadow:0 -1px 0 #e6e9ec;display:flex;align-items:center;justify-content:space-between;gap:10px;">
            </div>
        </div>

        {{-- ===== RIGHT COLUMN — comments ===== --}}
        <div id="tp-right"
             style="flex:1;min-width:0;display:flex;flex-direction:column;overflow:hidden;background:#5a9e96 url('{{ asset('pattern-chat-teal.svg') }}') center/cover no-repeat;position:relative;">

            {{-- Drag-and-drop overlay (scoped to comments area) --}}
            <div id="tp-drop-overlay"
                 style="display:none;position:absolute;inset:0;z-index:999;background:rgba(248,250,252,.82);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:3px dashed #0ea5e9;pointer-events:none;flex-direction:column;align-items:center;justify-content:center;gap:20px;">
                <div style="width:90px;height:90px;border-radius:50%;background:rgba(14,165,233,.15);border:2px solid rgba(14,165,233,.4);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-cloud-upload-alt" style="font-size:36px;color:#0ea5e9;"></i>
                </div>
                <div style="text-align:center;">
                    <p style="font-size:20px;font-weight:800;color:#0f172a;margin:0 0 8px;letter-spacing:.3px;">Drop files to attach</p>
                    <p style="font-size:13px;color:#475569;margin:0;">Files will be added to your comment</p>
                </div>
            </div>

            {{-- Right header --}}
            <div id="tp-right-header"
                 style="flex-shrink:0;height:63px;padding:0 24px;display:flex;align-items:center;gap:12px;background:#fff;">
                <div style="width:38px;height:38px;border-radius:50%;background:#e8f4fb;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="far fa-comments" style="color:#3a9bd9;font-size:17px;"></i></div>
                <div style="min-width:0;">
                    <div id="tp-chat-title" style="color:#000;font-size:15px;font-weight:500;line-height:1.25;">Task chat</div>
                    <div id="tp-chat-count" onclick="tpToggleMembersPanel()" style="font-size:13px;color:#8b9098;line-height:1.25;margin-top:1px;cursor:pointer;text-decoration:underline;text-decoration-color:transparent;transition:text-decoration-color .15s;" onmouseover="this.style.textDecorationColor='#8b9098'" onmouseout="this.style.textDecorationColor='transparent'"></div>
                </div>
            </div>

            {{-- Members panel (Bitrix-style) — slides in over the chat, click "N members" to open --}}
            <div id="tp-members-panel" style="display:flex;position:absolute;top:0;right:0;bottom:0;width:280px;background:#fff;z-index:60;box-shadow:-4px 0 20px rgba(0,0,0,.12);flex-direction:column;transform:translateX(100%);transition:transform .22s cubic-bezier(.4,0,.2,1);will-change:transform;">
                <div style="flex-shrink:0;height:63px;padding:0 16px;display:flex;align-items:center;gap:12px;border-bottom:1px solid #eef0f2;">
                    <button onclick="tpToggleMembersPanel()" style="background:none;border:none;color:#6b7280;cursor:pointer;font-size:15px;padding:4px;"><i class="fas fa-arrow-left"></i></button>
                    <span id="tp-members-count" style="font-size:15px;font-weight:600;color:#111827;"></span>
                </div>
                <div id="tp-members-list" style="flex:1;overflow-y:auto;padding:8px 0;"></div>
            </div>

            {{-- Messages --}}
            <div id="tp-messages"
                 style="flex:1;overflow-y:auto;padding:14px max(18px,calc((100% - 760px)/2)) 28px;display:flex;flex-direction:column;gap:8px;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.35) transparent;background:transparent;">
            </div>

            {{-- "Viewed by" status — pinned above the composer, not part of the scrolling feed, so
                 it's always visible and updates live as the panel polls, Bitrix-style. --}}
            <div id="tp-seen-status" style="flex-shrink:0;padding:0 max(18px,calc((100% - 900px)/2));"></div>

            {{-- Comment footer --}}
            <div id="tp-comment-footer" style="flex-shrink:0;padding:0 max(18px,calc((100% - 900px)/2)) 18px;background:transparent;">
            </div>
        </div>
    </div>
</div>

{{-- ── Edit task modal (inside overlay z-space) ── --}}
<div id="tp-edit-modal"
     onclick="if(event.target===this)tpEditClose()"
     style="display:none;position:fixed;inset:0;z-index:4500;background:rgba(0,0,0,.45);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div onclick="event.stopPropagation()"
         style="background:#fff;border:1.5px solid #e2e8f0;border-radius:18px;width:100%;max-width:520px;padding:28px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.18);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <h2 style="font-size:15px;font-weight:700;color:#0f172a;margin:0;"><i class="fas fa-pen" style="color:#0ea5e9;margin-right:8px;font-size:13px;"></i>Edit Task</h2>
            <button onclick="tpEditClose()" style="background:#f1f5f9;border:none;border-radius:8px;color:#64748b;cursor:pointer;width:30px;height:30px;display:flex;align-items:center;justify-content:center;transition:background .12s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                <i class="fas fa-times" style="font-size:12px;"></i>
            </button>
        </div>
        <style>
        .tpe-f { width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:9px;padding:9px 12px;font-size:13px;outline:none;box-sizing:border-box;transition:border-color .2s;font-family:inherit; }
        .tpe-f:focus { border-color:#0ea5e9;background:#fff; }
        .tpe-l { display:block;font-size:10.5px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px; }
        </style>
        <div style="margin-bottom:14px;">
            <label class="tpe-l">Title *</label>
            <input id="tpe-title" type="text" class="tpe-f" required>
        </div>
        <div style="margin-bottom:14px;">
            <label class="tpe-l">Description</label>
            <textarea id="tpe-desc" rows="3" class="tpe-f" style="resize:vertical;"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
            <div>
                <label class="tpe-l">Status</label>
                <select id="tpe-status" class="tpe-f">
                    <option value="new">New</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div>
                <label class="tpe-l">Priority</label>
                <select id="tpe-priority" class="tpe-f">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
            <div>
                <label class="tpe-l">Assign To</label>
                <select id="tpe-assigned" class="tpe-f"></select>
            </div>
            <div>
                <label class="tpe-l">Deadline</label>
                <input id="tpe-deadline" type="datetime-local" class="tpe-f">
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:4px;">
            <button type="button" onclick="tpEditClose()" style="flex:1;padding:10px;border:1.5px solid #e2e8f0;background:#f8fafc;color:#64748b;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;transition:background .12s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8fafc'">Cancel</button>
            <button type="button" id="tpe-save-btn" onclick="tpEditSubmit()" style="flex:1;padding:10px;border:none;background:#0ea5e9;color:#fff;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;transition:opacity .15s;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'"><i class="fas fa-save" style="margin-right:6px;font-size:11px;"></i>Save Changes</button>
        </div>
    </div>
</div>

{{-- ── Deadline calendar popup (shared, fixed-positioned) ── --}}
<div id="tp-cal-popup"
     onclick="event.stopPropagation()"
     style="display:none;position:fixed;z-index:5000;background:#fff;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.14);overflow:hidden;">
    <div id="tp-cal-date-view" style="display:flex;">
        <div style="padding:16px 14px;min-width:268px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding:0 2px;">
                <button type="button" onclick="tpCalPrev()" style="width:28px;height:28px;border:none;background:none;cursor:pointer;color:#6b7280;border-radius:6px;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background=''"><i class="fas fa-chevron-left" style="font-size:11px;"></i></button>
                <span id="tp-cal-title" style="font-size:14px;font-weight:700;color:#374151;"></span>
                <button type="button" onclick="tpCalNext()" style="width:28px;height:28px;border:none;background:none;cursor:pointer;color:#6b7280;border-radius:6px;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background=''"><i class="fas fa-chevron-right" style="font-size:11px;"></i></button>
            </div>
            <div style="display:grid;grid-template-columns:repeat(7,36px);text-align:center;margin-bottom:2px;">
                <div style="font-size:11px;font-weight:600;color:#ef4444;padding:3px 0;">Sun</div>
                <div style="font-size:11px;font-weight:600;color:#9ca3af;padding:3px 0;">Mon</div>
                <div style="font-size:11px;font-weight:600;color:#9ca3af;padding:3px 0;">Tue</div>
                <div style="font-size:11px;font-weight:600;color:#9ca3af;padding:3px 0;">Wed</div>
                <div style="font-size:11px;font-weight:600;color:#9ca3af;padding:3px 0;">Thu</div>
                <div style="font-size:11px;font-weight:600;color:#9ca3af;padding:3px 0;">Fri</div>
                <div style="font-size:11px;font-weight:600;color:#ef4444;padding:3px 0;">Sat</div>
            </div>
            <div id="tp-cal-grid" style="display:grid;grid-template-columns:repeat(7,36px);"></div>
            <div id="tp-cal-time-row" style="display:none;margin-top:10px;padding-top:8px;border-top:1px solid #f1f3f5;">
                <div onclick="tpCalShowTime()" style="display:inline-flex;align-items:center;gap:7px;padding:5px 10px;border:1.5px solid #e2e8f0;border-radius:7px;cursor:pointer;transition:all .12s;" onmouseover="this.style.borderColor='#0ea5e9';this.style.background='#f0f9ff'" onmouseout="this.style.borderColor='#e2e8f0';this.style.background=''">
                    <i class="fas fa-clock" style="font-size:12px;color:#0ea5e9;"></i>
                    <span id="tp-cal-time-label" style="font-size:13px;color:#374151;font-weight:500;"></span>
                </div>
            </div>
        </div>
        <div style="width:1px;background:#f1f3f5;align-self:stretch;flex-shrink:0;"></div>
        <div id="tp-cal-quick" style="padding:10px 8px;min-width:192px;display:flex;flex-direction:column;gap:5px;overflow-y:auto;"></div>
    </div>
    <div id="tp-cal-time-view" style="display:none;padding:16px 20px;">
        <div style="display:flex;gap:20px;">
            <div>
                <div style="font-size:11px;font-weight:700;color:#9ca3af;letter-spacing:.06em;margin-bottom:5px;">AM</div>
                <div id="tp-cal-hours-am" style="display:grid;grid-template-columns:repeat(4,38px);gap:3px;"></div>
                <div style="font-size:11px;font-weight:700;color:#9ca3af;letter-spacing:.06em;margin:8px 0 5px;">PM</div>
                <div id="tp-cal-hours-pm" style="display:grid;grid-template-columns:repeat(4,38px);gap:3px;"></div>
            </div>
            <div style="width:1px;background:#f1f3f5;align-self:stretch;flex-shrink:0;"></div>
            <div id="tp-cal-minutes" style="display:grid;grid-template-columns:repeat(2,46px);gap:3px;align-content:start;"></div>
        </div>
    </div>
</div>

<script>
(function(){
const TP_B24_URL        = '{{ url("/api/bitrix-task") }}';
const TP_LOCAL_URL      = '{{ url("/api/local-task") }}';
const TP_TASKS_URL      = '{{ url("/tasks") }}';
const TP_CSRF           = '{{ csrf_token() }}';
if (typeof window.ME_LOCAL_ID === 'undefined') { window.ME_LOCAL_ID = {{ auth()->id() }}; }
window.TP_IS_ADMIN = {{ auth()->user()->isSuperAdmin() ? 'true' : 'false' }};
const ME_B24_ID         = {{ (int) env('BITRIX_USER_ID', 155) }};

/* ─── helpers ──────────────────────────────────────────── */
const $  = id => document.getElementById(id);
const esc = s => String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
// Only http(s) and same-site links; anything else (javascript:, data:) becomes '#'
const safeUrl = u => /^(https?:\/\/|\/(?!\/))/i.test(String(u||'').trim()) ? String(u).trim() : '#';
// [url] BBCode → link; href/label arrive already HTML-escaped from the text pipeline
const bbLink = (href, label) => safeUrl(href) === '#' ? label
    : `<a href="${href}" target="_blank" rel="noopener" style="color:#0ea5e9;text-decoration:underline;">${label}</a>`;

const uAvatar = (u, size=34) => {
    if (!u) return '';
    const initials = (u.name||'?').charAt(0).toUpperCase();
    const src = u.icon || u.avatar_url || u.avatar || null;
    const colors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'];
    const bg = colors[(u.name||'').charCodeAt(0) % colors.length];
    return src
        ? `<img src="${src}" style="width:${size}px;height:${size}px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e9ecef;" title="${esc(u.name)}" alt="">`
        : `<div style="width:${size}px;height:${size}px;border-radius:50%;background:${bg};display:flex;align-items:center;justify-content:center;font-size:${Math.round(size*.38)}px;font-weight:700;color:#fff;flex-shrink:0;border:2px solid #e9ecef;" title="${esc(u.name)}">${initials}</div>`;
};

const diskFileUrl = id => `/api/disk-file/${id}`;

/* ── description text (strips [img]/[file], renders [disk file] inline) ── */
const parseDescText = raw => {
    const processText = t => {
        const s = t
            .replace(/\[img\][\s\S]*?\[\/img\]/g,'')
            .replace(/\[file name="[^"]*"\][\s\S]*?\[\/file\]/g,'');
        if (!s.trim()) return '';
        return s
            .replace(/&amp;/gi,'&').replace(/&lt;/gi,'<').replace(/&gt;/gi,'>').replace(/&nbsp;/gi,' ').replace(/&quot;/gi,'"')
            .replace(/<br\s*\/?>/gi,'\n')
            .replace(/<[^>]+>/g,'')
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;')
            .replace(/\[b\]([\s\S]*?)\[\/b\]/gi,'<strong>$1</strong>')
            .replace(/\[i\]([\s\S]*?)\[\/i\]/gi,'<em>$1</em>')
            .replace(/\[USER=\d+\]([^\[]*)\[\/USER\]/g,'<span style="color:#1a73e8;font-weight:600;">$1</span>')
            .replace(/\[TIMESTAMP=(\d+)\s+FORMAT=[^\]]*\]/g,(_,ts)=>{
                const d=new Date(parseInt(ts)*1000);
                return '<span style="font-weight:700;">'+d.toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'})+'</span>';
            })
            .replace(/\[url=([^\]]+)\]([^\[]*)\[\/url\]/gi,(_,href,label)=>bbLink(href,label))
            .replace(/\[url\](.*?)\[\/url\]/gi,(_,href)=>bbLink(href,href))
            .replace(/\[\/?\w[^\]]*\]/g,'')
            .replace(/(?<!href=")(https?:\/\/[^\s<>"'[\]]+)/g,'<a href="$1" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;text-decoration:underline;word-break:break-all;">$1</a>')
            .replace(/\n/g,'<br>');
    };
    // Split on [disk file id=n{id}...] and render inline images
    const inlineUrls = [];
    String(raw||'').replace(/\[img\]([\s\S]*?)\[\/img\]/g, (m, u) => { inlineUrls.push(u.trim()); return m; });
    const inlineKey = inlineUrls.length && window.registerGallery ? window.registerGallery(inlineUrls) : null;
    let inlineIdx = 0;
    const parts = (raw||'').split(/(\[disk\s+file\s+id=n\d+[^\]]*\]|\[img\][\s\S]*?\[\/img\])/gi);
    return parts.map(p => {
        const im = p.match(/^\[img\]([\s\S]*?)\[\/img\]$/i);
        if (im) {
            const u = im[1].trim(), n = inlineIdx++;
            const click = inlineKey !== null ? `imgLightbox(${inlineKey},${n})` : `imgLightbox(${esc(JSON.stringify(u))},0)`;
            return `<div style="margin:8px 0;"><img src="${esc(safeUrl(u))}" loading="lazy" style="max-width:100%;max-height:400px;object-fit:contain;border-radius:8px;cursor:zoom-in;" onclick="${click}"></div>`;
        }
        const dm = p.match(/^\[disk\s+file\s+id=n(\d+)[^\]]*\]$/i);
        if (dm) {
            const url = diskFileUrl(dm[1]);
            return `<div style="margin:8px 0;"><img src="${url}" loading="lazy" style="max-width:100%;max-height:400px;object-fit:contain;border-radius:8px;cursor:zoom-in;" onclick="imgLightbox('${url}',0)"></div>`;
        }
        return processText(p);
    }).join('');
};

/* A click on an image in the Files list opens the viewer on that image, with the task's other images one arrow away. */
window.tpFileClick = function (ev, galleryKey, index) {
    if (ev && (ev.ctrlKey || ev.metaKey || ev.shiftKey || ev.altKey || ev.button === 1)) return true;   // "open in new tab" as usual
    if (!window.imgLightbox) return true;
    imgLightbox(galleryKey, index);
    return false;
};

/* ── attachment cards from [img]/[file]/[disk file] tags ── */
const parseDescAttachments = raw => {
    const atts = [];
    const re = /\[disk\s+file\s+id=n(\d+)[^\]]*\]|\[img\]([\s\S]*?)\[\/img\]|\[file name="([^"]*)"\]([\s\S]*?)\[\/file\]/gi;
    let m;
    while ((m = re.exec(raw||'')) !== null) {
        if (m[1] !== undefined)      atts.push({ type:'img',  url: diskFileUrl(m[1]), isDisk:true });
        else if (m[2] !== undefined) { /* [img] markers are drawn in the description text itself, at their place */ }
        else if (/\.(jpe?g|png|gif|webp|bmp|svg)(\?|#|$)/i.test((m[4]||'').trim())) atts.push({ type:'img', url: m[4].trim() });   // a picture kept as an attachment
        else                         atts.push({ type:'file', name: m[3], url: m[4].trim() });
    }
    if (!atts.length) return '';

    const fileColor = ext => {
        const map={doc:'#2b579a',docx:'#2b579a',xls:'#217346',xlsx:'#217346',pdf:'#e53e3e',zip:'#d97706',rar:'#d97706',txt:'#6b7280',csv:'#6b7280',ppt:'#d24726',pptx:'#d24726'};
        return {color: map[ext]||'#6b7280', label:(ext||'file').toUpperCase().slice(0,5)};
    };

    const descImgUrls = atts.filter(a => a.type === 'img').map(a => a.url);
    const descGalKey = descImgUrls.length > 1 && window.registerGallery ? window.registerGallery(descImgUrls) : null;
    let descImgIdx = 0;
    const cards = atts.map(a => {
        if (a.type === 'img') {
            const urlEsc = a.url.replace(/"/g,'&quot;');
            const _di = descImgIdx++;
            const fn = descGalKey !== null ? `imgLightbox(${descGalKey},${_di})` : `imgLightbox('${a.url.replace(/\\/g,'\\\\').replace(/'/g,"\\'")}',0)`;
            const imgName = decodeURIComponent(a.url.split('/').pop().split('?')[0]);
            const shortImg = imgName.length > 16 ? imgName.slice(0,13)+'…' : imgName;
            return `<div onclick="${fn}" style="width:110px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;padding:6px 6px 8px;display:inline-flex;flex-direction:column;align-items:center;gap:6px;flex-shrink:0;cursor:zoom-in;transition:box-shadow .12s;" onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow='none'">
                <img src="${urlEsc}" style="width:98px;height:74px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;" loading="lazy">
                <span title="${imgName.replace(/"/g,'&quot;')}" style="font-size:10.5px;color:#374151;text-align:center;line-height:1.35;width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${shortImg}</span>
            </div>`;
        }
        const ext = (a.name.split('.').pop()||'').toLowerCase();
        const fs = fileColor(ext);
        const short = a.name.length > 16 ? a.name.slice(0,13)+'…' : a.name;
        return `<a href="${a.url.replace(/"/g,'&quot;')}"${window.fileLinkAttrs?fileLinkAttrs(a.url,a.name):' target="_blank" rel="noopener"'}
            style="width:110px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;padding:12px 8px 8px;display:inline-flex;flex-direction:column;align-items:center;gap:6px;flex-shrink:0;text-decoration:none;transition:box-shadow .12s;"
            onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow='none'">
            <div style="width:52px;height:62px;flex-shrink:0;">
                <svg viewBox="0 0 52 62" style="width:52px;height:62px;" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4,0 L36,0 L52,16 L52,58 Q52,62 48,62 L4,62 Q0,62 0,58 L0,4 Q0,0 4,0 Z" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.5"/>
                    <path d="M36,0 L36,16 L52,16 Z" fill="#e2e8f0"/>
                    <rect x="6" y="32" width="40" height="20" rx="3" fill="${fs.color}"/>
                    <text x="26" y="46" text-anchor="middle" fill="#fff" font-size="9" font-weight="700" font-family="sans-serif">${fs.label}</text>
                </svg>
            </div>
            <span title="${esc(a.name)}" style="font-size:10.5px;color:#374151;text-align:center;line-height:1.35;width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(short)}</span>
        </a>`;
    }).join('');

    // two or more uploaded files named in the description: one "Download all" zip, same as the comments have
    const dlAll = window.MsgUX && MsgUX.dlAllHtml ? MsgUX.dlAllHtml(raw) : '';
    const dlAllLink = dlAll ? `<span style="margin-left:auto;text-transform:none;letter-spacing:0;font-weight:500;font-size:13px;">${dlAll.replace('margin-top:6px;','margin-top:0;')}</span>` : '';
    return sec(`${sLabel('fa-paperclip','Files'+dlAllLink)}<div style="display:flex;flex-wrap:wrap;gap:8px;">${cards}</div>`);
};

const parseMsg = txt => {
    const parts = (txt||'').split(/(\[disk\s+file\s+id=n\d+[^\]]*\]|\[img\].*?\[\/img\]|\[file name="[^"]*"\].*?\[\/file\])/gi);
    const allImgs = [];
    parts.forEach(p => {
        const dm = p.match(/^\[disk\s+file\s+id=n(\d+)[^\]]*\]$/i);
        const im = p.match(/^\[img\](.*?)\[\/img\]$/);
        if (dm) allImgs.push(diskFileUrl(dm[1]));
        else if (im) allImgs.push(im[1]);
    });
    const galKey = allImgs.length > 1 && window.registerGallery ? window.registerGallery(allImgs) : null;
    let imgIdx = 0;
    return parts.map(part => {
        const diskM = part.match(/^\[disk\s+file\s+id=n(\d+)[^\]]*\]$/i);
        const imgM  = part.match(/^\[img\](.*?)\[\/img\]$/);
        const fileM = part.match(/^\[file name="([^"]*)"\](.*?)\[\/file\]$/);
        // several photos in one comment → a single Bitrix-style mosaic
        if (allImgs.length > 1 && (diskM || imgM)) { const _ci = imgIdx++; return _ci === 0 && window.msgImgMosaic ? window.msgImgMosaic(allImgs, galKey) : ''; }
        if (allImgs.length > 1 && !fileM && !part.trim()) return '';
        if (diskM) {
            const url = diskFileUrl(diskM[1]);
            const fn = `imgLightbox('${url}',0)`;
            return `<img src="${url}" style="max-width:280px;max-height:220px;object-fit:cover;border-radius:8px;display:block;margin:4px 0;cursor:zoom-in;transition:opacity .15s;" loading="lazy" onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'" onclick="${fn}">`;
        }
        if (imgM) {
            const ci = imgIdx++;
            const url = imgM[1].replace(/"/g,'&quot;');
            // JSON.stringify keeps quotes inside a JS string; esc keeps it inside the onclick attribute
            const fn = galKey !== null ? `imgLightbox(${galKey},${ci})` : `imgLightbox(${esc(JSON.stringify(imgM[1]))},0)`;
            return `<img src="${url}" style="max-width:280px;max-height:220px;object-fit:cover;border-radius:8px;display:block;margin:4px 0;cursor:zoom-in;transition:opacity .15s;" loading="lazy" onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'" onclick="${fn}">`;
        }
        if (fileM) {
            const _fn = fileM[1], _url = fileM[2];
            const _ext = (_fn.split('.').pop()||'').toLowerCase();
            const _ic = {pdf:['fa-file-pdf','#ef4444'],doc:['fa-file-word','#2563eb'],docx:['fa-file-word','#2563eb'],xls:['fa-file-excel','#16a34a'],xlsx:['fa-file-excel','#16a34a'],ppt:['fa-file-powerpoint','#ea580c'],pptx:['fa-file-powerpoint','#ea580c'],zip:['fa-file-archive','#ca8a04'],rar:['fa-file-archive','#ca8a04'],txt:['fa-file-alt','#64748b']};
            const [_ico, _bg] = _ic[_ext] || ['fa-file','#0ea5e9'];
            const _safe = _fn.replace(/</g,'&lt;').replace(/>/g,'&gt;');
            return `<a href="${esc(safeUrl(_url))}"${window.fileLinkAttrs?fileLinkAttrs(_url,_fn):' target="_blank" rel="noopener"'} style="display:flex;align-items:center;gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;text-decoration:none;margin:4px 0;min-width:190px;max-width:280px;">
                <div style="width:40px;height:40px;border-radius:8px;background:${_bg};display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas ${_ico}" style="color:#fff;font-size:18px;"></i></div>
                <div style="min-width:0;flex:1;overflow:hidden;"><p style="font-size:12.5px;font-weight:600;color:#1e293b;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${_safe}</p><p style="font-size:10.5px;color:#94a3b8;margin:2px 0 0;letter-spacing:.4px;">${_ext.toUpperCase()}</p></div>
                <i class="fas fa-download" style="color:#94a3b8;font-size:11px;flex-shrink:0;"></i>
            </a>`;
        }
        const plain = part
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;')
            .replace(/\[b\]([\s\S]*?)\[\/b\]/gi,'<strong>$1</strong>')
            .replace(/\[i\]([\s\S]*?)\[\/i\]/gi,'<em>$1</em>')
            .replace(/\[USER=\d+\]([^\[]*)\[\/USER\]/g,'<span style="color:#1a73e8;font-weight:600;">$1</span>')
            .replace(/\[TIMESTAMP=(\d+)\s+FORMAT=[^\]]*\]/g,(_,ts)=>{
                const d=new Date(parseInt(ts)*1000);
                return '<span style="font-weight:700;">'+d.toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'})+'</span>';
            })
            .replace(/\[url=([^\]]+)\]([^\[]*)\[\/url\]/gi,(_,href,label)=>bbLink(href,label))
            .replace(/\[url\](.*?)\[\/url\]/gi,(_,href)=>bbLink(href,href))
            .replace(/\[\/?\w[^\]]*\]/g,'')
            .replace(/(?<!href=")(https?:\/\/[^\s<>"'[\]]+)/g,'<a href="$1" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;text-decoration:underline;word-break:break-all;">$1</a>')
            .replace(/\n/g,'<br>');
        // Highlight "@Full Name" typed via our own @mention autocomplete (Bitrix's own [USER=] mentions
        // are already coloured above — this covers the ones people type in the desk itself).
        return window.MsgUX ? MsgUX.highlightMentions(plain) : plain;
    }).join('');
};

// Deadlines/timestamps are stored canonically in the app's own zone (Asia/Karachi) but rendered
// in the VIEWING user's own chosen timezone (profile → Time zone), so "6pm" always means the same
// instant to everyone even though it shows as a different clock time per viewer.
// (This file's script runs in its own scope, separate from layouts/app.blade.php's, so it needs
// its own copy of this rather than sharing one declared there.)
if (typeof window.APP_TZ === 'undefined') { window.APP_TZ = @json(auth()->user()?->viewTz() ?? config('app.timezone')); }

// Turn a server value into a real instant. Values WITHOUT a timezone ("2026-09-24 18:00:00",
// "2026-09-24T18:00:00" — how deadlines are stored and written to the activity log) are
// Asia/Karachi wall-clock times, NOT the viewer's device time; parsing them with a bare
// new Date() shifts them by (Karachi offset − viewer offset). Karachi is a fixed UTC+5 (no DST).
const parseAppDate = v => {
    if(!v) return null;
    if(v instanceof Date) return isNaN(v) ? null : v;
    let s=String(v).trim();
    if(/^\d{4}-\d{2}-\d{2}$/.test(s)) s+='T00:00:00';
    if(!/(Z|[+-]\d{2}:?\d{2})$/i.test(s)) s=s.replace(' ','T')+'+05:00';
    const d=new Date(s);
    return isNaN(d)?null:d;
};
// Y/M/D/H/Min of an instant as seen in the app timezone.
const karachiParts = d => {
    const o={}; new Intl.DateTimeFormat('en-GB',{timeZone:APP_TZ,year:'numeric',month:'numeric',day:'numeric',hour:'numeric',minute:'numeric',hourCycle:'h23'})
        .formatToParts(d).forEach(p=>{ if(p.type!=='literal') o[p.type]=parseInt(p.value,10); });
    return {y:o.year,m:o.month,d:o.day,h:o.hour%24,min:o.minute};
};
// "Today" in the app timezone, as a local-midnight Date used only as a calendar-date carrier.
const karachiToday = () => { const p=karachiParts(new Date()); return new Date(p.y,p.m-1,p.d); };

const fmtDate  = v => { const d=parseAppDate(v); return d ? d.toLocaleDateString('en-GB',{weekday:'short',day:'numeric',month:'short',year:'numeric',timeZone:APP_TZ}) : '—'; };
const fmtTime  = v => { const d=parseAppDate(v); return d ? d.toLocaleTimeString('en-GB',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ}) : ''; };
const fmtShort = v => { const d=parseAppDate(v); return d ? d.toLocaleString('en-GB',{day:'numeric',month:'short',hour:'2-digit',minute:'2-digit',timeZone:APP_TZ}) : ''; };
// Feed/comment timestamps and day dividers — always in the app timezone so every viewer sees the same time.
const ampm = str => str.replace(/[\s\u202f]*(AM|PM)$/i,(m,a)=>' '+a.toLowerCase());
const fmtTimeOnly = v => { const d=parseAppDate(v); return d ? ampm(d.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ})) : ''; };
// Bitrix style: "September 25 10:00 pm" (year only when it isn't the current one)
const fmtB24 = v => { const d=parseAppDate(v); if(!d) return ''; const y=karachiParts(d).y, ny=karachiParts(new Date()).y;
    return d.toLocaleDateString('en-US',{month:'long',day:'numeric',timeZone:APP_TZ})+(y!==ny?', '+y:'')+' '+fmtTimeOnly(d); };
// Bitrix system-card style: "9/25/2026 10:00 pm"
const fmtB24Short = v => { const d=parseAppDate(v); if(!d) return ''; return d.toLocaleDateString('en-US',{month:'numeric',day:'numeric',year:'numeric',timeZone:APP_TZ})+' '+fmtTimeOnly(d); };
const chatDayKey  = v => { const d=parseAppDate(v); return d ? d.toLocaleDateString('en-CA',{timeZone:APP_TZ}) : ''; };
const chatDayLabel = v => {
    const d=parseAppDate(v); if(!d) return '';
    const key=chatDayKey(d);
    if(key===chatDayKey(new Date())) return 'today';
    if(key===chatDayKey(new Date(Date.now()-86400000))) return 'yesterday';
    return d.toLocaleDateString('en-GB',{day:'numeric',month:'long',year:'numeric',timeZone:APP_TZ});
};
const chatDivider = iso => `<div style="display:flex;align-items:center;justify-content:center;margin:12px 0 8px;"><span style="background:#538b7f;color:#fff;font-size:13px;font-weight:600;padding:3px 14px;border-radius:12px;">${chatDayLabel(iso)}</span></div>`;

// "today 7:27 pm" / "yesterday 10:05 pm" / "Sep 22 2:39 am" — Bitrix's own "Viewed by" style.
const fmtViewedAt = iso => {
    const d = parseAppDate(iso); if (!d) return '';
    const label = chatDayLabel(iso);
    const day = (label === 'today' || label === 'yesterday') ? label : d.toLocaleDateString('en-US', {month: 'short', day: 'numeric', timeZone: APP_TZ});
    return day + ' ' + fmtTimeOnly(iso);
};

const tpRxnBadge = (reactions, myReactions, msgId) => {
    if (!msgId || !window.MsgUX) return '';
    const pills = MsgUX.pills(reactions, ME_LOCAL_ID, 'tpLikeClick', msgId);
    return `<div id="tp-rxn-${msgId}" style="${pills ? 'display:flex;flex-wrap:wrap;gap:4px;margin-top:4px;' : 'min-height:0;'}">${pills}</div>`;
};

/* build a chat bubble — isMine = right green, else left white */
const chatBubble = ({isMine, name, nameColor, text, time, showName=true, isSystem=false, files=[], raw='', msgId=null, reactions=null, myReactions=null, parentPreview=null, parentId=null, createdTs=0, editedAt=null}) => {
    if(isSystem) return `
        <div style="display:flex;justify-content:center;margin:5px 0;">
            <div style="max-width:90%;text-align:center;line-height:1.45;background:rgba(255,255,255,.34);border-radius:10px;padding:6px 14px;">
                <span style="color:#1d2f2b;font-size:14.5px;">${text}</span>
                <span style="color:rgba(0,0,0,.4);font-size:12px;margin-left:8px;white-space:nowrap;">${time}</span>
            </div>
        </div>`;
    const bg   = isMine ? '#d7f5c9' : '#ffffff';
    const br   = isMine ? '14px 4px 14px 14px'     : '4px 14px 14px 14px';
    const tc   = isMine ? '#173a20' : '#1e293b';
    const timec= isMine ? '#5a8a6a' : '#94a3b8';
    const tick = isMine ? '<i class="fas fa-check-double" style="font-size:8px;color:#5a8a6a;margin-left:3px;"></i>' : '';
    const nameHtml = (!isMine && showName && name) ? `<div style="color:${nameColor||'#0ea5e9'};font-size:14.5px;font-weight:700;margin-bottom:3px;">${esc(name)}</div>` : '';
    const fileIcons = {pdf:'fa-file-pdf',doc:'fa-file-word',docx:'fa-file-word',xls:'fa-file-excel',xlsx:'fa-file-excel',ppt:'fa-file-powerpoint',pptx:'fa-file-powerpoint',zip:'fa-file-zipper',rar:'fa-file-zipper',mp4:'fa-file-video',mov:'fa-file-video',mp3:'fa-file-audio'};
    const imgExts = new Set(['jpg','jpeg','png','gif','webp','svg','bmp']);
    const filesHtml = (files||[]).length ? `<div style="display:flex;flex-direction:column;gap:6px;margin-top:6px;">${(files||[]).map(f=>{
        const ext=(f.name||'').split('.').pop().toLowerCase();
        const url=f.downloadUrl||'#';
        if(imgExts.has(ext)){
            return`<a href="${url}" target="_blank" rel="noopener" style="display:block;border-radius:10px;overflow:hidden;max-width:260px;line-height:0;">
                <img src="${url}" alt="${esc(f.name)}" loading="lazy" style="width:100%;max-height:220px;object-fit:cover;border-radius:10px;display:block;cursor:zoom-in;" onerror="this.parentElement.innerHTML='<span style=&quot;display:flex;align-items:center;gap:7px;padding:6px 9px;background:rgba(0,0,0,0.06);border-radius:7px;&quot;><i class=&quot;fas fa-file-image&quot; style=&quot;color:#0ea5e9;font-size:13px;&quot;></i><span style=&quot;color:${tc};font-size:11.5px;&quot;>${esc(f.name)}</span></span>';">
            </a>`;
        }
        const ic=fileIcons[ext]||'fa-file';
        const fclr={pdf:'#ef4444',doc:'#2563eb',docx:'#2563eb',xls:'#16a34a',xlsx:'#16a34a',ppt:'#ea580c',pptx:'#ea580c',zip:'#ca8a04',rar:'#ca8a04'}[ext]||'#6b7280';
        const fbg={pdf:'rgba(239,68,68,.12)',doc:'rgba(37,99,235,.1)',docx:'rgba(37,99,235,.1)',xls:'rgba(22,163,74,.1)',xlsx:'rgba(22,163,74,.1)',ppt:'rgba(234,88,12,.1)',pptx:'rgba(234,88,12,.1)',zip:'rgba(202,138,4,.1)',rar:'rgba(202,138,4,.1)'}[ext]||'rgba(107,114,128,.1)';
        const fsz=f.size?(f.size>=1048576?(f.size/1048576).toFixed(1)+' MB':Math.round(f.size/1024)+' KB'):'';
        return`<a href="${window.fileViewHref?fileViewHref(url):url}"${window.fileLinkAttrs?fileLinkAttrs(url,f.name):' target="_blank" rel="noopener"'} style="display:flex;align-items:center;gap:10px;padding:8px 11px;background:rgba(255,255,255,0.75);border:1px solid rgba(0,0,0,0.09);border-radius:10px;text-decoration:none;min-width:180px;max-width:280px;"><div style="width:38px;height:46px;background:${fbg};border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas ${ic}" style="color:${fclr};font-size:19px;"></i></div><div style="flex:1;overflow:hidden;"><div style="color:${tc};font-size:12px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(f.name)}</div>${fsz?`<div style="color:${timec};font-size:10px;margin-top:2px;">${fsz}</div>`:''}</div><i class="fas fa-download" style="color:#94a3b8;font-size:10px;flex-shrink:0;"></i></a>`;
    }).join('')}</div>` : '';
    const parentClick = parentId ? ` onclick="jumpToMsg(${parentId})"` : '';
    const parentCursor = parentId ? 'cursor:pointer;' : '';
    const parentHtml = parentPreview ? `<div${parentClick} style="${parentCursor}background:rgba(0,0,0,.05);border-left:3px solid ${isMine?'#5a8a6a':'#94a3b8'};border-radius:6px;padding:5px 9px;margin-bottom:6px;overflow:hidden;">
        <div style="font-size:11.5px;font-weight:700;color:${isMine?'#2f6a3f':'#475569'};">${esc(parentPreview.author||'')}</div>
        <div style="font-size:12.5px;color:${tc};opacity:.75;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(parentPreview.text||'')}</div>
    </div>` : '';
    const actions = msgId ? `<div class="chat-msg-actions">
        <button class="chat-action-btn like" onclick="MsgUX.pick(event,this,'tp',${msgId})" title="React"><i class="far fa-thumbs-up"></i></button>
        <button class="chat-action-btn" onclick="tpCommentCtx(event,this,${msgId},${isMine?'true':'false'},${createdTs||0})" title="More"><i class="fas fa-ellipsis"></i></button>
    </div>` : '';
    const editedHtml = editedAt ? `<span style="font-size:11px;color:${timec};font-style:italic;margin-right:4px;">edited</span>` : '';
    const bubbleInner = `
            <div class="chat-bubble-bg" style="max-width:78%;background:${bg};border:1px solid ${isMine?'#c3ebb4':'#e8ebef'};border-radius:${br};padding:8px 12px 6px;box-shadow:0 1px 2px rgba(0,0,0,.06);">
                ${nameHtml}
                ${parentHtml}
                ${text ? `<div data-raw="${esc(raw)}" style="color:${tc};font-size:15.5px;line-height:1.5;word-break:break-word;">${text}</div>` : ''}
                ${filesHtml}
                ${window.MsgUX ? (MsgUX.dlAllFiles(files) || MsgUX.dlAllHtml(raw)) : ''}
                ${tpRxnBadge(reactions, myReactions, msgId)}
                <div style="text-align:right;margin-top:3px;">
                    ${editedHtml}<span style="color:${timec};font-size:11.5px;">${time}${tick}</span>
                </div>
            </div>`;
    return `
        <div class="chat-msg-outer" data-msg-id="${msgId||''}" data-author="${esc(isMine?'You':(name||'Someone'))}" style="display:flex;justify-content:${isMine?'flex-end':'flex-start'};align-items:center;gap:4px;margin-bottom:2px;">
            ${isMine?actions:''}${bubbleInner}${isMine?'':actions}
        </div>`;
};
// Value for <input type="datetime-local"> — the deadline as an app-timezone (Karachi) wall time,
// so the edit form doesn't show (and re-save!) a deadline shifted by the viewer's device timezone.
const fmtLocal = v => { const d=parseAppDate(v); if(!d) return ''; const p=karachiParts(d), z=n=>String(n).padStart(2,'0'); return p.y+'-'+z(p.m)+'-'+z(p.d)+'T'+z(p.h)+':'+z(p.min); };

const sLabel = (icon,text) =>
    `<p style="color:#9ca3af;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin:0 0 10px;display:flex;align-items:center;gap:6px;"><i class="fas ${icon}" style="color:#0ea5e9;font-size:9px;"></i>${text}</p>`;

const sec = html =>
    `<div style="padding:16px 0;border-bottom:1px solid #f1f3f5;">${html}</div>`;

/* ─── skeleton ─────────────────────────────────────────── */
function tpSkeleton() {
    const mp = document.getElementById('tp-members-panel'); if (mp) mp.style.transform = 'translateX(100%)';
    const tpr = document.getElementById('tp-right'); if (tpr) tpr.style.paddingRight = '';
    $('tp-title').textContent=''; $('tp-task-id').textContent=''; $('tp-source-badge').innerHTML='';
    $('tp-left-body').innerHTML=[60,100,45,80,70,55].map(w=>
        `<div style="padding:16px 0;border-bottom:1px solid #f1f3f5;display:flex;flex-direction:column;gap:8px;">
            <div class="tp-skel" style="height:9px;width:${w}px;"></div>
            <div class="tp-skel" style="height:14px;width:90%;"></div>
        </div>`).join('');
    $('tp-messages').innerHTML=[1,2,3].map(()=>
        `<div style="display:flex;gap:9px;align-items:flex-start;">
            <div class="tp-skel" style="width:32px;height:32px;border-radius:50%;flex-shrink:0;"></div>
            <div style="flex:1;display:flex;flex-direction:column;gap:5px;">
                <div class="tp-skel" style="height:10px;width:70px;"></div>
                <div class="tp-skel" style="height:13px;width:100%;"></div>
                <div class="tp-skel" style="height:13px;width:65%;"></div>
            </div>
        </div>`).join('');
    $('tp-comment-footer').innerHTML='';
}

/* ─── open / close ─────────────────────────────────────── */
let _currentTaskId=null, _currentTaskType=null;

window.tpOpen = function(type, id) {
    _currentTaskId=id; _currentTaskType=type;
    const ov=$('tp-overlay');
    ov.style.display='flex'; void ov.offsetWidth; ov.style.opacity='1';
    const panel=$('tp-panel');
    panel.classList.add('tp-entering');
    setTimeout(()=>panel.classList.remove('tp-entering'),300);
    document.body.style.overflow='hidden';

    // Show whatever we last saw for this task instantly instead of a blank skeleton — a fresh
    // copy is still fetched right away below and swapped in silently if anything actually
    // changed, so this never shows stale data for more than a moment.
    window._tpCache = window._tpCache || {};
    const cacheKey = type + ':' + id;
    // in memory, else what this browser saw last time. Only a real task counts: an error reply that got stored once must never be drawn
    let cached = window._tpCache[cacheKey] || LocalCache.get('task', cacheKey);
    if (cached && !cached.task) { cached = null; delete window._tpCache[cacheKey]; LocalCache.set('task', cacheKey, null); }
    if (cached) { if (type==='b24') tpRenderB24(cached,id); else tpRenderLocal(cached); }
    else tpSkeleton();

    const sp=new URLSearchParams(location.search);
    sp.set('task',id);
    if(type==='b24') sp.set('src','b24'); else sp.delete('src');
    history.pushState({task:id,src:type},'',location.pathname+'?'+sp.toString());
    const url=(type==='b24') ? TP_B24_URL+'/'+id : TP_LOCAL_URL+'/'+id;
    fetch(url,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}})
        .then(r=>r.json())
        .then(data=>{
            // an error reply (no access, server hiccup) is neither drawn nor remembered
            if (!data || !data.task) { if (!cached) $('tp-left-body').innerHTML='<p style="color:#ef4444;padding:24px 0;">Could not load task details.</p>'; return; }
            const changed = !cached || JSON.stringify(data) !== JSON.stringify(cached);
            window._tpCache[cacheKey] = data;
            LocalCache.set('task', cacheKey, data);
            if(type==='b24') { if (changed) tpRenderB24(data,id); }
            else { if (changed) tpRenderLocal(data); tpStartChatPoll(id); }
        })
        .catch(()=>{ if (!cached) $('tp-left-body').innerHTML='<p style="color:#ef4444;padding:24px 0;">Could not load task details.</p>'; });

    // Mark this task's notifications as read + remove card badge
    if (type === 'local') {
        const wasUnseen = window._kbUnseenIds && window._kbUnseenIds.has(String(id));
        fetch(`/api/notifications/task/${id}/read`, { method:'POST', headers:{'X-CSRF-TOKEN':TP_CSRF} });
        if (wasUnseen) {
            // Remove badge from card immediately (optimistic)
            const card = document.getElementById('kb-task-' + id);
            if (card) {
                card.querySelectorAll('.kb-unseen-dot').forEach(el => el.remove());
                card.style.borderLeft = '';
            }
            // Remove from unseen set then refresh kanban so completed task follows filter again
            if (window._kbUnseenIds) window._kbUnseenIds.delete(String(id));
            if (typeof kbAjaxFilter === 'function') setTimeout(kbAjaxFilter, 400);
        }
    }
};

window.tpFilesMore = function(){ const r=document.getElementById('tp-files-row'); if(r){ r.style.flexWrap='wrap'; r.style.maxHeight='none'; } const f=document.getElementById('tp-files-fade'); if(f) f.remove(); };
window.tpSideUrl = function(){ return location.origin + location.pathname + '?task=' + _currentTaskId + (_currentTaskType==='b24' ? '&src=b24' : ''); };
window.tpSideCopyLink = function(){
    const u = tpSideUrl();
    const done = () => { if (window.showToast) showToast('Link copied', 'success'); };
    const legacy = () => {
        const t=document.createElement('textarea'); t.value=u; t.setAttribute('readonly','');
        t.style.cssText='position:fixed;left:-9999px;top:0;opacity:0;';
        document.body.appendChild(t); t.select(); t.setSelectionRange(0,u.length);
        let ok=false; try{ ok=document.execCommand('copy'); }catch(e){}
        t.remove();
        if (ok) done(); else window.prompt('Copy this link:', u);
    };
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(u).then(done, legacy);
    else legacy();
};
window.tpSideOpenTab = function(){ window.open(tpSideUrl(), '_blank', 'noopener'); };

window.tpClose = function(updateUrl=true) {
    tpStopChatPoll();
    const ov=$('tp-overlay');
    ov.style.opacity='0'; document.body.style.overflow=''; _currentTaskId=null;
    setTimeout(()=>{ ov.style.display='none'; },230);
    if(updateUrl){
        const sp=new URLSearchParams(location.search);
        sp.delete('task'); sp.delete('src');
        const qs=sp.toString();
        history.pushState(null,'',location.pathname+(qs?'?'+qs:''));
    }
};

window.addEventListener('popstate',function(){
    const sp=new URLSearchParams(location.search);
    const taskId=sp.get('task');
    if(taskId) tpOpen(sp.get('src')==='b24'?'b24':'local',parseInt(taskId));
    else tpClose(false);
});

document.addEventListener('keydown',e=>{
    if(e.key!=='Escape') return;
    const lb=document.getElementById('img-lightbox');
    if(lb&&lb.style.display!=='none'){ if(window.lbClose) lbClose(); return; }
    const em=document.getElementById('tp-edit-modal');
    if(em&&em.style.display!=='none'){ tpEditClose(); return; }
    const ntOv=document.getElementById('nt-overlay');
    if(ntOv&&ntOv.style.display!=='none') return; // full edit form handles ESC itself
    tpClose();
});
$('tp-overlay').addEventListener('click',function(e){ if(e.target===this) tpClose(); });

// Move overlay + calendar popup to body so position:fixed is never inside a transformed/backdrop-filter parent
document.addEventListener('DOMContentLoaded', function() {
    ['tp-overlay','tp-cal-popup','tp-edit-modal'].forEach(function(id){
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });
});

(function(){
    const sp=new URLSearchParams(location.search);
    const taskId=sp.get('task');
    if(taskId){
        if(document.readyState!=='loading') tpOpen(sp.get('src')==='b24'?'b24':'local',parseInt(taskId));
        else document.addEventListener('DOMContentLoaded',()=>tpOpen(sp.get('src')==='b24'?'b24':'local',parseInt(taskId)));
    }
})();

/* ─── AJAX helpers ─────────────────────────────────────── */
window.tpUpdateField = function(taskId, field, value, onDone, onFail) {
    fetch(TP_TASKS_URL+'/'+taskId+'/field',{
        method:'PATCH',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},
        body:JSON.stringify({field,value}),
    }).then(r=>r.json()).then(resp=>{
        if(resp.success&&onDone) onDone(resp);
        else if(!resp.success){ showToast(resp.message||'Update failed. You may not have permission.'); if(onFail) onFail(resp); }
    })
    .catch(()=>{ showToast('Update failed.'); if(onFail) onFail(); });
};
window.tpToggleMember = function(taskId,userId,onDone){
    fetch(TP_TASKS_URL+'/'+taskId+'/participants/toggle',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},body:JSON.stringify({user_id:userId})}).then(r=>r.json()).then(resp=>{if(onDone)onDone(resp);}).catch(()=>{if(onDone)onDone({success:false});});
};
// You took yourself off a task you could only see as an observer: close it and drop its card from the board.
window.tpLeftTask = function(taskId){
    if(window.showToast) showToast('You are no longer an observer of this task.');
    tpClose();
    const card=document.getElementById('kb-task-'+taskId); if(card) card.remove();
    const row=document.querySelector('[data-task-id="'+taskId+'"]'); if(row) row.remove();
};
window.tpToggleObserver = function(taskId,userId,onDone){
    fetch(TP_TASKS_URL+'/'+taskId+'/observers/toggle',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},body:JSON.stringify({user_id:userId})}).then(r=>r.json()).then(resp=>{if(onDone)onDone(resp);}).catch(()=>{if(onDone)onDone({success:false});});
};

/* ─── People chips + dropdown ──────────────────────────── */
function renderChips(list, taskId, toggleFn, allEmployees) {
    const dropId='tp-drop-'+toggleFn+'-'+taskId;
    (window._tpPS=window._tpPS||{})[toggleFn+'-'+taskId]={list:list.slice(),employees:allEmployees};
    const chips=list.map(u=>
        `<span class="tp-member-chip" onclick="tpToggleMemberUI(${taskId},${u.id},'${toggleFn}')" title="Click to remove" style="cursor:pointer;" onmouseover="this.style.background='#fee2e2';this.style.borderColor='#fca5a5'" onmouseout="this.style.background='#f1f5f9';this.style.borderColor='#e2e8f0'">
            ${uAvatar(u,22)}
            <span>${esc(u.name)}</span>
            <i class="fas fa-times rm"></i>
        </span>`).join('');
    return `<div style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;position:relative;">
        ${chips}
        <span class="tp-add" onclick="tpToggleDropdown('${dropId}')"><i class="fas fa-plus" style="font-size:9px;"></i>Add</span>
        <div id="${dropId}" class="tp-people-dropdown" style="display:none;top:34px;left:0;">
            <input type="text" placeholder="Search..." oninput="tpFilterDrop('${dropId}',this.value)">
            <div class="opts">
                ${allEmployees.map(e=>{
                    const isIn=list.some(u=>u.id===e.id);
                    return `<div class="opt${isIn?' selected':''}" data-name="${esc(e.name.toLowerCase())}" onclick="tpToggleMemberUI(${taskId},${e.id},'${toggleFn}')">
                        ${uAvatar(e,24)}
                        <span>${esc(e.name)}</span>
                        ${isIn?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                    </div>`;
                }).join('')}
            </div>
        </div>
    </div>`;
}

window.tpToggleDropdown = function(id) {
    document.querySelectorAll('.tp-people-dropdown').forEach(d=>{ if(d.id!==id) d.style.display='none'; });
    const el=$(id); if(!el) return;
    const opening = el.style.display==='none';
    el.style.display = opening ? 'block' : 'none';
    if(opening){
        const inp=el.querySelector('input[type="text"]');
        if(inp){ inp.value=''; tpFilterDrop(id,''); setTimeout(()=>inp.focus(),30); }
    }
};
window.tpFilterDrop = function(dropId,query) {
    const el=$(dropId); if(!el) return;
    el.querySelectorAll('.opt').forEach(opt=>{ opt.style.display=opt.dataset.name.includes(query.toLowerCase())?'flex':'none'; });
};
window.tpToggleMemberUI = function(taskId,userId,type) {
    const key=type+'-'+taskId, st=(window._tpPS||{})[key];
    const fn=type==='observer'?tpToggleObserver:tpToggleMember;
    const dropId='tp-drop-'+type+'-'+taskId;
    if(!st||!$(dropId)){ fn(taskId,userId,(resp)=>{ if(resp&&resp.left){ tpLeftTask(taskId); return; } fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>tpRenderLocal(d)); }); return; }
    // Optimistic: update chips + dropdown in place right away, save in the background.
    // drop/holder are looked up FRESH every call, not captured once — apply() replaces its own
    // ancestor's innerHTML, which detaches the very nodes a stale reference would point at, so
    // reverting after a failed save (a second apply() call) crashed instead of showing the toast.
    const apply=(list)=>{
        const drop=$(dropId); if(!drop) return;
        const holder=drop.parentElement; if(!holder||!holder.parentElement) return;
        const q=drop.querySelector('input')?.value||'', sc=drop.querySelector('.opts')?.scrollTop||0;
        holder.parentElement.innerHTML=renderChips(list,taskId,type,st.employees);
        const nd=$(dropId); if(!nd) return;
        nd.style.display='block';
        const inp=nd.querySelector('input'); if(inp) inp.value=q;
        tpFilterDrop(dropId,q);
        const opts=nd.querySelector('.opts'); if(opts) opts.scrollTop=sc;
        if(q&&inp) inp.focus();
    };
    const before=st.list.slice();
    const has=before.some(u=>u.id===userId);
    const emp=st.employees.find(e=>e.id===userId);
    apply(has?before.filter(u=>u.id!==userId):before.concat(emp?[emp]:[]));
    fn(taskId,userId,(resp)=>{
        if(resp&&resp.success===false){ showToast(resp.message||'Update failed. You may not have permission.'); apply(before); }
        else if(resp&&resp.left) tpLeftTask(taskId);
    });
};
document.addEventListener('click',function(e){
    if(!e.target.closest('.tp-people-dropdown')&&!e.target.closest('[onclick*="tpToggleDropdown"]'))
        document.querySelectorAll('.tp-people-dropdown').forEach(d=>d.style.display='none');
});

/* ─── Deadline block ───────────────────────────────────── */
function renderDeadlineBlock(iso, status, taskId, createdAt) {
    const dl=iso?new Date(iso):null, now=new Date();
    const isOvr=dl&&dl<now&&status!=='completed';
    const daysLeft=dl?Math.ceil((dl-now)/86400000):null;
    const badge=isOvr
        ? `<span style="background:#fee2e2;color:#b91c1c;font-size:10px;font-weight:700;padding:3px 9px;border-radius:12px;border:1px solid #fecaca;"><i class="fas fa-exclamation-triangle" style="margin-right:3px;"></i>OVERDUE</span>`
        : daysLeft===0 ? `<span style="background:#fef3c7;color:#b45309;font-size:10px;font-weight:700;padding:3px 9px;border-radius:12px;">Due Today</span>`
        : daysLeft>0  ? `<span style="background:#dcfce7;color:#15803d;font-size:10px;font-weight:600;padding:3px 9px;border-radius:12px;">${daysLeft}d left</span>`
        : '';
    const current=dl
        ? `<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
               <div>
                   <p style="color:${isOvr?'#b91c1c':'#111827'};font-size:13.5px;font-weight:600;margin:0;">${fmtDate(iso)}</p>
                   <p style="color:#9ca3af;font-size:11px;margin:2px 0 0;">${fmtTime(iso)}</p>
               </div>${badge}
           </div>`
        : `<p style="color:#9ca3af;font-size:13px;margin:0;">No deadline set</p>`;
    const createdCol = createdAt
        ? `<div style="flex-shrink:0;padding-left:32px;border-left:1px solid #f1f3f5;">
               <p style="color:#9ca3af;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin:0 0 10px;display:flex;align-items:center;gap:6px;"><i class="fas fa-clock" style="color:#0ea5e9;font-size:9px;"></i>Created</p>
               <p style="color:#374151;font-size:13.5px;font-weight:600;margin:0;">${fmtDate(createdAt)}</p>
               <p style="color:#9ca3af;font-size:11px;margin:2px 0 0;">${fmtTime(createdAt)}</p>
           </div>`
        : '';
    return sec(`
        <div style="display:flex;gap:0;align-items:flex-start;">
            <div style="flex:1;min-width:0;">
                ${sLabel('fa-calendar-alt','Deadline')}
                <div onclick="tpCalOpen(${taskId}, this, '${iso||''}')" style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;padding:6px 8px;border-radius:8px;transition:background .15s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">${current}</div>
            </div>
            ${createdCol}
        </div>`);
}
/* ─── Custom calendar (deadline picker) ────────────────── */
// dirty = the user actually changed the date/time since opening the picker. Merely opening it
// and clicking away must NOT re-save (it would rewrite the deadline, log an activity and
// notify everyone even though nothing changed — and previously could silently shift it).
const _tpCal={taskId:null,year:null,month:null,selDate:null,selH:9,selM:0,dirty:false};

function _tpCalDateStr(d){ return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0'); }

window.tpCalOpen=function(taskId,anchor,currentIso){
    _tpCal.taskId=taskId;
    _tpCal.dirty=false;
    const now=karachiToday();
    const cur=currentIso?parseAppDate(currentIso):null;
    if(cur){
        // Read the existing deadline in the app timezone (Karachi), not the viewer's device
        // timezone — otherwise re-saving it from another timezone would silently shift it.
        const p=karachiParts(cur);
        _tpCal.year=p.y; _tpCal.month=p.m-1;
        _tpCal.selDate=p.y+'-'+String(p.m).padStart(2,'0')+'-'+String(p.d).padStart(2,'0');
        _tpCal.selH=p.h; _tpCal.selM=Math.round(p.min/5)*5%60;
    } else {
        _tpCal.year=now.getFullYear(); _tpCal.month=now.getMonth();
        _tpCal.selDate=null; _tpCal.selH=9; _tpCal.selM=0;
    }
    $('tp-cal-date-view').style.display='flex';
    $('tp-cal-time-view').style.display='none';
    _tpCalRender(); _tpCalQuick(); _tpCalTimeLabel();
    const pop=$('tp-cal-popup');
    pop.style.display='block';
    const rect=anchor.getBoundingClientRect();
    const pw=pop.offsetWidth||480;
    const left=Math.max(8,Math.min(rect.left,window.innerWidth-pw-8));
    const top=Math.min(rect.bottom+6, window.innerHeight-400);
    pop.style.left=left+'px'; pop.style.top=top+'px';
};

window.tpCalClose=function(){ $('tp-cal-popup').style.display='none'; };
window.tpCalPrev=function(){ if(_tpCal.month===0){_tpCal.month=11;_tpCal.year--;}else _tpCal.month--; _tpCalRender(); };
window.tpCalNext=function(){ if(_tpCal.month===11){_tpCal.month=0;_tpCal.year++;}else _tpCal.month++; _tpCalRender(); };

function _tpCalRender(){
    const MON=['January','February','March','April','May','June','July','August','September','October','November','December'];
    $('tp-cal-title').textContent=MON[_tpCal.month]+' '+_tpCal.year;
    const first=new Date(_tpCal.year,_tpCal.month,1);
    const dim=new Date(_tpCal.year,_tpCal.month+1,0).getDate();
    const startDay=first.getDay();
    const todayStr=_tpCalDateStr(karachiToday());
    let html='';
    for(let i=0;i<startDay;i++) html+='<div></div>';
    for(let d=1;d<=dim;d++){
        const ds=_tpCal.year+'-'+String(_tpCal.month+1).padStart(2,'0')+'-'+String(d).padStart(2,'0');
        const isSel=ds===_tpCal.selDate, isToday=ds===todayStr;
        const isPast=ds<todayStr;
        const dow=(startDay+d-1)%7;
        const isWE=dow===0||dow===6;
        const bg=isSel?'#0ea5e9':isToday?'#e0f2fe':'transparent';
        const col=isSel?'#fff':isToday?'#0ea5e9':isPast?'#d1d5db':isWE?'#ef4444':'#374151';
        html+=`<div onclick="tpCalSelectDate('${ds}')" style="height:32px;width:32px;display:flex;align-items:center;justify-content:center;border-radius:8px;cursor:pointer;font-size:12.5px;font-weight:${isSel||isToday?'700':'400'};color:${col};background:${bg};transition:background .1s;" onmouseover="this.style.background=this.style.background||'';if('${isSel}'!=='true')this.style.background='#f1f5f9'" onmouseout="this.style.background='${bg}'">${d}</div>`;
    }
    $('tp-cal-grid').innerHTML=html;
    const tr=$('tp-cal-time-row');
    tr.style.display=_tpCal.selDate?'block':'none';
    if(_tpCal.selDate) _tpCalTimeLabel();
}

function _tpCalTimeLabel(){
    const el=$('tp-cal-time-label'); if(!el) return;
    const h=_tpCal.selH%12||12, ampm=_tpCal.selH<12?'AM':'PM', m=String(_tpCal.selM).padStart(2,'0');
    el.textContent=h+':'+m+' '+ampm;
}

function _tpCalQuick(){
    const today=karachiToday();
    const MON=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const fq=d=>d.getDate()+' '+MON[d.getMonth()];
    const opts=[
        {l:'Today',     d:new Date(today)},
        {l:'Tomorrow',  d:new Date(today.getFullYear(),today.getMonth(),today.getDate()+1)},
        {l:'In 3 days', d:new Date(today.getFullYear(),today.getMonth(),today.getDate()+3)},
        {l:'Next week', d:new Date(today.getFullYear(),today.getMonth(),today.getDate()+7)},
        {l:'In 2 weeks',d:new Date(today.getFullYear(),today.getMonth(),today.getDate()+14)},
        {l:'Next month',d:new Date(today.getFullYear(),today.getMonth()+1,today.getDate())},
    ];
    $('tp-cal-quick').innerHTML=opts.map(o=>{
        const ds=_tpCalDateStr(o.d), isSel=ds===_tpCal.selDate;
        return `<button type="button" onclick="tpCalSelectDate('${ds}')"
            style="width:100%;text-align:left;background:${isSel?'#e0f2fe':'none'};border:none;border-radius:8px;padding:7px 10px;cursor:pointer;font-size:12.5px;color:${isSel?'#0ea5e9':'#374151'};display:flex;align-items:center;justify-content:space-between;transition:background .1s;font-weight:${isSel?700:400};"
            onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='${isSel?'#e0f2fe':''}'">
            <span>${o.l}</span><span style="color:#9ca3af;font-size:11px;">${fq(o.d)}</span>
        </button>`;
    }).join('')+`<button type="button" onclick="tpCalClear()"
        style="width:100%;text-align:left;background:none;border:none;border-radius:8px;padding:7px 10px;cursor:pointer;font-size:12.5px;color:#ef4444;display:flex;align-items:center;gap:8px;margin-top:2px;transition:background .1s;"
        onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background=''">
        <i class="fas fa-times-circle" style="font-size:12px;"></i>No deadline
    </button>`;
}
window._tpCalQuick=_tpCalQuick; // alias used internally
function _tpCalLocalToISO(){
    const h=_tpCal.selH!==null?_tpCal.selH:9;
    const m=_tpCal.selM!==null?_tpCal.selM:0;
    // Send a naive local datetime (no UTC conversion): the server interprets it in the
    // app timezone, so the saved date matches what the user picked (no day shift).
    return _tpCal.selDate+'T'+String(h).padStart(2,'0')+':'+String(m).padStart(2,'0')+':00';
}
function _tpCalSaveSilent(){
    if(!_tpCal.selDate) return;
    tpUpdateField(_tpCal.taskId,'deadline',_tpCalLocalToISO(),null);
}
function _tpCalSave(){
    if(!_tpCal.selDate) return;
    const _calTid=_tpCal.taskId;
    tpUpdateField(_calTid,'deadline',_tpCalLocalToISO(),()=>{
        tpCalClose();
        fetch(TP_LOCAL_URL+'/'+_calTid,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); kbUpdateCard(_calTid); });
    }, ()=>{ tpCalClose(); }); // even on failure (e.g. no permission), never leave the popup stuck open
}
window.tpCalSelectDate=function(ds){
    _tpCal.dirty=true;
    _tpCal.selDate=ds;
    const parts=ds.split('-'); _tpCal.year=parseInt(parts[0]); _tpCal.month=parseInt(parts[1])-1;
    _tpCalRender(); _tpCalQuick();
};
window.tpCalClear=function(){
    _tpCal.selDate=null;
    const _calTid=_tpCal.taskId;
    tpUpdateField(_calTid,'deadline',null,()=>{
        tpCalClose();
        fetch(TP_LOCAL_URL+'/'+_calTid,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); kbUpdateCard(_calTid); });
    }, ()=>{ tpCalClose(); }); // even on failure, never leave the popup stuck open
};
window.tpCalShowTime=function(){
    $('tp-cal-date-view').style.display='none';
    $('tp-cal-time-view').style.display='block';
    _tpCalTimeGrid();
};
function _tpCalTimeGrid(){
    const hBtn=h=>{
        const isSel=h===_tpCal.selH, lbl=h%12||12;
        return `<button type="button" onclick="tpCalPickHour(${h})" style="height:32px;border-radius:7px;border:1.5px solid ${isSel?'#0ea5e9':'#e2e8f0'};background:${isSel?'#0ea5e9':'#fff'};color:${isSel?'#fff':'#374151'};font-size:12px;font-weight:${isSel?700:400};cursor:pointer;transition:all .1s;">${lbl}</button>`;
    };
    $('tp-cal-hours-am').innerHTML=[...Array(12).keys()].map(hBtn).join('');
    $('tp-cal-hours-pm').innerHTML=[...Array(12).keys()].map(h=>hBtn(h+12)).join('');
    const mins=[0,5,10,15,20,25,30,35,40,45,50,55];
    $('tp-cal-minutes').innerHTML=mins.map(m=>{
        const isSel=m===_tpCal.selM;
        return `<button type="button" onclick="tpCalPickMinute(${m})" style="height:32px;border-radius:7px;border:1.5px solid ${isSel?'#0ea5e9':'#e2e8f0'};background:${isSel?'#0ea5e9':'#fff'};color:${isSel?'#fff':'#374151'};font-size:12px;font-weight:${isSel?700:400};cursor:pointer;transition:all .1s;">${String(m).padStart(2,'0')}</button>`;
    }).join('');
}
window.tpCalPickHour=function(h24){ _tpCal.dirty=true; _tpCal.selH=h24; _tpCalTimeGrid(); };
window.tpCalPickMinute=function(m){
    _tpCal.dirty=true;
    _tpCal.selM=m;
    $('tp-cal-date-view').style.display='flex';
    $('tp-cal-time-view').style.display='none';
    _tpCalTimeLabel(); _tpCalRender();
    _tpCalSave();
};
document.addEventListener('click',function(e){
    const pop=$('tp-cal-popup');
    if(pop&&pop.style.display!=='none'&&!pop.contains(e.target)&&!e.target.closest('[onclick*="tpCalOpen"]')){
        if(_tpCal.selDate && _tpCal.dirty){
            _tpCalSave();
        } else if(_tpCal.selDate){
            tpCalClose();   // opened and dismissed without changing anything — nothing to save
        } else {
            const tid=_tpCal.taskId;
            tpCalClose();
            if(tid&&_currentTaskId) fetch(TP_LOCAL_URL+'/'+tid,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>tpRenderLocal(d));
        }
    }
});

/* ─── Assignee block ───────────────────────────────────── */
function renderAssigneeBlock(assignee, taskId, employees) {
    const currentId=assignee?assignee.id:null;
    const current=assignee
        ? `<div style="display:flex;align-items:center;gap:10px;">${uAvatar(assignee,36)}<div><p style="color:#111827;font-size:13.5px;font-weight:600;margin:0;">${esc(assignee.name)}</p>${assignee.position?`<p style="color:#0ea5e9;font-size:11px;margin:2px 0 0;">${esc(assignee.position)}</p>`:''}</div></div>`
        : `<p style="color:#9ca3af;font-size:13px;margin:0;">Unassigned</p>`;
    return sec(`
        ${sLabel('fa-user','Assigned To')}
        <div onclick="tpToggleDropdown('tp-drop-assignee')" style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;padding:6px 8px;border-radius:8px;transition:background .15s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
            ${current}
            <i class="fas fa-chevron-down" style="font-size:9px;color:#9ca3af;margin-left:4px;"></i>
        </div>
        <div id="tp-drop-assignee" class="tp-people-dropdown" style="display:none;margin-top:6px;position:relative;">
            <input type="text" placeholder="Search employee..." oninput="tpFilterDrop('tp-drop-assignee',this.value)">
            <div class="opts">
                <div class="opt${!currentId?' selected':''}" data-name="unassigned" onclick="tpSetAssignee(${taskId},null)">
                    <div style="width:24px;height:24px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-user-slash" style="font-size:10px;color:#9ca3af;"></i></div>
                    <span style="color:#9ca3af;">Unassigned</span>
                    ${!currentId?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>
                ${employees.map(e=>`<div class="opt${e.id===currentId?' selected':''}" data-name="${esc(e.name.toLowerCase())}" onclick="tpSetAssignee(${taskId},${e.id})">
                    ${uAvatar(e,24)}<span>${esc(e.name)}</span>
                    ${e.id===currentId?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>`).join('')}
            </div>
        </div>`);
}
window.tpSetOwner=function(taskId,userId){
    tpToggleDropdown('tp-drop-owner');
    const cur=window._tpCurrentData||{};
    const name=((cur.employees||[]).find(e=>e.id===userId)||{}).name||'this person';
    const iAmOwner=!!(cur.creator&&String(cur.creator.id)===String(ME_LOCAL_ID));
    if(!confirm('Make '+name+' the owner of this task?'+(iAmOwner?'\n\nYou will stop being the owner and stay on the task as an observer.':''))) return;
    fetch(TP_TASKS_URL+'/'+taskId+'/owner',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},body:JSON.stringify({user_id:userId})})
        .then(r=>r.json()).then(resp=>{
            if(!resp.success){ showToast(resp.message||'Could not change the owner.'); return; }
            fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); tpRenderLocalFeed(d,taskId); });
            if (typeof kbUpdateCard === 'function') kbUpdateCard(taskId);
        }).catch(()=>showToast('Could not change the owner.'));
};
window.tpSetAssignee=function(taskId,userId){ tpUpdateField(taskId,'assigned_to',userId,()=>{ fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>tpRenderLocal(d)); if (typeof kbUpdateCard === 'function') kbUpdateCard(taskId); }); tpToggleDropdown('tp-drop-assignee'); };

/* ─── render Bitrix task ───────────────────────────────── */
function tpRenderB24(data, bxId) {
    const t=data.task, users=data.users||{}, files=data.files||[], chat=data.chat||[];
    const responsible=users[t.responsibleId]||null, creator=users[t.creatorId]||null;
    const participants=(t.accomplices||[]).map(id=>users[id]).filter(Boolean);
    const sMap={'1':'New','2':'Pending','3':'In Progress','4':'Reviewing','5':'Completed','6':'Deferred'};
    const sBg={'1':'#f1f5f9','2':'#fef3c7','3':'#dbeafe','4':'#ede9fe','5':'#dcfce7','6':'#f1f5f9'};
    const sCol={'1':'#475569','2':'#b45309','3':'#1d4ed8','4':'#6d28d9','5':'#15803d','6':'#475569'};

    $('tp-source-badge').innerHTML=`<div style="display:flex;align-items:center;gap:4px;padding:2px 7px;background:#e0f2fe;border:1px solid #bae6fd;border-radius:5px;"><i class="fas fa-bolt" style="font-size:8px;color:#0284c7;"></i><span style="font-size:9px;font-weight:700;color:#0284c7;letter-spacing:.6px;">DESK</span></div>`;
    $('tp-task-id').textContent='#'+t.id;
    $('tp-title').textContent=t.title||'Untitled';

    const desc=(t.description||'')
        .replace(/&amp;/gi,'&').replace(/&lt;/gi,'<').replace(/&gt;/gi,'>').replace(/&nbsp;/gi,' ').replace(/&quot;/gi,'"')
        .replace(/<br\s*\/?>/gi,'\n').replace(/<[^>]+>/g,'')
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;')
        .replace(/\[url=([^\]]+)\]([^\[]*)\[\/url\]/gi,(_,href,label)=>bbLink(href,label))
        .replace(/\[url\](.*?)\[\/url\]/gi,(_,href)=>bbLink(href,href))
        .replace(/\[.*?\]/g,'')
        .replace(/(?<!href=")(https?:\/\/[^\s<>"'[\]]+)/g,'<a href="$1" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;text-decoration:underline;word-break:break-all;">$1</a>')
        .replace(/\n/g,'<br>');
    const icons={pdf:'fa-file-pdf',jpg:'fa-file-image',jpeg:'fa-file-image',png:'fa-file-image',doc:'fa-file-word',docx:'fa-file-word',xls:'fa-file-excel',xlsx:'fa-file-excel',zip:'fa-file-archive',rar:'fa-file-archive'};

    $('tp-left-body').innerHTML=
        (desc?sec(`${sLabel('fa-align-left','Description')}<div style="color:#374151;font-size:14px;line-height:1.65;">${desc}</div>`):'') +
        sec(`${sLabel('fa-circle-dot','Status')}<div style="display:flex;gap:6px;flex-wrap:wrap;">${['1','2','3','4','5','6'].map(s=>`<span class="tp-pill${t.status===s?' active':''}" style="background:${sBg[s]};color:${sCol[s]};border-color:${t.status===s?sCol[s]:'transparent'};">${sMap[s]}</span>`).join('')}</div>`) +
        sec(`${sLabel('fa-calendar-alt','Deadline')}${t.deadline?`<p style="color:#111827;font-size:13.5px;font-weight:600;margin:0;">${fmtDate(t.deadline)}</p><p style="color:#9ca3af;font-size:11px;margin:2px 0 0;">${fmtTime(t.deadline)}</p>`:`<p style="color:#9ca3af;font-size:13px;margin:0;">No deadline</p>`}`) +
        sec(`${sLabel('fa-users','People')}
            ${responsible?`<div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">${uAvatar(responsible,36)}<div><p style="color:#9ca3af;font-size:9px;text-transform:uppercase;letter-spacing:.5px;margin:0 0 1px;">Assigned To</p><p style="color:#111827;font-size:13px;font-weight:600;margin:0;">${esc(responsible.name)}</p></div></div>`:''}
            ${creator?`<div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">${uAvatar(creator,36)}<div><p style="color:#9ca3af;font-size:9px;text-transform:uppercase;letter-spacing:.5px;margin:0 0 1px;">Task Owner</p><p style="color:#111827;font-size:13px;font-weight:600;margin:0;">${esc(creator.name)}</p></div></div>`:''}
            ${participants.length?`<p style="color:#9ca3af;font-size:9px;text-transform:uppercase;letter-spacing:.5px;margin:0 0 6px;">Participants</p><div style="display:flex;gap:5px;flex-wrap:wrap;">${participants.map(u=>uAvatar(u,28)).join('')}</div>`:''}`) +
        (files.length?sec(`${sLabel('fa-paperclip',`Files (${files.length})`)}<div style="display:flex;flex-direction:column;gap:5px;">${files.map(f=>{const ext=(f.name||'').split('.').pop().toLowerCase();const ic=icons[ext]||'fa-file';return`<a href="${f.downloadUrl||'#'}"${window.fileLinkAttrs?fileLinkAttrs((f.downloadUrl||'#'),f.name):' target="_blank" rel="noopener"'} style="display:flex;align-items:center;gap:8px;padding:7px 10px;background:#f8fafc;border:1px solid #e9ecef;border-radius:8px;text-decoration:none;"><i class="fas ${ic}" style="color:#0ea5e9;font-size:15px;width:18px;flex-shrink:0;"></i><p style="color:#374151;font-size:12px;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(f.name)}</p></a>`;}).join('')}</div>`):'') +
        '<div style="height:20px;"></div>';

    $('tp-chat-title').textContent='Task Chat';
    const userMsgs=chat.filter(m=>!m.isSystem);
    $('tp-chat-count').textContent=userMsgs.length?userMsgs.length+' messages':'';
    if(chat.length){
        let lastDay='', lastAuthorId=null;
        const nameColors=['#0ea5e9','#6366f1','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'];
        const nameColor = id => nameColors[Math.abs(parseInt(id||0)) % nameColors.length];
        $('tp-messages').innerHTML = '<div style="flex:1;min-height:0;pointer-events:none;"></div>' + chat.map(m=>{
            const iso = m.date || m.created_at || '';
            const day = chatDayKey(iso);
            const div = day !== lastDay ? (lastDay=day, chatDivider(iso)) : '';
            const time= fmtTimeOnly(iso);
            const mText = parseMsg(m.text);
            if(m.isSystem){
                lastAuthorId=null;
                return div + chatBubble({isSystem:true, text:mText, time});
            }
            const a = m.author;
            const authorId = a ? (a.id||a.name) : null;
            const isMine = a && (parseInt(a.id)===ME_B24_ID);
            const showName = !isMine && authorId !== lastAuthorId;
            lastAuthorId = authorId;
            return div + chatBubble({isMine, name:a?a.name:'', nameColor:nameColor(a?a.id:0), text:mText, time, showName});
        }).join('');
    } else {
        $('tp-messages').innerHTML=`<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 0;"><i class="fas fa-comment-slash" style="font-size:28px;color:rgba(255,255,255,.25);margin-bottom:10px;"></i><p style="color:rgba(255,255,255,.45);font-size:12.5px;margin:0;">No messages yet</p></div>`;
    }

    $('tp-comment-footer').innerHTML=`<div style="display:flex;gap:8px;"><div style="flex:1;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;color:#9ca3af;font-size:12px;display:flex;align-items:center;gap:7px;"><i class="fas fa-comment" style="font-size:10px;color:#cbd5e1;"></i><span>Reply in Desk...</span></div><a href="https://thesoftcube.bitrix24.com/tasks/task/view/${t.id}/" target="_blank" rel="noopener" style="background:#e0f2fe;border:1px solid #bae6fd;border-radius:8px;padding:10px 14px;color:#0284c7;font-size:12px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;white-space:nowrap;"><i class="fas fa-external-link-alt" style="font-size:9px;"></i> Open</a></div>`;
    setTimeout(()=>{ const m=$('tp-messages'); m.scrollTop=m.scrollHeight; },50);
}

// "✓✓ Viewed by X" — pinned above the composer (not scrolled away with the feed), for whoever
// most recently opened the task after the latest activity. Bitrix-style: bold, white, prominent.
function tpSeenByHtml(seenBy) {
    return `<div style="display:flex;align-items:center;gap:7px;margin:0 4px 10px 4px;color:#fff;font-size:14px;font-weight:600;">
        <i class="fas fa-check-double" style="font-size:13px;"></i>Viewed by ${esc(seenBy.name)}
    </div>`;
}

/* ─── "Viewed by" (Bitrix-style eye icon + read-receipt popup) ─── */
// Just the static count now — no click-to-open popup (removed per request).
function tpViewedByBadge(viewedBy, taskId) {
    if (!viewedBy || !viewedBy.length) return '';
    return `<div title="Viewed by ${viewedBy.length}" style="display:flex;align-items:center;gap:5px;height:34px;padding:0 10px;color:#8b9098;font-size:13px;">
        <i class="far fa-eye"></i><span>${viewedBy.length}</span>
    </div>`;
}

/* ─── Members panel (Bitrix-style) ─────────────────────── */
function tpMembersList(data) {
    const byId = new Map();
    [data.creator, data.assignee, ...(data.participants||[]), ...(data.observers||[])]
        .filter(Boolean)
        .forEach(u => { if (!byId.has(u.id)) byId.set(u.id, u); });
    return [...byId.values()];
}
window.tpToggleMembersPanel = function() {
    const panel = document.getElementById('tp-members-panel');
    const right = document.getElementById('tp-right');
    if (!panel || !right) return;
    // The panel is always display:flex, sitting translated past #tp-right's own right edge
    // (which clips it via overflow:hidden) — toggling a transform instead of display:none/flex
    // means it actually slides in on the GPU, in sync with the padding push below, instead of
    // just popping into existence the instant display flips while a separate transition runs.
    const opening = panel.style.transform !== 'translateX(0px)';
    if (opening && window._tpCurrentData) tpRenderMembersPanel(window._tpCurrentData);
    panel.style.transform = opening ? 'translateX(0)' : 'translateX(100%)';
    // Docked, not overlaid — same technique as the regular chat's Search/About side panels
    // (dockSidePanel): reserve the space with padding so the chat column actually narrows
    // instead of the panel just floating on top of the messages. Same duration/easing as the
    // panel's own slide so both move together instead of visibly racing each other.
    right.style.transition = 'padding-right .22s cubic-bezier(.4,0,.2,1)';
    right.style.paddingRight = opening ? '280px' : '';
};
function tpRenderMembersPanel(data) {
    const people = tpMembersList(data);
    const countEl = document.getElementById('tp-members-count');
    const listEl  = document.getElementById('tp-members-list');
    if (countEl) countEl.textContent = 'Members: ' + people.length;
    if (listEl) listEl.innerHTML = people.map(u => `
        <div style="display:flex;align-items:center;gap:11px;padding:9px 16px;">
            ${uAvatar(u, 38)}
            <div style="min-width:0;">
                <div style="font-size:13.5px;font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(u.name)}${u.id===ME_LOCAL_ID?' <span style="font-weight:400;color:#9ca3af;">(it&#39;s you)</span>':''}</div>
                ${u.position ? `<div style="font-size:12px;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(u.position)}</div>` : ''}
            </div>
        </div>`).join('');
}

/* ─── render local task ────────────────────────────────── */
function tpRenderLocal(data) {
    if (!data || !data.task) return;
    const t=data.task, feed=data.feed||[], employees=data.employees||[];
    const assignee=data.assignee||null, creator=data.creator||null;
    const participants=data.participants||[], observers=data.observers||[];
    const taskId=t.id;

    const statuses=[
        {v:'new',        label:'New',             bg:'#f1f5f9',col:'#475569'},
        {v:'pending',    label:'Pending',         bg:'#e0f2fe',col:'#0369a1'},
        {v:'in_progress',label:'In Progress',     bg:'#dbeafe',col:'#1d4ed8'},
        {v:'reviewing',  label:'Reviewing',       bg:'#ede9fe',col:'#6d28d9'},
        {v:'paused',     label:'Deferred',        bg:'#fef3c7',col:'#b45309'},
        {v:'completed',  label:'Completed',       bg:'#dcfce7',col:'#15803d'},
    ];
    const priorities=[
        {v:'low',   label:'Low',   bg:'#f1f5f9',col:'#475569'},
        {v:'medium',label:'Medium',bg:'#dbeafe',col:'#1d4ed8'},
        {v:'high',  label:'High',  bg:'#ffedd5',col:'#c2410c'},
        {v:'urgent',label:'Urgent',bg:'#fee2e2',col:'#b91c1c'},
    ];

    $('tp-source-badge').innerHTML='';
    $('tp-task-id').textContent='';
    $('tp-title').textContent=t.title||'Untitled';
    window._tpCurrentData = data;
    const hot = (t.priority==='high'||t.priority==='urgent');
    $('tp-header-actions').innerHTML = `
        ${tpViewedByBadge(data.viewedBy, taskId)}
        <button onclick="tpSetPriority2(${taskId},'${hot?'medium':'high'}')" title="${hot?'High priority — click to clear':'Mark as high priority'}" style="width:34px;height:34px;border:none;background:none;cursor:pointer;font-size:17px;color:${hot?'#f5801e':'#a5abb2'};"><i class="fas fa-fire-alt"></i></button>
        <div style="position:relative;">
            <button onclick="tpToggleDropdown('tp-hdr-menu')" style="width:34px;height:34px;border:none;background:none;cursor:pointer;font-size:17px;color:#a5abb2;"><i class="fas fa-bars"></i></button>
            <div id="tp-hdr-menu" class="tp-people-dropdown" style="display:none;top:36px;right:0;min-width:170px;">
                ${data.canEdit?`<div class="opt" onclick="tpToggleDropdown('tp-hdr-menu');tpEditOpenFull(${taskId}, window._tpCurrentData)"><i class="fas fa-pen" style="width:16px;color:#6b7280;"></i>Edit task</div>`:''}
                <div class="opt" style="color:#ef4444;" onclick="tpDeleteTask(${taskId})"><i class="fas fa-trash" style="width:16px;color:#ef4444;"></i>Delete task</div>
            </div>
        </div>`;

    const desc      = parseDescText(t.description||'');
    const attachSec = parseDescAttachments(t.description||'');

    $('tp-left-body').innerHTML = (()=>{
        const curStatus   = statuses.find(s=>s.v===t.status)   || statuses[0];
        const curPriority = priorities.find(p=>p.v===t.priority)|| priorities[0];

        const row=(label,val,icon,iconCol)=>`<div style="display:flex;align-items:center;min-height:42px;padding:0 20px;">
            <span style="flex:0 0 180px;font-size:14px;color:#848688;">${label}:</span>
            <div style="flex:1;min-width:0;display:flex;align-items:center;gap:10px;font-size:15px;color:#2d2d2d;">${icon?`<i class="${icon}" style="width:18px;text-align:center;color:${iconCol||'#2f7cc9'};font-size:15px;"></i>`:''}${val}</div>
        </div>`;

        /* Creator */
        const ownerCands = data.canChangeOwner ? employees.filter(e=>(data.ownerCandidates||[]).includes(e.id)) : [];
        const creatorBase = creator
            ? `<div style="display:flex;align-items:center;gap:9px;">${uAvatar(creator,24)}<span>${esc(creator.name)}</span></div>`
            : `<span style="color:#9ca3af;">—</span>`;
        const creatorVal = ownerCands.length
            ? `<div style="position:relative;display:inline-flex;flex-wrap:wrap;">
                <div onclick="tpToggleDropdown('tp-drop-owner')" title="Change owner" style="display:inline-flex;align-items:center;gap:9px;cursor:pointer;">${creatorBase}<i class="fas fa-chevron-down" style="font-size:9px;color:#b0b5bb;"></i></div>
                <div id="tp-drop-owner" class="tp-people-dropdown" style="display:none;top:100%;left:0;min-width:240px;z-index:200;">
                    <input type="text" placeholder="Make owner…" oninput="tpFilterDrop('tp-drop-owner',this.value)">
                    <div class="opts">
                        ${ownerCands.map(e=>`<div class="opt" data-name="${esc(e.name.toLowerCase())}" onclick="tpSetOwner(${taskId},${e.id})">${uAvatar(e,24)}<span>${esc(e.name)}</span></div>`).join('')}
                    </div>
                </div>
            </div>`
            : creatorBase;

        /* Assignee */
        const assigneeVal = assignee
            ? `<div onclick="tpToggleDropdown('tp-drop-assignee')" style="display:inline-flex;align-items:center;gap:9px;cursor:pointer;">
                ${uAvatar(assignee,24)}<span>${esc(assignee.name)}</span>
                <i class="fas fa-chevron-down" style="font-size:9px;color:#b0b5bb;"></i></div>`
            : `<div onclick="tpToggleDropdown('tp-drop-assignee')" style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:#9ca3af;">
                <i class="fas fa-user-plus" style="font-size:12px;"></i><span>Unassigned</span>
                <i class="fas fa-chevron-down" style="font-size:9px;"></i></div>`;
        const assigneeDrop = `<div id="tp-drop-assignee" class="tp-people-dropdown" style="display:none;top:100%;left:0;min-width:240px;z-index:200;">
            <input type="text" placeholder="Search employee..." oninput="tpFilterDrop('tp-drop-assignee',this.value)">
            <div class="opts">
                <div class="opt${!assignee?' selected':''}" data-name="unassigned" onclick="tpSetAssignee(${taskId},null)">
                    <div style="width:24px;height:24px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-user-slash" style="font-size:10px;color:#9ca3af;"></i></div>
                    <span style="color:#9ca3af;">Unassigned</span>${!assignee?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>
                ${employees.map(e=>`<div class="opt${assignee&&e.id===assignee.id?' selected':''}" data-name="${esc(e.name.toLowerCase())}" onclick="tpSetAssignee(${taskId},${e.id})">
                    ${uAvatar(e,24)}<span>${esc(e.name)}</span>${assignee&&e.id===assignee.id?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>`).join('')}
            </div>
        </div>`;

        /* Deadline — Bitrix style: "September 25 10:00 pm", red + "Overdue" once passed */
        const _dl=t.deadline?new Date(t.deadline):null, _now=new Date();
        const _isOvr=_dl&&_dl<_now&&t.status!=='completed';
        const dlBadge=_isOvr?`<span style="background:#ffe4e1;color:#e5493a;font-size:12px;font-weight:600;padding:2px 9px;border-radius:12px;">Overdue</span>`:'';
        const deadlineVal=_dl
            ?`<div onclick="tpCalOpen(${taskId},this,'${t.deadline||''}')" style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;"><span style="color:${_isOvr?'#d64545':'#2d2d2d'};">${fmtB24(t.deadline)}</span>${dlBadge}</div>`
            :`<div onclick="tpCalOpen(${taskId},this,'')" style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:#9ca3af;"><span>Set deadline</span></div>`;

        /* Status */
        const statusIcon={new:'far fa-circle',pending:'fas fa-hourglass-half',in_progress:'far fa-play-circle',reviewing:'far fa-eye',paused:'far fa-pause-circle',completed:'far fa-check-circle'}[t.status]||'far fa-circle';
        const statusVal=`<div style="position:relative;display:inline-flex;">
            <div onclick="tpToggleDropdown('tp-drop-status-${taskId}')" style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;">${curStatus.label}<i class="fas fa-chevron-down" style="font-size:9px;color:#b0b5bb;"></i></div>
            <div id="tp-drop-status-${taskId}" class="tp-people-dropdown" style="display:none;top:100%;left:0;min-width:160px;z-index:200;">
                ${statuses.map(s=>`<div class="opt${t.status===s.v?' selected':''}" onclick="tpSetStatus2(${taskId},'${s.v}');tpToggleDropdown('tp-drop-status-${taskId}')">
                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:10px;background:${s.bg};color:${s.col};font-size:12px;font-weight:600;"><i class="fas fa-circle" style="font-size:5px;"></i>${s.label}</span>
                    ${t.status===s.v?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>`).join('')}
            </div>
        </div>`;

        /* Priority */
        const prioCol={low:'#9aa3ad',medium:'#2f7cc9',high:'#f5801e',urgent:'#e5493a'}[t.priority]||'#9aa3ad';
        const priorityVal=`<div style="position:relative;display:inline-flex;">
            <div onclick="tpToggleDropdown('tp-drop-priority-${taskId}')" style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;">${curPriority.label}<i class="fas fa-chevron-down" style="font-size:9px;color:#b0b5bb;"></i></div>
            <div id="tp-drop-priority-${taskId}" class="tp-people-dropdown" style="display:none;top:100%;left:0;min-width:150px;z-index:200;">
                ${priorities.map(p=>`<div class="opt${t.priority===p.v?' selected':''}" onclick="tpSetPriority2(${taskId},'${p.v}');tpToggleDropdown('tp-drop-priority-${taskId}')">
                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:10px;background:${p.bg};color:${p.col};font-size:12px;font-weight:600;"><i class="fas fa-flag" style="font-size:8px;"></i>${p.label}</span>
                    ${t.priority===p.v?'<i class="fas fa-check" style="margin-left:auto;font-size:10px;color:#0ea5e9;"></i>':''}
                </div>`).join('')}
            </div>
        </div>`;

        /* Created — "September 25 4:25 pm / ID: 23335" */
        const createdStr=t.createdAt||t.created_at||'';
        const dispId=t.bitrixId||taskId;
        const createdVal=`<span>${fmtB24(createdStr)}</span><span style="color:#a2a6ab;">/ ID: ${dispId}</span><button onclick="tpCopyTaskId(${dispId},this)" title="Copy ID" style="background:none;border:none;color:#a2a6ab;cursor:pointer;padding:2px 4px;font-size:13px;"><i class="far fa-copy"></i></button>`;

        /* Fields card (one card, one divider — like Bitrix) */
        const divider=`<div style="height:1px;background:#eef0f2;margin:6px 20px;"></div>`;
        const infoCard=`<div class="tp-card" style="padding:6px 0;">
            ${row('Task owner',creatorVal,'')}
            ${row('Assignee',`<div style="position:relative;display:inline-flex;flex-wrap:wrap;">${assigneeVal}${assigneeDrop}</div>`,'')}
            ${row('Deadline',deadlineVal,'far fa-calendar-alt')}
            ${divider}
            ${row('Status',statusVal,statusIcon)}
            ${row('Priority',priorityVal,'far fa-flag',prioCol)}
            ${row('Created',createdVal,'far fa-calendar-plus')}
        </div>`;

        /* Participants / Observers — hidden until they have people or their chip is clicked */
        const chipRow=(id,label,list,kind)=>`<div id="${id}" style="display:${list.length?'flex':'none'};align-items:flex-start;min-height:42px;padding:8px 20px;">
            <span style="flex:0 0 180px;font-size:14px;color:#848688;padding-top:6px;">${label}:</span>
            <div style="flex:1;min-width:0;position:relative;">${renderChips(list,taskId,kind,employees)}</div></div>`;
        const peopleCard=`<div id="tp-people-card" class="tp-card" style="display:${(participants.length||observers.length)?'block':'none'};padding:2px 0;overflow:visible;">
            ${chipRow('tp-row-member','Participants',participants,'member')}
            ${chipRow('tp-row-observer','Observers',observers,'observer')}
        </div>`;

        /* Project — shown when set, or via its chip */
        const projectCard=`<div id="tp-row-project" class="tp-card" style="display:${t.project?.name?'block':'none'};padding:2px 0;">
            <div style="display:flex;align-items:center;min-height:42px;padding:0 20px;"><span style="flex:0 0 180px;font-size:14px;color:#848688;">Project:</span><span style="font-size:15px;color:#2d2d2d;">${esc(t.project?.name||'—')}</span></div>
        </div>`;

        /* Description — white card, "✎ Edit" inside, "Expand" when long */
        const descHtml = desc.replace(/(^|[\s(])([\w.+-]+@[\w-]+(?:\.[\w-]+)+)(?=[\s<,.;)]|$)/g,'$1<a href="mailto:$2">$2</a>');
        const canEditDesc = !!data.canEdit;
        const descSection=(desc||canEditDesc)?`<div class="tp-card" style="padding:16px 16px 12px;">
            <div id="tp-desc-wrap" style="position:relative;">
                <div id="tp-desc-content" style="color:#333;font-size:15px;line-height:1.55;word-break:break-word;${desc?'':'min-height:6px;'}max-height:240px;overflow:hidden;transition:max-height .3s ease;">${descHtml}</div>
                <div id="tp-desc-fade" style="display:none;position:absolute;bottom:0;left:0;right:0;height:40px;background:linear-gradient(transparent,#fff);pointer-events:none;"></div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;min-height:22px;">
                ${canEditDesc?`<span class="tp-lnk" onclick="tpEditOpenFull(${taskId}, window._tpCurrentData)"><i class="fas fa-pen" style="font-size:12px;margin-right:7px;"></i>Edit</span>`:'<span></span>'}
                <span id="tp-desc-btn" class="tp-lnk" onclick="tpToggleDesc()" style="display:none;">Expand</span>
            </div>
        </div>`:'';

        /* Files section — always rendered so tab scroll always finds it */
        const localFiles = data.localFiles || [];
        const icons2={pdf:'fa-file-pdf',jpg:'fa-file-image',jpeg:'fa-file-image',png:'fa-file-image',gif:'fa-file-image',doc:'fa-file-word',docx:'fa-file-word',xls:'fa-file-excel',xlsx:'fa-file-excel',zip:'fa-file-archive',rar:'fa-file-archive'};
        const fileClr2={pdf:'#ef4444',doc:'#2563eb',docx:'#2563eb',xls:'#16a34a',xlsx:'#16a34a',ppt:'#ea580c',pptx:'#ea580c',zip:'#ca8a04',rar:'#ca8a04'};
        const fileBg2={pdf:'#fee2e2',doc:'#dbeafe',docx:'#dbeafe',xls:'#dcfce7',xlsx:'#dcfce7',ppt:'#ffedd5',pptx:'#ffedd5',zip:'#fef9c3',rar:'#fef9c3'};
        const isImgF = f => /^image\//.test(f.mime||'') || /\.(png|jpe?g|gif|webp|bmp|svg)$/i.test(f.name||'');
        const imgFiles = localFiles.filter(f => isImgF(f) && f.downloadUrl);
        const fileGalKey = imgFiles.length && window.registerGallery ? window.registerGallery(imgFiles.map(f => f.downloadUrl)) : null;
        const localFileHtml = localFiles.map(f=>{
            const ext=(f.name||'').split('.').pop().toLowerCase();
            const ic=icons2[ext]||'fa-file';
            const clr=fileClr2[ext]||'#6b7280';
            const bg2=fileBg2[ext]||'#f1f5f9';
            const thumb = isImgF(f) && f.downloadUrl
                ? `<img src="${f.downloadUrl}" loading="lazy" alt="" style="width:100%;height:100%;object-fit:cover;object-position:top center;display:block;" onerror="this.replaceWith(Object.assign(document.createElement('i'),{className:'fas fa-file-image',style:'color:#6b7280;font-size:26px;'}))">`
                : `<i class="fas ${ic}" style="color:${clr};font-size:26px;"></i>`;
            const _fdUrl = f.downloadUrl || '#';
            const _galClick = (fileGalKey !== null && isImgF(f) && f.downloadUrl) ? ` onclick="return tpFileClick(event,${fileGalKey},${imgFiles.indexOf(f)})"` : '';
            return`<a href="${window.fileViewHref?fileViewHref(_fdUrl):_fdUrl}"${window.fileLinkAttrs?fileLinkAttrs(_fdUrl,f.name):' target="_blank" rel="noopener"'} title="${esc(f.name)}"${_galClick}
                style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:0 0 8px;background:#fff;border:1px solid #e5e9ec;border-radius:10px;text-decoration:none;width:108px;flex:0 0 108px;overflow:hidden;">
                <div style="width:100%;height:96px;background:${isImgF(f)?'#fff':bg2};display:flex;align-items:center;justify-content:center;overflow:hidden;">${thumb}</div>
                <p style="color:#5b6670;font-size:11px;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:96px;width:100%;text-align:center;">${esc(f.name)}</p>
            </a>`;
        }).join('');
        const localFilesSec = localFiles.length
            ? `<div class="tp-card" style="padding:14px 16px 12px;overflow:hidden;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;font-size:15px;font-weight:500;color:#333;">
                    <i class="fas fa-paperclip" style="color:#2b8fd6;font-size:14px;"></i>Files: ${localFiles.length}
                    ${localFiles.length>1?`<a href="/api/local-task/${taskId}/files-zip" style="margin-left:auto;display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:500;color:#1a6fa8;text-decoration:none;" title="Download every file as one .zip"><i class="fas fa-file-zipper"></i>Download all</a>`:''}
                    <span style="${localFiles.length>1?'margin-left:14px;':'margin-left:auto;'}color:#9aa5ad;cursor:pointer;font-size:18px;line-height:1;" title="Attach file" onclick="document.getElementById('tp-file-input')&&document.getElementById('tp-file-input').click()">+</span>
                </div>
                <div id="tp-files-strip" style="position:relative;">
                    <div id="tp-files-row" style="display:flex;gap:8px;overflow:hidden;flex-wrap:nowrap;max-height:140px;">${localFileHtml}</div>
                    ${localFiles.length>5?`<div id="tp-files-fade" style="position:absolute;right:0;top:0;bottom:0;width:90px;background:linear-gradient(90deg,rgba(255,255,255,0),#fff 75%);display:flex;align-items:flex-end;justify-content:flex-end;padding-bottom:4px;"><span class="tp-lnk" onclick="tpFilesMore()" style="font-size:14px;">more</span></div>`:''}
                </div>
            </div>`
            : '';
        const hasFiles = !!(attachSec||localFiles.length);
        const filesSection=`<div id="tp-files-section" style="display:${hasFiles?'block':'none'};">
            ${attachSec||localFilesSec||sec(`${sLabel('fa-paperclip','Files')}<p style="color:#b0bec5;font-size:14px;margin:0;">No files attached yet. Drag files onto this panel to attach them.</p>`)}
        </div>`;

        /* Checklist section */
        const hasChecklist = (data.checklists||[]).length>0;
        const checklistSection=`<div id="tp-checklist-section" class="tp-card" style="display:${hasChecklist?'block':'none'};padding:14px 16px;">
            <p style="color:#9ca3af;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin:0 0 10px;display:flex;align-items:center;gap:6px;"><i class="fas fa-check-square" style="color:#0ea5e9;font-size:9px;"></i>Checklist</p>
            <div id="tp-cl-list-${taskId}" style="display:flex;flex-direction:column;gap:6px;margin-bottom:8px;"></div>
            <div style="display:flex;gap:6px;align-items:center;">
                <input id="tp-cl-input-${taskId}" type="text" placeholder="Add an item..." onkeydown="if(event.key==='Enter')tpClAdd(${taskId})"
                    style="flex:1;border:1.5px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:14px;color:#374151;outline:none;background:#fff;transition:border-color .15s;font-family:inherit;"
                    onfocus="this.style.borderColor='#0ea5e9'" onblur="this.style.borderColor='#e2e8f0'">
                <button onclick="tpClAdd(${taskId})" style="padding:6px 14px;border-radius:8px;background:#0ea5e9;border:none;color:#fff;font-size:12px;font-weight:600;cursor:pointer;transition:opacity .15s;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'"><i class="fas fa-plus" style="font-size:10px;"></i></button>
            </div>
        </div>`;

        /* Chips — only the ones that actually do something; highlighted while their block is showing */
        const chipDefs=[
            {k:'files',    label:'Files',        icon:'far fa-file',         on:hasFiles,               fn:`tpToggleSection('tp-files-section','files')`},
            {k:'check',    label:'Checklists',   icon:'far fa-check-square', on:hasChecklist,           fn:`tpToggleSection('tp-checklist-section','check')`},
            {k:'project',  label:'Project',      icon:'far fa-folder',       on:!!t.project?.name,      fn:`tpToggleRow('tp-row-project','project')`},
            {k:'members',  label:'Participants', icon:'far fa-user',         on:participants.length>0,  fn:`tpToggleRow('tp-row-member','members',${participants.length},'tp-drop-member-${taskId}')`},
            {k:'observers',label:'Observers',    icon:'far fa-eye',          on:observers.length>0,     fn:`tpToggleRow('tp-row-observer','observers',${observers.length},'tp-drop-observer-${taskId}')`},
        ];
        const tabBar=`<div style="display:flex;flex-wrap:wrap;gap:10px;margin:0 0 18px;">${chipDefs.map(c=>`<button type="button" id="tp-chip-${c.k}" class="tp-chip${c.on?' on':''}" onclick="${c.fn}"><i class="${c.icon}"></i>${c.label}</button>`).join('')}</div>`;

        return descSection+filesSection+checklistSection+infoCard+peopleCard+projectCard+tabBar;
    })();

    // ── Description expand check ──
    if (desc) {
        setTimeout(() => {
            const content = document.getElementById('tp-desc-content');
            const btn     = document.getElementById('tp-desc-btn');
            const fade    = document.getElementById('tp-desc-fade');
            if (content && btn && content.scrollHeight > content.clientHeight + 4) {
                btn.style.display  = 'block';
                fade.style.display = 'block';
            }
        }, 60);
    }

    // ── Bottom action bar ──
    const isCompleted  = t.status === 'completed';
    const isInProgress = t.status === 'in_progress';

    const startBtn    = (!isCompleted && !isInProgress) ? `<button class="tp-btn tp-btn-primary" onclick="tpSetStatusQuick(${taskId},'in_progress',this)">Start</button>` : '';
    const completeBtn = !isCompleted ? `<button class="tp-btn tp-btn-ghost" onclick="tpSetStatusQuick(${taskId},'completed',this)">Complete</button>` : '';
    const resumeBtn   = isCompleted  ? `<button class="tp-btn tp-btn-ghost" onclick="tpSetStatusQuick(${taskId},'new',this)">Resume</button>` : '';

    $('tp-left-footer').innerHTML = `
        <div style="display:flex;align-items:center;gap:10px;">
            ${resumeBtn}${startBtn}${completeBtn}
            <div style="position:relative;">
                <button class="tp-btn tp-btn-ghost" style="padding:0 14px;" onclick="tpToggleDropdown('tp-more-menu')"><i class="fas fa-ellipsis-h" style="font-size:14px;color:#6b7076;"></i></button>
                <div id="tp-more-menu" class="tp-people-dropdown" style="display:none;bottom:46px;left:0;min-width:170px;">
                    <div class="opt" style="color:#ef4444;" onclick="tpDeleteTask(${taskId})">
                        <i class="fas fa-trash" style="color:#ef4444;width:16px;"></i>Delete Task
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:6px;color:#8b9098;font-size:15px;" title="Observers"><i class="far fa-eye" style="font-size:16px;"></i>${observers.length}</div>`;

    // Load checklists from server data
    _tpChecklists[taskId] = (data.checklists || []);
    tpClRender(taskId);

    tpRenderLocalFeed(data, taskId);
    setTimeout(()=>{ const m=$('tp-messages'); m.scrollTop=m.scrollHeight; },80);
    $('tp-comment-footer').innerHTML=`
        <div id="tp-reply-bar" style="display:none;align-items:center;gap:10px;padding:9px 14px;margin-bottom:8px;background:#fff;border-radius:10px;border-left:4px solid #20a0e0;box-shadow:0 1px 3px rgba(0,0,0,.08);">
            <i class="fas fa-reply" style="color:#20a0e0;font-size:13px;flex-shrink:0;"></i>
            <div style="flex:1;min-width:0;"><div id="tp-reply-name" style="font-size:12.5px;font-weight:600;color:#20a0e0;"></div><div id="tp-reply-text" style="font-size:13px;color:#6b7680;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></div></div>
            <button type="button" onclick="tpCancelReply()" title="Cancel" style="background:none;border:none;color:#9aa5ad;font-size:19px;cursor:pointer;line-height:1;flex-shrink:0;">&times;</button>
        </div>
        <div id="tp-comment-box" style="position:relative;background:#fff;border-radius:14px;box-shadow:0 1px 4px rgba(0,0,0,.08);height:190px;display:flex;flex-direction:column;">
            <button type="button" onclick="document.getElementById('tp-file-input').click()" title="Attach file"
                    style="position:absolute;left:14px;top:15px;background:none;border:none;color:#9aa0a6;cursor:pointer;font-size:16px;padding:0;line-height:1;"><i class="fas fa-paperclip"></i></button>
            <textarea id="tp-comment-text" rows="4" placeholder="Type @ to mention a person…"
                style="flex:1;min-height:0;overflow-y:auto;width:100%;background:none;border:none;padding:14px 16px 6px 44px;color:#333;font-size:15px;resize:none;outline:none;line-height:1.5;font-family:inherit;box-sizing:border-box;"
                oninput="tpComposerState()"
                onkeydown="if(tpBbShortcut(event))return;if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();tpSubmitComment(${taskId});}"></textarea>
            <div id="tp-attach-preview" style="display:none;padding:6px 14px 4px;gap:8px;flex-wrap:wrap;"></div>
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:14px;padding:6px 14px 12px;">
                <button type="button" onclick="emojiToggle('tp-comment-text',this)" title="Emoji"
                        style="background:none;border:none;color:#9aa0a6;cursor:pointer;font-size:19px;padding:0;line-height:1;"><i class="far fa-smile"></i></button>
                <button type="button" id="tp-send-btn" onclick="tpSubmitComment(${taskId})" title="Send (Enter)"
                        style="width:36px;height:36px;border-radius:50%;background:#c5cad0;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s;"><i class="fas fa-paper-plane" style="font-size:14px;margin-left:-1px;"></i></button>
            </div>
            <input type="file" id="tp-file-input" multiple style="display:none"
                   onchange="uploadAndInsert('tp-comment-text','tp-file-input','tp-attach-preview')">
        </div>`;
    // The composer above is rebuilt fresh every time a task opens, so the @mention listener
    // (wired once at page load, when this textarea didn't exist yet) needs re-wiring each time.
    if (window.mentionAttach) window.mentionAttach('tp-comment-text');
}

/* ─── Bitrix-style chips + composer state ─────────────── */
window.tpComposerState = function(){
    const ta=$('tp-comment-text'), b=$('tp-send-btn'); if(!ta||!b) return;
    b.style.background = (ta.value||'').trim() ? '#00a8e8' : '#c5cad0';
};
// Ctrl/Cmd+B and Ctrl/Cmd+I — wrap the selected text in Bitrix's own [b]/[i] BBCode (parseMsg()
// already renders these as bold/italic). With nothing selected, just drops the empty tag pair
// with the cursor left in between, same as every other rich-text box.
window.tpBbShortcut = function(e) {
    const key = (e.key || '').toLowerCase();
    if (!(e.ctrlKey || e.metaKey) || (key !== 'b' && key !== 'i')) return false;
    e.preventDefault();
    const tag = key === 'b' ? 'b' : 'i';
    const ta = e.target;
    const start = ta.selectionStart, end = ta.selectionEnd;
    const selected = ta.value.slice(start, end);
    const wrapped = `[${tag}]${selected}[/${tag}]`;
    ta.setRangeText(wrapped, start, end, 'end');
    const cursor = selected ? start + wrapped.length : start + tag.length + 2;
    ta.selectionStart = ta.selectionEnd = cursor;
    tpComposerState();
    return true;
};
window.tpChipSet = function(k,on){ const c=document.getElementById('tp-chip-'+k); if(c) c.classList.toggle('on',on); };
window.tpToggleSection = function(id,k){
    const el=document.getElementById(id); if(!el) return;
    const show = el.style.display==='none';
    el.style.display = show ? 'block' : 'none';
    tpChipSet(k,show);
    if(show) tpTabScroll(id);
};
window.tpToggleRow = function(id,k,count,dropId){
    const row=document.getElementById(id); if(!row) return;
    if(dropId){                                   // Participants / Observers
        if(count>0){ tpTabPeople(dropId); return; }     // already has people → just open the picker
        const card=document.getElementById('tp-people-card');
        const show = row.style.display==='none';
        row.style.display = show ? 'flex' : 'none';
        if(card){ const other=[...card.children].some(c=>c!==row && c.style.display!=='none'); card.style.display=(show||other)?'block':'none'; }
        tpChipSet(k,show);
        if(show) setTimeout(()=>tpToggleDropdown(dropId),60);   // after the document click-away handler ran
    } else {                                      // Project
        const show = row.style.display==='none';
        row.style.display = show ? 'block' : 'none';
        tpChipSet(k,show);
    }
};

/* ─── tab navigation helpers ───────────────────────────── */
window.tpTabScroll = function(id) {
    const el = document.getElementById(id);
    const container = document.getElementById('tp-left-body');
    if (!el || !container) return;
    const rect = el.getBoundingClientRect();
    const cRect = container.getBoundingClientRect();
    container.scrollBy({top: rect.top - cRect.top - 12, behavior: 'smooth'});
};
window.tpTabPeople = function(dropId) {
    const card = document.getElementById('tp-people-card');
    const container = document.getElementById('tp-left-body');
    if (card && container) {
        const rect = card.getBoundingClientRect();
        const cRect = container.getBoundingClientRect();
        container.scrollBy({top: rect.top - cRect.top - 12, behavior: 'smooth'});
    }
    setTimeout(() => tpToggleDropdown(dropId), 280);
};

/* ─── checklist (AJAX) ─────────────────────────────────── */
const _tpChecklists = {};

function tpClRender(taskId) {
    const list = document.getElementById('tp-cl-list-' + taskId);
    if (!list) return;
    const items = _tpChecklists[taskId] || [];
    const done  = items.filter(i => i.is_complete).length;
    const pct   = items.length ? Math.round(done / items.length * 100) : 0;
    list.innerHTML = (items.length ? `
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <div style="flex:1;height:5px;background:#e2e8f0;border-radius:4px;overflow:hidden;">
                <div style="height:100%;width:${pct}%;background:#10b981;border-radius:4px;transition:width .3s ease;"></div>
            </div>
            <span style="font-size:11px;color:#6b7280;font-weight:600;white-space:nowrap;">${done}/${items.length}</span>
        </div>` : '') +
        items.map(item => `
        <div style="display:flex;align-items:center;gap:8px;padding:5px 0;">
            <input type="checkbox" ${item.is_complete ? 'checked' : ''} onchange="tpClToggle(${taskId},${item.id},this)"
                style="width:15px;height:15px;accent-color:#10b981;cursor:pointer;flex-shrink:0;">
            <span style="flex:1;font-size:13px;color:${item.is_complete ? '#9ca3af' : '#374151'};${item.is_complete ? 'text-decoration:line-through;' : ''}">${esc(item.text)}</span>
            <button onclick="tpClDelete(${taskId},${item.id},this)" style="background:none;border:none;color:#d1d5db;cursor:pointer;padding:2px 4px;border-radius:4px;transition:color .12s;line-height:1;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#d1d5db'"><i class="fas fa-times" style="font-size:10px;"></i></button>
        </div>`).join('');
}

window.tpClAdd = function(taskId) {
    const inp  = document.getElementById('tp-cl-input-' + taskId);
    const text = (inp.value || '').trim();
    if (!text) { inp.focus(); return; }
    inp.disabled = true;
    fetch(TP_LOCAL_URL + '/' + taskId + '/checklist', {
        method:'POST', headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json','Content-Type':'application/json'},
        body: JSON.stringify({text})
    }).then(r=>r.json()).then(d=>{
        if (d.ok) {
            if (!_tpChecklists[taskId]) _tpChecklists[taskId] = [];
            _tpChecklists[taskId].push(d.item);
            inp.value = '';
            tpClRender(taskId);
        }
    }).finally(()=>{ inp.disabled=false; inp.focus(); });
};

window.tpClToggle = function(taskId, itemId, cb) {
    fetch(TP_LOCAL_URL + '/' + taskId + '/checklist/' + itemId, {
        method:'PATCH', headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d=>{
        if (d.ok) {
            const item = (_tpChecklists[taskId]||[]).find(i=>i.id===itemId);
            if (item) item.is_complete = d.is_complete;
            tpClRender(taskId);
        }
    }).catch(()=>{ if(cb) cb.checked = !cb.checked; });
};

window.tpClDelete = function(taskId, itemId) {
    fetch(TP_LOCAL_URL + '/' + taskId + '/checklist/' + itemId, {
        method:'DELETE', headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}
    }).then(r=>r.json()).then(d=>{
        if (d.ok) {
            if (_tpChecklists[taskId]) _tpChecklists[taskId] = _tpChecklists[taskId].filter(i=>i.id!==itemId);
            tpClRender(taskId);
        }
    });
};

/* ─── real-time polling ────────────────────────────────── */
let _chatPollInterval = null;
let _pollFeedCount    = -1;
let _pollClHash       = '';
let _pollTaskHash     = '';

function _clHash(items) {
    return (items||[]).map(i=>i.id+':'+i.is_complete).join(',');
}
function _taskHash(data) {
    const t  = data.task       || {};
    const a  = data.assignee   || {};
    const ps = (data.participants||[]).map(p=>p.id).join(',');
    const os = (data.observers ||[]).map(o=>o.id).join(',');
    return [t.status,t.priority,t.deadline,t.title,t.description,
            a.id||'',ps,os, (t.project&&t.project.id)||''].join('|');
}

window.tpStartChatPoll = function(taskId) {
    tpStopChatPoll();
    _pollFeedCount = -1;
    _pollFeedSig   = '';
    _pollClHash    = _clHash(_tpChecklists[taskId]);
    _pollTaskHash  = '';
    _chatPollInterval = setInterval(function() {
        if (!_currentTaskId) { tpStopChatPoll(); return; }
        // Skip while the tab is backgrounded — this poll had no pause at all, so a task left
        // open in an inactive tab kept hitting the server every 3s indefinitely. Analysis of the
        // account's traffic found one browser session alone responsible for ~1.15GB/78% of a
        // day and a half's total bandwidth this way. The interval keeps ticking so it resumes
        // within 3s of the tab becoming visible again; we just skip the network call meanwhile.
        if (document.hidden) return;
        // While the realtime socket is up the server tells us the instant something changes
        // (see the rt:task listener below), so this only runs as a slow safety net.
        if (window.Realtime && Realtime.skip('tpPoll', 5)) return;
        tpPollOnce(taskId);
    }, 3000);
};

/* One refresh of the open task: comments/feed, checklist, and task fields — each redrawn only if it changed. */
let _pollFeedSig = '', _pollSeq = 0;
const _hashStr = str => { let h = 5381; for (let i = 0; i < str.length; i++) h = ((h << 5) + h + str.charCodeAt(i)) | 0; return h + ':' + str.length; };
window.tpPollOnce = function(taskId) {
    const seq = ++_pollSeq;
    return fetch(TP_LOCAL_URL + '/' + taskId + '?background=1', {
        headers: {'X-CSRF-TOKEN': TP_CSRF, 'Accept': 'application/json'}
    }).then(r => r.json()).then(data => {
        // a newer refresh started, or another task was opened meanwhile: this answer is stale
        if (seq !== _pollSeq || String(_currentTaskId) !== String(taskId)) return;

        /* feed / comments — also redrawn when a comment was edited or reacted to (same count, different content) */
        const feed = data.feed || [];
        const feedSig = _hashStr(JSON.stringify(feed));
        if (feed.length !== _pollFeedCount || feedSig !== _pollFeedSig) {
            _pollFeedCount = feed.length;
            _pollFeedSig   = feedSig;
            tpRenderLocalFeed(data, taskId);
        }

        /* checklist */
        const newClHash = _clHash(data.checklists);
        if (newClHash !== _pollClHash) {
            _pollClHash = newClHash;
            _tpChecklists[taskId] = data.checklists || [];
            tpClRender(taskId);
        }

        /* task metadata — status, priority, assignee, deadline, participants, observers, title, desc */
        const newTaskHash = _taskHash(data);
        if (_pollTaskHash && newTaskHash !== _pollTaskHash) {
            _pollTaskHash  = newTaskHash;
            _pollClHash    = _clHash(data.checklists);
            _pollFeedCount = feed.length;
            _pollFeedSig   = feedSig;
            tpRenderLocal(data);
        } else {
            _pollTaskHash = newTaskHash;
        }
    }).catch(() => {});
};

/* Realtime: someone else changed a task. Refresh it at once if it's the one open, and its kanban card if shown. */
let _rtTaskTimer = null;
window.addEventListener('rt:task', function (e) {
    const d = e.detail || {};
    if (d.by === window.ME_LOCAL_ID) return;            // our own action in this tab is already on screen
    if (typeof kbUpdateCard === 'function' && d.k === 'activity' && document.getElementById('kb-task-' + d.t)) {
        // several changes to one task arrive in a burst: refresh its card once, not once per change
        window._kbCardTimers = window._kbCardTimers || {};
        clearTimeout(window._kbCardTimers[d.t]);
        window._kbCardTimers[d.t] = setTimeout(() => kbUpdateCard(d.t), 500);
    }
    if (!_currentTaskId || String(d.t) !== String(_currentTaskId) || document.hidden) return;   // hidden: refreshed when the tab returns
    clearTimeout(_rtTaskTimer);
    _rtTaskTimer = setTimeout(() => tpPollOnce(_currentTaskId), 60);
});
window.addEventListener('rt:resync', function () { if (_currentTaskId && !document.hidden) tpPollOnce(_currentTaskId); });
document.addEventListener('visibilitychange', function () { if (!document.hidden && _currentTaskId) tpPollOnce(_currentTaskId); });
window.tpStopChatPoll = function() {
    if (_chatPollInterval) { clearInterval(_chatPollInterval); _chatPollInterval = null; }
};

/* ─── "Rahim created this task" card (Bitrix style) ────── */
window.tpCreatedCard = function(data, iso){
    const t=data.task||{}, creator=data.creator, assignee=data.assignee;
    const stLabel={new:'New',pending:'Pending',in_progress:'In Progress',reviewing:'Reviewing',paused:'Deferred',completed:'Completed'}[t.status]||t.status||'';
    let plain=(t.description||'').replace(/\[img\][\s\S]*?\[\/img\]/gi,' ').replace(/\[file name="[^"]*"\][\s\S]*?\[\/file\]/gi,' ').replace(/\[[^\]]*\]/g,' ').replace(/<[^>]+>/g,' ').replace(/&nbsp;/g,' ').replace(/[ \t]+/g,' ')
        .split('\n').map(x=>x.trim()).filter(Boolean).join('\n');
    if(plain.length>160) plain=plain.slice(0,160).trim()+'…';
    const dtxt=esc(plain).replace(/\n/g,'<br>');
    const row=(k,v)=>`<tr><td style="font-weight:700;padding:1px 22px 1px 0;white-space:nowrap;vertical-align:top;">${k}:</td><td style="padding:1px 0;vertical-align:top;">${v}</td></tr>`;
    return `<div style="display:flex;justify-content:flex-start;margin:4px 0;">
        <div style="max-width:716px;width:100%;background:rgba(255,255,255,.36);border-radius:10px;padding:8px 12px 6px;color:#1d2f2b;font-size:14px;line-height:1.45;">
            <div><span style="color:#1a4f8f;text-decoration:underline;">${esc(creator?creator.name:'Someone')}</span> created <span style="color:#1a4f8f;">this task</span>.</div>
            <div style="margin:6px 0 4px;border-left:3px solid #1ea4c1;padding:2px 0 2px 12px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;font-weight:700;color:#0d5f9c;"><span style="display:inline-flex;width:24px;height:24px;border-radius:50%;background:#1ea4c1;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-tasks" style="color:#fff;font-size:11px;"></i></span>${esc(t.title||'')}</div>
                <table style="border-collapse:collapse;font-size:14px;">
                    ${row('Status',esc(stLabel))}${row('Created by',esc(creator?creator.name:'—'))}${row('Assignee',esc(assignee?assignee.name:'—'))}${row('Deadline',t.deadline?fmtB24Short(t.deadline):'—')}${dtxt?row('Description',dtxt):''}
                </table>
            </div>
            <div style="text-align:right;font-size:11px;color:rgba(0,0,0,.42);">${fmtTimeOnly(iso)}</div>
        </div>
    </div>`;
};

/* ─── feed renderer (called on open + by poller) ──────── */
window.tpRenderLocalFeed = function(data, taskId) {
    const isCreatedNote = f => (f.type === 'activity' && f.action === 'created') || (f.isSystem && /created this task/i.test(f.text || f.content || ''));
    const feed = (data.feed || []).filter(f => !isCreatedNote(f));   // replaced by the creation card below
    const ppl = new Set([data.creator && data.creator.id, data.assignee && data.assignee.id,
        ...(data.participants || []).map(p => p.id), ...(data.observers || []).map(p => p.id)].filter(Boolean));
    $('tp-chat-title').textContent = 'Task chat';
    $('tp-chat-count').textContent = ppl.size + (ppl.size === 1 ? ' member' : ' members');
    const createdIso  = data.task && data.task.createdAt;
    const createdHead = createdIso ? chatDivider(createdIso) + tpCreatedCard(data, createdIso) : '';

    // spacer pushes messages to the bottom when few messages exist
    const _spacer = '<div style="flex:1;min-height:0;pointer-events:none;"></div>';

    if (feed.length || createdHead) {
        const localColors = ['#0ea5e9','#6366f1','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'];
        const localColor = name => localColors[(name||'').charCodeAt(0) % localColors.length];
        let lastDay2 = createdIso ? chatDayKey(createdIso) : '', lastAuthor2 = null;
        $('tp-messages').innerHTML = _spacer + createdHead + feed.map(f => {
            const iso = f.at || f.created_at || '';
            const day = chatDayKey(iso);
            const div = day !== lastDay2 ? (lastDay2 = day, chatDivider(iso)) : '';
            const time = fmtTimeOnly(iso);
            if (f.type === 'activity') {
                const authorName = typeof f.author === 'string' ? f.author : (f.author?.name || 'System');
                const fmtActVal = (v, field) => {
                    if(field === 'deadline' && v) {
                        // v is a naive Karachi wall-time string — parseAppDate() reads it as such
                        // (so every viewer sees the same time, whatever their device timezone).
                        if(parseAppDate(v)) return fmtDate(v) + ' ' + fmtTime(v);
                    }
                    return esc(v);
                };
                let actText = esc(authorName) + ' ';
                if (f.action) actText += f.action.replace(/_/g, ' ');
                if (f.field) actText += ' <span style="opacity:.7;">' + f.field + '</span>';
                if (f.old && f.new) actText += ' from <em>' + fmtActVal(f.old, f.field) + '</em> → <em>' + fmtActVal(f.new, f.field) + '</em>';
                else if (f.new) actText += ' → <em>' + fmtActVal(f.new, f.field) + '</em>';
                lastAuthor2 = null;
                return div + chatBubble({isSystem:true, text:actText, time});
            }
            if (f.isSystem) {
                lastAuthor2 = null;
                return div + chatBubble({isSystem:true, text:parseMsg(f.text||f.content||''), time});
            }
            const u = typeof f.author === 'object' ? f.author : {name: f.author || '?'};
            const isMine = u.id ? parseInt(u.id) === ME_LOCAL_ID : false;
            const showName = !isMine && u.name !== lastAuthor2;
            lastAuthor2 = u.name;
            const createdTs = iso ? Math.floor(new Date(iso).getTime()/1000) : 0;
            return div + chatBubble({isMine, name:u.name||'?', nameColor:localColor(u.name||''), text:parseMsg(f.text||f.content||''), raw:f.text||f.content||'', time, showName, files:f.files||[], msgId:f.id||null, reactions:f.reactions||null, myReactions:f.myReactions||null, parentPreview:f.parentPreview||null, parentId:f.parentId||null, createdTs, editedAt:f.editedAt||null});
        }).join('');
    } else {
        $('tp-messages').innerHTML = _spacer + `<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 0;"><i class="fas fa-comment-slash" style="font-size:28px;color:rgba(255,255,255,.55);margin-bottom:10px;"></i><p style="color:rgba(255,255,255,.85);font-size:13px;margin:0;">No comments yet — be the first!</p></div>`;
    }

    const seenEl = $('tp-seen-status');
    if (seenEl) seenEl.innerHTML = data.lastSeenBy ? tpSeenByHtml(data.lastSeenBy) : '';

    setTimeout(() => {
        const m = $('tp-messages');
        const nearBottom = m.scrollHeight - m.scrollTop - m.clientHeight < 120;
        if(nearBottom) m.scrollTop = m.scrollHeight;
        const imgs = [...m.querySelectorAll('img[style*="cursor:zoom-in"]')];
        if (imgs.length > 1 && window.registerGallery) {
            const gk = window.registerGallery(imgs.map(i => i.src));
            imgs.forEach((img, idx) => img.setAttribute('onclick', `imgLightbox(${gk},${idx})`));
        }
    }, 50);
};

/* ─── description expand/collapse ─────────────────────── */
window.tpToggleDesc = function() {
    const content  = document.getElementById('tp-desc-content');
    const btn      = document.getElementById('tp-desc-btn');
    const fade     = document.getElementById('tp-desc-fade');
    const expanded = content.style.maxHeight === 'none';
    if (expanded) {
        content.style.maxHeight = '280px';
        fade.style.display      = 'block';
        btn.innerHTML = 'Expand';
    } else {
        content.style.maxHeight = 'none';
        fade.style.display      = 'none';
        btn.innerHTML = 'Collapse';
    }
};

/* ─── status / priority setters ───────────────────────── */
window.tpSetStatus=function(taskId,value,el){
    document.querySelectorAll('#tp-left-body .tp-pill[onclick*="tpSetStatus"]').forEach(p=>{
        p.classList.remove('active');
        p.style.borderColor='transparent';
    });
    el.classList.add('active');
    el.style.borderColor=getComputedStyle(el).color;
    tpUpdateField(taskId,'status',value,()=>{ fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>tpRenderLocal(d)); });
};
window.tpSetPriority=function(taskId,value,el){
    document.querySelectorAll('#tp-left-body .tp-pill[onclick*="tpSetPriority"]').forEach(p=>{
        p.classList.remove('active');
        p.style.borderColor='transparent';
    });
    el.classList.add('active');
    el.style.borderColor=getComputedStyle(el).color;
    tpUpdateField(taskId,'priority',value);
};
/* ─── kanban card live update ──────────────────────────── */
function kbUpdateCard(taskId) {
    if (!document.getElementById('kb-col-overdue')) return; // not on kanban page
    fetch('{{ url("/api/kanban-task") }}/' + taskId, {headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}})
    .then(r=>r.json()).then(d=>{
        const card = document.getElementById('kb-task-' + taskId);
        if (!card) return;
        // Update priority/status badges inline
        const badges = card.querySelectorAll('span[style*="font-size:10px"]');
        const priColors = {low:['#e2e8f0','#475569'],medium:['#dbeafe','#1d4ed8'],high:['#ffedd5','#c2410c'],urgent:['#fee2e2','#b91c1c']};
        const stColors  = {new:['#f1f5f9','#334155','#cbd5e1'],in_progress:['#dbeafe','#1d4ed8','#bfdbfe'],reviewing:['#ede9fe','#6d28d9','#ddd6fe'],paused:['#fef3c7','#b45309','#fde68a'],completed:['#dcfce7','#166534','#bbf7d0']};
        if(badges[0]&&priColors[d.priority]){ badges[0].style.background=priColors[d.priority][0]; badges[0].style.color=priColors[d.priority][1]; badges[0].textContent=d.priority.toUpperCase(); }
        if(badges[1]&&stColors[d.status])  { const sc=stColors[d.status]; badges[1].style.background=sc[0]; badges[1].style.color=sc[1]; badges[1].style.borderColor=sc[2]; badges[1].textContent=d.status.replace('_',' ').replace(/\b\w/g,c=>c.toUpperCase()); }
        // The responsible person's avatar on the card
        const asg = card.querySelector('.kb-assignee');
        if (asg) {
            asg.textContent = '';
            if (d.assignee) {
                const im = document.createElement('img');
                im.src = d.assignee.avatar || ''; im.title = d.assignee.name || ''; im.alt = '';
                im.style.cssText = 'width:22px;height:22px;border-radius:50%;object-fit:cover;';
                asg.appendChild(im);
            }
        }
        // Move card to correct column
        const targetCol = document.getElementById('kb-col-' + d.col);
        if (targetCol && card.parentElement !== targetCol) {
            card.parentElement.removeChild(card);
            targetCol.insertBefore(card, targetCol.firstChild);
            // Update counters
            document.querySelectorAll('[id^="kb-col-"]').forEach(col=>{
                const key = col.id.replace('kb-col-','');
                const cnt = document.getElementById('kb-count-' + key);
                if (cnt) cnt.textContent = col.querySelectorAll('[data-task-id]').length;
            });
        }
    }).catch(()=>{});
}

window.tpSetStatusQuick=function(taskId,value){ tpUpdateField(taskId,'status',value,()=>{ fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); kbUpdateCard(taskId); }); }); };
window.tpSetStatus2=function(taskId,value){ tpUpdateField(taskId,'status',value,()=>{ fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); kbUpdateCard(taskId); }); }); };
window.tpSetPriority2=function(taskId,value){ tpUpdateField(taskId,'priority',value,()=>{ fetch(TP_LOCAL_URL+'/'+taskId,{headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{ tpRenderLocal(d); kbUpdateCard(taskId); }); }); };
window.tpCopyTaskId=function(id,btn){ navigator.clipboard.writeText('#'+id).then(()=>{ btn.innerHTML='<i class="fas fa-check" style="color:#10b981;"></i>'; setTimeout(()=>{ btn.innerHTML='<i class="fas fa-copy"></i>'; },1200); }); };

window.tpDeleteTask = function(taskId) {
    if (typeof appDeleteConfirm !== 'function') { if (!confirm('Delete this task?')) return; }
    appDeleteConfirm(TP_TASKS_URL + '/' + taskId, function() {
        tpClose();
        setTimeout(function() { location.reload(); }, 200);
    });
};

/* ─── edit task — opens the full create-task panel ────── */
window.tpEditOpenFull = function(taskId, data) {
    if (!window.openTaskModal) { tpEditOpen(taskId, data); return; }

    const t       = data.task         || {};
    const assignee= data.assignee     || null;
    const parts   = data.participants || [];
    const obs     = data.observers    || [];

    // Plain text extractor for textarea (parseDescText returns display HTML)
    const descToPlain = raw => {
        if (!raw) return '';
        const keep = [];       // [img] markers stay in the text, at the place they were put
        return raw
            .replace(/\[img\][\s\S]*?\[\/img\]/g, m => '\u0001' + (keep.push(m) - 1) + '\u0002')
            .replace(/\[file name="[^"]*"\][\s\S]*?\[\/file\]/g,'')
            .replace(/&amp;/gi,'&').replace(/&lt;/gi,'<').replace(/&gt;/gi,'>').replace(/&nbsp;/gi,' ').replace(/&quot;/gi,'"')
            .replace(/<br\s*\/?>/gi,'\n')
            .replace(/<[^>]+>/g,'')
            .replace(/\[\/?\w[^\]]*\]/g,'')
            .trim()
            .replace(/\u0001(\d+)\u0002/g, (m, i) => keep[+i]);
    };

    // Pre-fill form fields
    const titleEl = document.getElementById('nt-title-input');
    const descEl  = document.getElementById('nt-desc-ta');
    if (titleEl) titleEl.value = t.title || '';
    if (descEl)  descEl.value  = descToPlain(t.description || '');

    if (window.ntSetAttachments) {
        const re = /\[img\]([\s\S]*?)\[\/img\]|\[file name="([^"]*)"\]([\s\S]*?)\[\/file\]/g;
        const attList = []; let m;
        while((m = re.exec(t.description||'')) !== null){
            if(m[1]!==undefined) attList.push({name: m[1].trim().split('/').pop(), url: m[1].trim()});
            else attList.push({name: m[2], url: m[3].trim(), file: true});
        }
        ntSetAttachments(attList);
    }

    const sPill = document.querySelector(`.nt-pill[data-group="status"][data-val="${t.status}"]`);
    if (sPill && window.ntSetPill) ntSetPill(sPill, 'status');

    const pPill = document.querySelector(`.nt-pill[data-group="priority"][data-val="${t.priority}"]`);
    if (pPill && window.ntSetPill) ntSetPill(pPill, 'priority');

    if (window.ntSetDeadline) ntSetDeadline(t.deadline || null);

    if (window.ntPickAssignee) {
        if (assignee) {
            const colors=['#6366f1','#0ea5e9','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'];
            const bg = colors[(assignee.name||'').charCodeAt(0) % colors.length];
            ntPickAssignee(assignee.id, assignee.avatar || '', assignee.name, bg, (assignee.name||'?').charAt(0).toUpperCase());
        } else {
            ntPickAssignee(0,'','');
        }
    }

    document.querySelectorAll('#nt-participants-opts input[type="checkbox"]').forEach(cb => {
        cb.checked = parts.some(p => String(p.id) === cb.value);
    });
    if (window.ntUpdateParticipantsTrigger) ntUpdateParticipantsTrigger();

    document.querySelectorAll('#nt-observers-opts input[type="checkbox"]').forEach(cb => {
        cb.checked = obs.some(o => String(o.id) === cb.value);
    });
    if (window.ntUpdateObserversTrigger) ntUpdateObserversTrigger();

    const projSel = document.querySelector('#nt-form select[name="project_id"]');
    if (projSel) projSel.value = t.project ? t.project.id : '';

    // After save: the form calls closeTaskModal() (wrapped below), which re-opens the panel with fresh data
    if (window.ntEnterEditMode) {
        ntEnterEditMode(taskId, TP_TASKS_URL + '/' + taskId, function() {
            kbUpdateCard(taskId);
        });
    }

    // Close task panel so edit modal is unobstructed
    tpClose(false);

    // On cancel (closeTaskModal called without save): re-open task panel
    const origClose = window.closeTaskModal;
    window.closeTaskModal = function() {
        window.closeTaskModal = origClose;
        if (origClose) origClose();
        tpOpen('local', taskId);
    };

    // Suppress draft restore + open modal
    const origRestore = window.ntRestoreDraft;
    window.ntRestoreDraft = function() {};
    openTaskModal();
    setTimeout(function(){ window.ntRestoreDraft = origRestore; }, 200);
};

/* ─── edit task modal (simple fallback) ───────────────── */
let _tpEditTaskId = null, _tpEditEmployees = [];

window.tpEditOpen = function(taskId, data) {
    _tpEditTaskId = taskId;
    _tpEditEmployees = data.employees || [];
    const t = data.task || {};

    document.getElementById('tpe-title').value   = t.title       || '';
    document.getElementById('tpe-desc').value    = parseDescText(t.description || '');
    document.getElementById('tpe-status').value  = t.status      || 'new';
    document.getElementById('tpe-priority').value= t.priority    || 'medium';
    document.getElementById('tpe-deadline').value= t.deadline ? fmtLocal(t.deadline) : '';

    const sel = document.getElementById('tpe-assigned');
    sel.innerHTML = '<option value="">Unassigned</option>' +
        _tpEditEmployees.map(e =>
            `<option value="${e.id}"${e.id == t.assigned_to ? ' selected' : ''}>${esc(e.name)}</option>`
        ).join('');

    document.getElementById('tp-edit-modal').style.display = 'flex';
    document.getElementById('tpe-title').focus();
};
window.tpEditClose = function() {
    document.getElementById('tp-edit-modal').style.display = 'none';
};
window.tpEditSubmit = function() {
    const taskId = _tpEditTaskId;
    if (!taskId) return;
    const title = document.getElementById('tpe-title').value.trim();
    if (!title) { document.getElementById('tpe-title').focus(); return; }

    const body = {
        title,
        description: document.getElementById('tpe-desc').value,
        status:      document.getElementById('tpe-status').value,
        priority:    document.getElementById('tpe-priority').value,
        assigned_to: document.getElementById('tpe-assigned').value || null,
        deadline:    document.getElementById('tpe-deadline').value || null,
    };
    const btn = document.getElementById('tpe-save-btn');
    btn.disabled = true; btn.style.opacity = '.6';

    fetch(TP_TASKS_URL + '/' + taskId, {
        method: 'PUT',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},
        body: JSON.stringify(body),
    }).then(r => r.json()).then(resp => {
        if (resp.success) {
            tpEditClose();
            fetch(TP_LOCAL_URL + '/' + taskId, {headers:{'X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'}})
                .then(r => r.json()).then(d => { tpRenderLocal(d); tpStartChatPoll(taskId); kbUpdateCard(taskId); });
        } else {
            showToast(resp.message || 'Could not save changes.');
        }
    }).catch(() => showToast('Could not save changes.'))
    .finally(() => { btn.disabled = false; btn.style.opacity = '1'; });
};

/* ─── submit comment ───────────────────────────────────── */
window.tpSubmitComment=function(taskId, opts){
    opts = opts || {};
    const ta=$('tp-comment-text');
    const txt=(ta.value||'').trim();

    if (window._tpEditingId) {
        // the comment's attachments stay (unless removed with the x in the edit bar); the box holds only its text
        const keptTags = window._tpEditTags || [];
        const newRaw = keptTags.length ? keptTags.join('\n') + (txt ? '\n' + txt : '') : txt;
        if (!newRaw) { showToast('Nothing left in this comment. Use Delete to remove the whole comment.'); return; }
        if (msgTooLong(newRaw.length)) return;
        const id = window._tpEditingId;
        tpCancelEdit();
        fetch('/api/local-task/comments/'+id, {
            method:'PATCH',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},
            body: JSON.stringify({content: newRaw}),
        }).then(r=>r.json()).then(resp=>{
            if (resp?.error || resp?.errors) { showToast(resp.error === 'Too late to edit' ? 'Too late to edit this comment.' : 'Could not edit the comment.'); return; }
            const row = document.querySelector(`#tp-messages [data-msg-id="${id}"]`);
            const t = row?.querySelector('[data-raw]');
            if (t) {
                t.dataset.raw = newRaw;
                t.innerHTML = parseMsg(newRaw);
                const meta = t.parentElement.querySelector('div[style*="text-align:right"]');
                if (meta && !meta.querySelector('.tp-edited')) meta.insertAdjacentHTML('afterbegin', '<span class="tp-edited" style="font-size:11px;color:rgba(0,0,0,.4);margin-right:4px;font-style:italic;">edited</span>');
            }
        }).catch(()=>showToast('Could not edit the comment.'));
        return;
    }

    if (window.uploadGuard && uploadGuard('tp-comment-text')) return;     // a file is still going up: it would be left out
    const attachTags=window.getAttachmentTags?window.getAttachmentTags('tp-comment-text'):'';
    if(!txt&&!attachTags){ ta.focus(); return; }
    const mentions=window._mentionCollect?window._mentionCollect('tp-comment-text'):[];
    // Attachment(s) first, caption below — matches how every other chat app shows a captioned photo.
    const fullContent=attachTags?attachTags+(txt?'\n'+txt:''):txt;
    if (msgTooLong(fullContent.length)) return;     // checked before anything is cleared or disabled
    const parentId=window._tpReplyToId||null;
    const btn=$('tp-comment-footer').querySelector('button[onclick*="tpSubmitComment"]');
    if(btn){btn.disabled=true;btn.style.opacity='.5';}
    // the comment shows at once, faded with "Sending…", and is swapped for the real one when the server has it
    // (a send started from the drop/paste popup already has its own "sending" bubble there)
    let echo=null;
    if(!opts.noEcho){
        const tmp=document.createElement('div');
        tmp.innerHTML=chatBubble({isMine:true, text:parseMsg(fullContent), raw:fullContent, time:fmtTimeOnly(new Date()), showName:false, msgId:null});
        echo=tmp.firstElementChild;
        if(echo){
            echo.style.opacity='.65';
            const tk=echo.querySelector('.fa-check-double');
            if(tk) tk.outerHTML='<span style="font-size:11px;color:#5a8a6a;white-space:nowrap;margin-left:3px;"><i class="far fa-clock" style="margin-right:3px;"></i>Sending…</span>';
            const ph0=$('tp-messages').querySelector('[style*="comment-slash"]'); if(ph0) ph0.closest('div').remove();
            $('tp-messages').appendChild(echo); $('tp-messages').scrollTop=$('tp-messages').scrollHeight;
        }
    }
    return fetch(TP_LOCAL_URL+'/'+taskId+'/comment',{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},
        body:JSON.stringify({content:fullContent, mentions, parent_id:parentId}),
    }).then(r=>r.json()).then(resp=>{
        // A rejected comment comes back as JSON with errors and no `comment` — don't clear the box and
        // append a fake "sent" bubble for something the server never saved (it used to do exactly that).
        if(!resp||!resp.comment){ if(echo) echo.remove(); showToast((resp&&resp.errors&&resp.errors.content&&/greater than/.test(resp.errors.content[0])) ? 'Comment too long — the limit is '+window.MSG_MAX.toLocaleString()+' characters.' : 'Could not send comment.'); return; }
        ta.value=''; tpComposerState();
        if(window.clearAttachments) window.clearAttachments('tp-comment-text','tp-attach-preview');
        tpCancelReply();
        const now=new Date(), time=fmtTimeOnly(now); // app-timezone, same as the feed re-render
        const el=document.createElement('div');
        el.innerHTML=chatBubble({isMine:true, text:parseMsg(fullContent), raw:fullContent, time, showName:false, msgId:resp?.comment?.id||null});
        const msgs=$('tp-messages');
        // remove "no comments" placeholder if present
        const ph=msgs.querySelector('[style*="comment-slash"]'); if(ph) ph.closest('div').remove();
        if(echo) echo.remove();
        msgs.appendChild(el.firstElementChild); msgs.scrollTop=msgs.scrollHeight;
    }).catch(()=>{ if(echo) echo.remove(); showToast('Could not send comment.'); }).finally(()=>{ if(btn){btn.disabled=false;btn.style.opacity='1';} });
};

// The drop/paste attach modal (layouts/app.blade.php) lives in a completely separate <script>
// scope and can't see this file's own `let _currentTaskId` — it can only reach it through a
// window-level function like this one. Without it, tgt.send() for 'tp-comment-text' silently
// no-ops every time (typeof _currentTaskId is 'undefined' from that other scope), so a dropped
// file just sits as a pending attachment instead of actually sending.
window.tpCurrentTaskId = function () { return _currentTaskId; };
window.tpSubmitCurrentComment = function () { if (_currentTaskId) return tpSubmitComment(_currentTaskId, { noEcho: true }); };

/* ─── reply / like / more menu for a comment (Bitrix style) ────── */
window.tpStartReply = function(msgId) {
    const row = document.querySelector(`#tp-messages [data-msg-id="${msgId}"]`);
    if (!row) return;
    const raw = row.querySelector('[data-raw]')?.dataset.raw || '';
    const author = row.dataset.author || 'Someone';
    const preview = raw.replace(/\[img\][\s\S]*?\[\/img\]/g,'[image]').replace(/\[file name="[^"]*"\][\s\S]*?\[\/file\]/g,'[file]').replace(/\[voice[^\]]*\][\s\S]*?\[\/voice\]/g,'[voice]').replace(/\[\/?\w[^\]]*\]/g,'').trim().slice(0,100);
    window._tpReplyToId = msgId;
    const bar = document.getElementById('tp-reply-bar');
    if (bar) {
        bar.style.display = 'flex';
        const n = document.getElementById('tp-reply-name'), t = document.getElementById('tp-reply-text');
        if (n) n.textContent = author;
        if (t) t.textContent = preview || '(attachment)';
    }
    const ta = document.getElementById('tp-comment-text'); if (ta) ta.focus();
};
window.tpCancelReply = function() {
    window._tpReplyToId = null;
    const bar = document.getElementById('tp-reply-bar'); if (bar) bar.style.display = 'none';
};
window._tpEditingId = null;
window.tpStartEdit = function(msgId) {
    const row = document.querySelector(`#tp-messages [data-msg-id="${msgId}"]`);
    const raw = row?.querySelector('[data-raw]')?.dataset.raw || '';
    if (!raw) return;
    tpCancelReply();
    window._tpEditingId = msgId;
    // attachments ([img] / [file] / [voice] tags) are kept aside and shown as chips; the box holds just the text
    const tagRe = /\[img\][\s\S]*?\[\/img\]|\[file name="[^"]*"\][\s\S]*?\[\/file\]|\[voice[^\]]*\][\s\S]*?\[\/voice\]/g;
    window._tpEditTags = raw.match(tagRe) || [];
    const bodyText = raw.replace(tagRe, '').replace(/^\s+|\s+$/g, '');
    const ta = document.getElementById('tp-comment-text');
    if (ta) { ta.value = bodyText; ta.focus(); ta.selectionStart = ta.selectionEnd = ta.value.length; tpComposerState(); }
    let bar = document.getElementById('tp-edit-bar');
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'tp-edit-bar';
        bar.style.cssText = 'display:flex;align-items:center;gap:10px;padding:9px 14px;margin-bottom:8px;background:#fff;border-radius:10px;border-left:4px solid #20a0e0;box-shadow:0 1px 3px rgba(0,0,0,.08);';
        bar.innerHTML = '<i class="fas fa-pen" style="color:#20a0e0;font-size:13px;flex-shrink:0;"></i><span style="flex:1;min-width:0;"><span style="display:block;font-size:12.5px;font-weight:600;color:#20a0e0;">Editing comment</span><span id="tp-edit-snip" style="display:block;font-size:13px;color:#6b7680;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span></span><button type="button" onclick="tpCancelEdit()" title="Cancel" style="background:none;border:none;color:#9aa5ad;font-size:19px;cursor:pointer;line-height:1;flex-shrink:0;">&times;</button>';
        const footer = document.getElementById('tp-comment-footer');
        footer.insertBefore(bar, footer.firstChild);
    }
    bar.style.display = 'flex';
    const snip = document.getElementById('tp-edit-snip');
    if (snip) snip.textContent = bodyText.replace(/\s+/g, ' ').slice(0, 120);
    tpRenderEditTags();
};
// the comment's attachments while editing: each can be taken off with its x (applies when you send the edit)
window.tpRenderEditTags = function() {
    let box = document.getElementById('tp-edit-atts');
    const bar = document.getElementById('tp-edit-bar');
    if (!bar) return;
    if (!box) {
        box = document.createElement('div');
        box.id = 'tp-edit-atts';
        box.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;';
        const holder = bar.querySelector('span[style*="flex:1"]') || bar;
        holder.appendChild(box);
    }
    const tags = window._tpEditTags || [];
    const label = t => {
        let m = t.match(/^\[file name="([^"]*)"\]/); if (m) return m[1] || 'file';
        if (/^\[img\]/.test(t)) { try { return decodeURIComponent((t.replace(/^\[img\]|\[\/img\]$/g, '').split('?')[0].split('/').pop()) || 'image'); } catch (e) { return 'image'; } }
        return 'voice note';
    };
    box.innerHTML = tags.map((t, i) => '<span style="display:inline-flex;align-items:center;gap:6px;max-width:220px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:14px;padding:2px 4px 2px 9px;font-size:11.5px;color:#334155;">'
        + '<i class="fas fa-paperclip" style="font-size:10px;color:#64748b;"></i><span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(label(t)) + '</span>'
        + '<button type="button" onclick="tpDropEditTag(' + i + ')" title="Remove this attachment" style="border:none;background:none;cursor:pointer;color:#94a3b8;font-size:13px;line-height:1;padding:1px 5px;">&times;</button></span>').join('');
};
window.tpDropEditTag = function(i) {
    if (!window._tpEditTags) return;
    window._tpEditTags.splice(i, 1);
    tpRenderEditTags();
};
window.tpCancelEdit = function() {
    window._tpEditingId = null;
    window._tpEditTags = [];
    const _ab = document.getElementById('tp-edit-atts'); if (_ab) _ab.innerHTML = '';
    const ta = document.getElementById('tp-comment-text'); if (ta) { ta.value = ''; tpComposerState(); }
    const bar = document.getElementById('tp-edit-bar'); if (bar) bar.style.display = 'none';
};
window.tpLikeClick = async function(e, btn, msgId, emoji) {
    if (e) e.stopPropagation();
    if (btn) btn.style.opacity = '0.5';
    try {
        const r = await fetch(`/api/local-task/comments/${msgId}/react`, {
            method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':TP_CSRF,'Accept':'application/json'},
            body: JSON.stringify({emoji: emoji || '👍'}),
        });
        const d = await r.json();
        const rxnEl = document.getElementById('tp-rxn-'+msgId);
        if (rxnEl && window.MsgUX) {
            const rxns = d.reactions || {};
            const myR  = Object.keys(rxns).filter(k => (rxns[k]||[]).includes(ME_LOCAL_ID));
            rxnEl.innerHTML = MsgUX.pills(rxns, ME_LOCAL_ID, 'tpLikeClick', msgId);
            rxnEl.style.display = Object.keys(rxns).length ? 'flex' : 'none';
            rxnEl.style.flexWrap = 'wrap'; rxnEl.style.gap = '4px'; rxnEl.style.marginTop = '4px';
        }
    } catch(err) {}
    if (btn) btn.style.opacity = '';
};
let _tpCtxId = null;
window.tpCommentCtx = function(e, btn, msgId, isMine, createdTs) {
    if (e) e.stopPropagation();
    let menu = document.getElementById('tp-comment-ctx');
    if (!menu) {
        menu = document.createElement('div');
        menu.id = 'tp-comment-ctx';
        menu.style.cssText = 'display:none;position:fixed;z-index:9999;background:#fff;border-radius:9px;padding:4px 0;min-width:150px;box-shadow:0 8px 28px rgba(0,0,0,.12);';
        document.body.appendChild(menu);
        menu.addEventListener('click', function(ev){
            const item = ev.target.closest('[data-action]'); if (!item) return;
            const action = item.dataset.action, id = _tpCtxId;
            menu.style.display = 'none';
            if (!id) return;
            if (action === 'reply') window.tpStartReply(id);
            else if (action === 'edit') window.tpStartEdit(id);
            else if (action === 'delete') {
                appDeleteConfirm('/api/local-task/comments/' + id, function () {
                    const r = document.querySelector(`#tp-messages [data-msg-id="${id}"]`);
                    if (r) r.remove();
                }, { title: 'Delete comment', text: 'Delete this comment and its attachments?', note: 'This cannot be undone.' });
            }
            else if (action === 'copy') {
                const row = document.querySelector(`#tp-messages [data-msg-id="${id}"]`);
                const raw = row?.querySelector('[data-raw]')?.dataset.raw || '';
                if (navigator.clipboard) navigator.clipboard.writeText(raw).catch(()=>{});
            }
        });
        document.addEventListener('click', function(ev){ if (!ev.target.closest('#tp-comment-ctx') && !ev.target.closest('.chat-action-btn')) menu.style.display = 'none'; });
    }
    _tpCtxId = msgId;
    const row = document.querySelector(`#tp-messages [data-msg-id="${msgId}"]`);
    const raw = row?.querySelector('[data-raw]')?.dataset.raw || '';
    const canEdit = isMine && (Date.now()/1000 - (createdTs||0)) < 86400;
    const canDelete = isMine || window.TP_IS_ADMIN;
    menu.innerHTML = `<div class="chat-ctx-item" data-action="reply"><span>Reply</span><i class="fas fa-quote-right"></i></div>` +
        `<div class="chat-ctx-item" data-action="copy"><span>Copy</span><i class="far fa-copy"></i></div>` +
        (canEdit ? `<div class="chat-ctx-item" data-action="edit"><span>Edit</span><i class="fas fa-pen"></i></div>` : '') +
        (canDelete ? `<div class="chat-ctx-item" data-action="delete" style="color:#ef4444;"><span>Delete</span><i class="far fa-trash-can"></i></div>` : '');
    menu.style.display = 'block';
    const r = btn.getBoundingClientRect(), mW = menu.offsetWidth||150, mH = menu.offsetHeight||90;
    let x = r.left + r.width/2 - mW/2, y = r.bottom + 6;
    if (y + mH > window.innerHeight - 8) y = r.top - mH - 6;
    x = Math.max(8, Math.min(x, window.innerWidth - mW - 8)); y = Math.max(8, y);
    menu.style.left = x + 'px'; menu.style.top = y + 'px';
};

// ── Drag-and-drop on comments area only ──
(function() {
    var zone    = document.getElementById('tp-right');
    var overlay = document.getElementById('tp-drop-overlay');
    if (!zone || !overlay) return;

    function hideOverlay() { overlay.style.display = 'none'; }

    zone.addEventListener('dragenter', function(e) {
        if (!e.dataTransfer || !Array.from(e.dataTransfer.types).includes('Files')) return;
        e.preventDefault();
        overlay.style.display = 'flex';
    });

    zone.addEventListener('dragleave', function(e) {
        // Only hide when cursor truly leaves the zone (not just moves to a child)
        if (!e.relatedTarget || !zone.contains(e.relatedTarget)) hideOverlay();
    });

    zone.addEventListener('dragover', function(e) {
        if (!e.dataTransfer || !Array.from(e.dataTransfer.types).includes('Files')) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
    });

    zone.addEventListener('drop', async function(e) {
        e.preventDefault();
        hideOverlay();
        var files = Array.from(e.dataTransfer.files);
        if (!files.length) return;
        var ta = document.getElementById('tp-comment-text');
        if (!ta) { showToast('Open a task first to attach files.'); return; }
        for (var i = 0; i < files.length; i++) {
            await window.uploadFileDirect(files[i], 'tp-comment-text', 'tp-attach-preview');
        }
    });

    // Fallback: ESC or drop outside browser — hide overlay
    document.addEventListener('dragend', hideOverlay);
    document.addEventListener('drop', function(e) { if (!zone.contains(e.target)) hideOverlay(); });
})();

})();
</script>
