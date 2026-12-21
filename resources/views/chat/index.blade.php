@extends('layouts.app')
@section('title', 'Messenger')
@section('page-title', 'Messenger')

@section('content')
<script>
// Remove main padding so chat fills the full content area
document.addEventListener('DOMContentLoaded', function() {
    const mc = document.getElementById('main-content');
    if (mc) { mc.style.overflow = 'hidden'; mc.style.height = 'var(--vh100, 100vh)'; mc.style.minHeight = 'unset'; }
    const main = document.querySelector('#main-content main');
    if (main) { main.style.padding = '0'; main.style.overflow = 'hidden'; main.style.display = 'flex'; main.style.flexDirection = 'column'; main.style.flex = '1'; main.style.minHeight = '0'; }
});
</script>
{{-- Fill the full available height --}}
<div id="cp-wrap" style="display:flex;flex:1;min-height:0;overflow:hidden;">

    {{-- ═══ LEFT: Conversation list ═══ --}}
    <div id="cp-left" style="width:400px;flex-shrink:0;display:flex;flex-direction:column;background:#fff;border-right:1px solid #e2e8f0;">

        {{-- Search bar: new group · filter · search · new chat (Bitrix style) --}}
        <div style="padding:14px 14px 12px;display:flex;align-items:center;gap:10px;flex-shrink:0;background:#fff;">
            <button onclick="cpNewGroup()" title="New group chat" style="width:40px;height:40px;border-radius:50%;background:#e8f6fd;border:none;color:#0a9bd8;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-users" style="font-size:15px;"></i></button>
            <div style="flex:1;min-width:0;display:flex;align-items:center;background:#eef2f4;border-radius:20px;padding:0 14px;gap:8px;height:38px;">
                <i class="fas fa-search" style="font-size:13px;color:#8b98a3;"></i>
                <input type="text" id="cp-search" placeholder="Find employee or chat"
                       oninput="cpFilterConvs(this.value)"
                       style="background:none;border:none;outline:none;color:#1e293b;font-size:14px;width:100%;font-family:inherit;">
            </div>
            <button onclick="cpNewDirect()" title="New message" style="width:40px;height:40px;border-radius:50%;background:#e8f6fd;border:none;color:#0a9bd8;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="far fa-pen-to-square" style="font-size:16px;"></i></button>
        </div>

        {{-- Conversation list --}}
        <div id="cp-conv-list" style="flex:1;overflow-y:auto;">
            <div style="padding:40px 16px;text-align:center;color:#94a3b8;font-size:12px;">
                <i class="fas fa-spinner fa-spin" style="display:block;font-size:22px;margin-bottom:10px;"></i>Loading...
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT: Active conversation ═══ --}}
    <div id="cp-right" style="flex:1;display:flex;flex-direction:column;background:#f8fafc;min-width:0;position:relative;">

        {{-- Drag-and-drop overlay --}}
        <div id="cp-drop-overlay"
             style="display:none;position:absolute;inset:0;z-index:999;background:rgba(5,10,40,.72);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:3px dashed rgba(0,212,232,.85);pointer-events:none;flex-direction:column;align-items:center;justify-content:center;gap:20px;">
            <div style="width:90px;height:90px;border-radius:50%;background:rgba(0,212,232,.2);border:2px solid rgba(0,212,232,.45);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-cloud-upload-alt" style="font-size:36px;color:#00D4E8;"></i>
            </div>
            <div style="text-align:center;">
                <p style="color:#fff;font-size:20px;font-weight:800;margin:0 0 8px;letter-spacing:.3px;">Drop files to attach</p>
                <p style="color:rgba(255,255,255,.65);font-size:13px;margin:0;">Images, PDF, DOCX, XLS and more</p>
            </div>
        </div>

        {{-- Empty state --}}
        <div id="cp-right-empty" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(180deg,#ececec 0%,#f3eeec 60%,#f8ebe6 100%);">
            <div style="position:relative;width:150px;height:120px;margin-bottom:26px;">
                <div style="position:absolute;left:0;top:14px;width:118px;height:88px;border-radius:14px;background:linear-gradient(135deg,#cfe6fb,#e6f2fd);box-shadow:0 6px 16px rgba(80,140,200,.25);"></div>
                <div style="position:absolute;left:14px;top:0;width:34px;height:30px;border-radius:9px;background:#6fd6a8;display:flex;align-items:center;justify-content:center;"><i class="fas fa-filter" style="color:#fff;font-size:13px;"></i></div>
                <div style="position:absolute;right:0;top:34px;width:70px;height:72px;border-radius:38px 38px 30px 30px;background:linear-gradient(180deg,#ffd0cf,#ff9f9c);box-shadow:0 6px 14px rgba(255,120,120,.3);display:flex;align-items:center;justify-content:center;"><i class="far fa-face-smile" style="color:#7a3b3b;font-size:24px;"></i></div>
            </div>
            <p style="font-size:20px;margin:0 0 10px;font-weight:500;color:#5c6670;">Select a chat to start communicating</p>
            <p style="font-size:13px;margin:0 0 12px;color:#8a949c;">or</p>
            <button onclick="cpNewDirect()" style="background:none;border:1px solid #d3d8dc;border-radius:22px;padding:10px 22px;color:#2067b0;font-size:14px;font-weight:500;cursor:pointer;">Invite users</button>
        </div>

        {{-- Header --}}
        <div id="cp-right-head" style="display:none;padding:12px 22px;border-bottom:1px solid #e9edf0;align-items:center;gap:14px;background:#fff;flex-shrink:0;">
            <div id="cp-rh-avatar" style="width:44px;height:44px;border-radius:50%;overflow:hidden;flex-shrink:0;background:#e0f7fa;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-user" style="font-size:16px;color:#0891b2;"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <p style="margin:0;display:flex;align-items:baseline;gap:8px;min-width:0;"><span id="cp-rh-name" style="color:#000;font-size:16px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span><span id="cp-rh-online" style="color:#a0a8ae;font-size:14px;font-style:italic;flex-shrink:0;"></span></p>
                <p id="cp-rh-sub" style="margin:0;color:#6b7680;font-size:13.5px;"></p>
            </div>
                <button type="button" id="cp-call-btn" onclick="Call.fromButton(this)" title="Voice call" style="display:none;background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-phone"></i></button>
                <button type="button" onclick="window._cpAbout&&_cpAbout.close();window._cpSearch&&_cpSearch.toggle()" title="Search in this chat" style="background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-search"></i></button>
                <button type="button" onclick="window._cpSearch&&_cpSearch.close();window._cpAbout&&_cpAbout.toggle()" title="About chat" style="background:none;border:none;color:#20a0e0;font-size:18px;cursor:pointer;padding:8px 10px;border-radius:8px;flex-shrink:0;" onmouseover="this.style.background='#eef6fb'" onmouseout="this.style.background='none'"><i class="fas fa-table-columns"></i></button>
        </div>

        {{-- Messages --}}
        <div id="cp-msg-area" style="display:none;flex:1;overflow-y:auto;padding:20px 24px 28px;background:#5a9e96 url('{{ asset('pattern-chat-teal.svg') }}') center/cover no-repeat;flex-direction:column;"></div>

        {{-- Input --}}
        <div id="cp-input-area" style="display:none;padding:0 24px 22px;background:#5a9e96 url('{{ asset('pattern-chat-teal.svg') }}') center bottom/cover no-repeat;flex-shrink:0;">
            <div style="max-width:860px;margin:0 auto;">
            {{-- Reply preview bar --}}
            <div id="cp-reply-bar" style="display:none;align-items:center;gap:10px;padding:7px 12px 6px;margin-bottom:6px;background:#f0f9ff;border-radius:8px;border-left:3px solid #0891b2;">
                <i class="fas fa-reply" style="font-size:12px;color:#0891b2;flex-shrink:0;"></i>
                <div style="flex:1;min-width:0;">
                    <p id="cp-reply-name" style="margin:0 0 1px;font-size:11px;font-weight:700;color:#0891b2;"></p>
                    <p id="cp-reply-text" style="margin:0;font-size:12px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></p>
                </div>
                <button onclick="cpCancelReply()" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:2px 6px;line-height:1;flex-shrink:0;transition:color .12s;" onmouseover="this.style.color='#1e293b'" onmouseout="this.style.color='#94a3b8'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            {{-- Normal input --}}
            <div id="cp-normal-input" style="display:flex;align-items:stretch;">
                <div style="flex:1;position:relative;background:#fff;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.12);height:190px;display:flex;flex-direction:column;">
                    <button type="button" onclick="document.getElementById('cp-file-input').click()" title="Attach file"
                            style="position:absolute;left:14px;top:16px;background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:16px;line-height:1;"><i class="fas fa-paperclip"></i></button>
                    <textarea id="cp-textarea" rows="5" placeholder="Type @ or + to mention a person, a chat or AI"
                              style="display:block;width:100%;background:none;border:none;color:#1e293b;font-size:15px;padding:16px 16px 6px 46px;outline:none;resize:none;font-family:inherit;line-height:1.5;flex:1;min-height:0;overflow-y:auto;box-sizing:border-box;"
                              onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();cpSend();}"
                              oninput="var b=document.getElementById('cp-send-btn');if(b)b.style.background=this.value.trim()?'#12b0f0':'#c5cad0'"></textarea>
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:14px;padding:6px 14px 10px;flex-shrink:0;">
                        <button type="button" onclick="emojiToggle('cp-textarea',this)" title="Emoji" style="background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:18px;line-height:1;"><i class="far fa-face-smile"></i></button>
                        <button type="button" onclick="vnStart('cp')" title="Voice note" style="background:none;border:none;color:#9aa5ad;cursor:pointer;padding:0;font-size:17px;line-height:1;"><i class="fas fa-microphone"></i></button>
                        <button type="button" id="cp-send-btn" onclick="cpSend()" title="Send" style="width:38px;height:38px;border-radius:50%;background:#c5cad0;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s;"><i class="fas fa-paper-plane" style="font-size:15px;margin-left:-1px;"></i></button>
                    </div>
                    <input type="file" id="cp-file-input" multiple style="display:none" onchange="uploadAndInsert('cp-textarea','cp-file-input','cp-attach-preview')">
                    <div id="cp-attach-preview" style="display:none;padding:6px 14px 8px;gap:8px;flex-wrap:wrap;border-top:1px solid #eef1f3;"></div>
                </div>
            </div>
            {{-- Recording UI --}}
            <div id="cp-vn-rec" style="display:none;align-items:center;gap:8px;">
                <button onclick="vnCancel('cp')" title="Cancel"
                        style="width:42px;height:42px;border-radius:12px;background:#fee2e2;border:1px solid #fca5a5;color:#ef4444;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .15s;"
                        onmouseover="this.style.background='#fca5a5'" onmouseout="this.style.background='#fee2e2'">
                    <i class="fas fa-trash" style="font-size:13px;"></i>
                </button>
                <div style="flex:1;display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:10px 14px;">
                    <div style="width:8px;height:8px;border-radius:50%;background:#ef4444;animation:vnPulse 1.2s ease-in-out infinite;flex-shrink:0;"></div>
                    <span style="color:#64748b;font-size:12px;">Recording</span>
                    <span id="cp-vn-timer" style="color:#1e293b;font-weight:700;font-size:13px;min-width:30px;margin-left:auto;">0:00</span>
                </div>
                <button onclick="vnSend('cp')"
                        style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#22c55e,#16a34a);border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-check" style="font-size:14px;"></i>
                </button>
            </div>
            </div>
        </div>
    </div>

    {{-- ═══ New Direct overlay ═══ --}}
    <div id="cp-direct-modal" style="display:none;position:absolute;inset:0;z-index:10;background:rgba(8,12,45,.98);flex-direction:column;">
        <div style="padding:18px 20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:10px;flex-shrink:0;">
            <button onclick="cpCloseNewDirect()" style="background:none;border:none;color:rgba(255,255,255,.5);cursor:pointer;font-size:15px;"><i class="fas fa-arrow-left"></i></button>
            <span style="color:#fff;font-size:14px;font-weight:700;">New Direct Message</span>
        </div>
        <div style="padding:14px 20px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0;">
            <div style="display:flex;align-items:center;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:9px;padding:0 12px;gap:7px;">
                <i class="fas fa-search" style="font-size:12px;color:rgba(255,255,255,.3);"></i>
                <input type="text" id="cp-emp-search" placeholder="Search employees..."
                       oninput="cpFilterEmps(this.value)"
                       style="background:none;border:none;outline:none;color:#fff;font-size:13px;padding:9px 0;width:100%;font-family:inherit;">
            </div>
        </div>
        <div id="cp-emp-list" style="flex:1;overflow-y:auto;padding:8px 0;">
            <div style="padding:40px;text-align:center;color:rgba(255,255,255,.25);font-size:13px;"><i class="fas fa-spinner fa-spin"></i></div>
        </div>
    </div>

    {{-- ═══ New Group overlay ═══ --}}
    <div id="cp-group-modal" style="display:none;position:absolute;inset:0;z-index:10;background:rgba(8,12,45,.98);flex-direction:column;">
        <div style="padding:18px 20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:10px;flex-shrink:0;">
            <button onclick="cpCloseNewGroup()" style="background:none;border:none;color:rgba(255,255,255,.5);cursor:pointer;font-size:15px;"><i class="fas fa-arrow-left"></i></button>
            <span style="color:#fff;font-size:14px;font-weight:700;">New Group Chat</span>
        </div>
        <div style="padding:16px 20px;flex:1;overflow-y:auto;">
            <div style="margin-bottom:16px;">
                <label style="display:block;color:rgba(255,255,255,.45);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;">Group Name</label>
                <input type="text" id="cp-group-name" placeholder="e.g. Marketing Team"
                       style="width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:9px;color:#fff;font-size:13px;padding:10px 14px;outline:none;font-family:inherit;box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block;color:rgba(255,255,255,.45);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;">Members</label>
                <input type="text" placeholder="Search people…" oninput="grpFilter(this,'cp-group-members')" style="width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#fff;font-size:13px;padding:8px 12px;outline:none;font-family:inherit;box-sizing:border-box;margin-bottom:8px;">
            <div id="cp-group-members" style="display:flex;flex-direction:column;gap:5px;"></div>
            </div>
        </div>
        <div style="padding:14px 20px;border-top:1px solid rgba(255,255,255,.08);flex-shrink:0;">
            <button onclick="cpCreateGroup()" style="width:100%;background:linear-gradient(135deg,#00C4D8,#1B72E8);border:none;color:#fff;border-radius:10px;padding:11px;font-size:13.5px;font-weight:700;cursor:pointer;">
                <i class="fas fa-users" style="margin-right:7px;"></i>Create Group
            </button>
        </div>
    </div>
</div>

{{-- Context menu (position:fixed via CSS, never moved into message DOM) --}}
<div id="cp-ctx-menu" style="display:none;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:5px;min-width:140px;box-shadow:0 8px 28px rgba(0,0,0,.15);"></div>

{{-- Conversation context menu --}}
<div id="cp-conv-ctx">
    <div class="cp-cctx-item cp-cctx-del" data-caction="delete"><i class="fas fa-trash-alt" style="font-size:12px;opacity:.7;"></i>Delete Chat</div>
</div>

{{-- Delete dialog (WhatsApp-style) --}}
<div id="cp-del-dlg" style="display:none;position:absolute;inset:0;z-index:300;background:rgba(0,0,0,.65);align-items:center;justify-content:center;backdrop-filter:blur(2px);">
    <div onclick="event.stopPropagation()" style="background:#1e2a3a;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:0;width:320px;box-shadow:0 24px 60px rgba(0,0,0,.7);overflow:hidden;">
        <div style="padding:20px 20px 14px;">
            <p style="color:#fff;font-size:14.5px;font-weight:700;margin:0 0 5px;">Delete message?</p>
            <p style="color:rgba(255,255,255,.4);font-size:12.5px;margin:0;">This action cannot be undone.</p>
        </div>
        <div style="border-top:1px solid rgba(255,255,255,.07);display:flex;flex-direction:column;">
            <button id="cp-del-everyone" style="padding:14px 20px;background:none;border:none;border-bottom:1px solid rgba(255,255,255,.07);color:#ef4444;font-size:13.5px;font-weight:600;cursor:pointer;text-align:left;transition:background .12s;" onmouseover="this.style.background='rgba(239,68,68,.1)'" onmouseout="this.style.background='none'">
                <i class="fas fa-users" style="width:20px;margin-right:8px;font-size:12px;"></i>Delete for Everyone
            </button>
            <button id="cp-del-me" style="padding:14px 20px;background:none;border:none;border-bottom:1px solid rgba(255,255,255,.07);color:rgba(255,255,255,.8);font-size:13.5px;font-weight:600;cursor:pointer;text-align:left;transition:background .12s;" onmouseover="this.style.background='rgba(255,255,255,.06)'" onmouseout="this.style.background='none'">
                <i class="fas fa-user" style="width:20px;margin-right:8px;font-size:12px;"></i>Delete for Me
            </button>
            <button id="cp-del-cancel" style="padding:13px 20px;background:none;border:none;color:rgba(255,255,255,.35);font-size:13px;cursor:pointer;text-align:left;transition:background .12s;" onmouseover="this.style.background='rgba(255,255,255,.04)'" onmouseout="this.style.background='none'">
                <i class="fas fa-times" style="width:20px;margin-right:8px;font-size:12px;"></i>Cancel
            </button>
        </div>
    </div>
</div>

<style>
#cp-wrap { position:relative; margin:8px 16px 0 12px; border-radius:12px 12px 0 0; overflow:hidden; background:#fff; box-shadow:0 2px 14px rgba(0,0,0,.18); }
#cp-direct-modal.cp-show, #cp-group-modal.cp-show { display:flex !important; }
.cp-conv-item { display:flex;align-items:center;gap:14px;padding:10px 16px;min-height:70px;cursor:pointer;transition:background .12s;position:relative;margin:0 6px;border-radius:8px; }
.cp-conv-item:not(.active)::after { content:'';position:absolute;left:78px;right:10px;bottom:0;height:1px;background:#eef0f2; }
.cp-conv-item:hover { background:#f4f6f8; }
.cp-conv-item.active { background:#00a6ec; }
.cp-conv-item.active .cp-cn, .cp-conv-item.active .cp-cl, .cp-conv-item.active .cp-ct { color:#fff !important; }
.cp-conv-item.unread { background:#f0f7ff; }
.cp-conv-item.unread:hover { background:#e4eefb; }
@keyframes cp-flash { 0%{background:rgba(37,211,102,.22)} 100%{background:rgba(0,212,232,.06)} }
.cp-conv-item.flash { animation:cp-flash .6s ease-out forwards; }
#cp-conv-ctx { position:fixed;z-index:500;background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:4px 0;min-width:150px;box-shadow:0 8px 28px rgba(0,0,0,.12);display:none; }
.cp-cctx-item { display:flex;align-items:center;gap:9px;padding:9px 16px;color:#374151;font-size:13px;cursor:pointer;transition:background .1s; }
.cp-cctx-item:hover { background:#f1f5f9; }
.cp-cctx-del { color:#ef4444; }
#cp-conv-list::-webkit-scrollbar { width:3px; }
#cp-conv-list::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:3px; }
#cp-msg-area::-webkit-scrollbar { width:4px; }
#cp-msg-area::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:4px; }
#cp-textarea::placeholder, #cp-search::placeholder, #cp-emp-search::placeholder { color:#94a3b8; }
.cp-ctx-item { display:flex;align-items:center;gap:10px;padding:9px 14px;border-radius:7px;color:#374151;font-size:13px;cursor:pointer;transition:background .1s;white-space:nowrap; }
.cp-ctx-item:hover { background:#f1f5f9; }
.cp-ctx-item i { width:15px;text-align:center;font-size:12px;opacity:.65; }
.cp-ctx-del { color:#ef4444; }
.cp-ctx-del:hover { background:rgba(239,68,68,.08) !important; }
#cp-ctx-menu { animation:ctxFade .1s ease; position:fixed; z-index:9999; }
@keyframes ctxFade { from{opacity:0;transform:scale(.95)} to{opacity:1;transform:scale(1)} }
/* ── Message action buttons on hover ── */
.cp-msg-outer { position:relative; }
.cp-msg-actions { visibility:hidden;align-items:center;gap:3px;flex-shrink:0; }
.cp-msg-outer:hover .cp-msg-actions { visibility:visible; }
.cp-action-btn { width:26px;height:26px;border-radius:50%;background:rgba(0,0,0,.13);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:12px;color:#374151;line-height:1;transition:background .12s;padding:0; }
.cp-action-btn:hover { background:rgba(0,0,0,.22); }
</style>

{{-- Edit bar shown above input when editing --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBar = document.createElement('div');
    editBar.id = 'cp-edit-bar';
    editBar.style.cssText = 'display:none;align-items:center;gap:10px;padding:9px 14px;margin-bottom:8px;background:#fff;border-radius:10px;border-left:4px solid #20a0e0;box-shadow:0 1px 3px rgba(0,0,0,.12);';
    editBar.innerHTML = '<i class="fas fa-pen" style="font-size:13px;color:#20a0e0;"></i><span style="flex:1;min-width:0;"><span style="display:block;font-size:12.5px;font-weight:600;color:#20a0e0;">Editing message</span><span id="cp-edit-snip" style="display:block;font-size:13px;color:#6b7680;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span></span><button type="button" onclick="cpCancelEdit()" title="Cancel" style="background:none;border:none;color:#9aa5ad;font-size:20px;cursor:pointer;line-height:1;">&times;</button>';
    const inputArea = document.getElementById('cp-input-area');
    const _wrap = inputArea.firstElementChild || inputArea;
    _wrap.insertBefore(editBar, _wrap.firstChild);

});
</script>

<script>
(function(){
if (typeof window.ME_ID === 'undefined') { window.ME_ID = {{ auth()->id() }}; }
// Every timestamp rendered client-side uses this — the VIEWER's own chosen timezone (profile →
// Time zone), so the same instant shows as the right clock time for everyone.
// (This page's script runs in its own scope, separate from layouts/app.blade.php's, so it needs
// its own copy of this rather than sharing one declared there.)
if (typeof window.APP_TZ === 'undefined') { window.APP_TZ = @json(auth()->user()?->viewTz() ?? config('app.timezone')); }
let _cpActiveConvId = null;
let _cpAllConvs     = [];
let _cpAllEmps      = [];
let _cpPollTimer    = null;
let _cpMsgCount     = 0;
let _cpLastMsgId    = 0;
let _cpFirstMsgTs   = 0;
let _cpFirstMsgId   = 0;
let _cpHasMore      = false;
let _cpLoadingOlder = false;
let _cpLoaded       = false;
let _cpSearchQuery  = '';
let _cpSelecting      = false;
let _cpSending        = false;
let _cpOtherLastReadTs = 0, _cpOtherLastSeenTs = 0;
/* WhatsApp-style tick: single grey = sent, double grey = delivered (their client has polled
   since this was sent, via last_seen_at — the closest signal available without websockets),
   double blue = they've actually opened this conversation since (last_read_at). Groups/general/
   notes have no single "other" party to track, so they just get the delivered-style double tick. */
function cpTickHtml(createdTs) {
    let icon = 'fa-check', color = 'rgba(0,0,0,.35)';
    if (_cpConvType !== 'direct') {
        icon = 'fa-check-double'; color = 'rgba(0,140,90,.6)';
    } else if (_cpOtherLastReadTs && createdTs && createdTs <= _cpOtherLastReadTs) {
        icon = 'fa-check-double'; color = '#0ea5e9';
    } else if (_cpOtherLastSeenTs && createdTs && createdTs <= _cpOtherLastSeenTs) {
        icon = 'fa-check-double'; color = 'rgba(0,140,90,.6)';
    }
    return `<i class="fas ${icon} cp-tick" data-created-ts="${createdTs||0}" style="font-size:13px;color:${color};"></i>`;
}
let _cpConvType       = '';
let _cpLastAuthorId   = 0;

function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function linkify(text) {
    // Handles [URL=href]label[/URL], [URL]href[/URL], raw https:// links, and BBCode formatting
    const re = /\[URL=([^\]]+)\]([\s\S]*?)\[\/URL\]|\[URL\]([\s\S]*?)\[\/URL\]|(https?:\/\/[^\s<>"'[\]]+)/gi;
    const parts = [];
    let lastIdx = 0, m;
    const src = String(text||'');
    re.lastIndex = 0;
    while ((m = re.exec(src)) !== null) {
        if (m.index > lastIdx) parts.push({t:'plain', s: src.slice(lastIdx, m.index)});
        if      (m[1] !== undefined) parts.push({t:'url', href:m[1], label:m[2]||m[1]});
        else if (m[3] !== undefined) parts.push({t:'url', href:m[3], label:m[3]});
        else                         parts.push({t:'url', href:m[4], label:m[4]});
        lastIdx = m.index + m[0].length;
    }
    if (lastIdx < src.length) parts.push({t:'plain', s: src.slice(lastIdx)});
    return parts.map(p => {
        if (p.t === 'url') {
            const safeHref = /^https?:\/\//i.test(p.href) ? p.href : '#';
            const h = safeHref.replace(/&/g,'&amp;').replace(/"/g,'&quot;');
            const l = p.label.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            return `<a href="${h}" target="_blank" rel="noopener noreferrer" style="color:#0ea5e9;text-decoration:underline;word-break:break-all;">${l}</a>`;
        }
        let t = p.s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
        t = t.replace(/\[B\]([\s\S]*?)\[\/B\]/gi, '<strong>$1</strong>');
        t = t.replace(/\[I\]([\s\S]*?)\[\/I\]/gi, '<em>$1</em>');
        t = t.replace(/\[S\]([\s\S]*?)\[\/S\]/gi, '<s>$1</s>');
        t = t.replace(/\[U\]([\s\S]*?)\[\/U\]/gi, '<u>$1</u>');
        t = t.replace(/\[CODE\]([\s\S]*?)\[\/CODE\]/gi, '<code style="background:rgba(0,0,0,.25);padding:1px 5px;border-radius:3px;font-family:monospace;font-size:.9em;">$1</code>');
        return t;
    }).join('');
}
function cpPreviewText(t) {
    return (t||'')
        .replace(/\[img\].*?\[\/img\]/gs,    '📷 Photo')
        .replace(/\[file name="[^"]*"\].*?\[\/file\]/gs, '📎 File')
        .replace(/\[voice(?:\s+dur="[^"]*")?\].*?\[\/voice\]/gs, '🎤 Voice')
        .replace(/\[URL=[^\]]+\]([\s\S]*?)\[\/URL\]/gi, '$1')
        .replace(/\[URL\]([\s\S]*?)\[\/URL\]/gi, '$1')
        .replace(/\[\/?(B|I|S|U|CODE)\]/gi, '');
}

/* ── Context menu (position:fixed — stays in original DOM, never moved into message area) ── */
let _ctxMsgId = null, _ctxIsMine = false;
function cpHideCtx() {
    const menu = document.getElementById('cp-ctx-menu');
    if (menu) menu.style.display = 'none';
    _ctxMsgId = null;
}
function cpShowCtxAt(btn, msgId, isMine, canEdit) {
    cpHideCtx();
    { const _r = document.querySelector(`[data-msg-id="${msgId}"] [data-msg-text]`); const raw = _r ? (_r.dataset.raw || '') : ''; if (/\[(img|file|voice)/i.test(raw)) canEdit = false; }
    _ctxMsgId = msgId;
    _ctxIsMine = isMine;

    const menu = document.getElementById('cp-ctx-menu');
    if (!menu) return;
    menu.innerHTML =
        `<div class="cp-ctx-item" data-action="reply"><span>Reply</span><i class="fas fa-quote-right"></i></div>` +
        `<div class="cp-ctx-item" data-action="copy"><span>Copy</span><i class="far fa-copy"></i></div>` +
        (canEdit ? `<div class="cp-ctx-item" data-action="edit"><span>Edit</span><i class="fas fa-pen"></i></div>` : '') +
        `<div class="cp-ctx-item" data-action="forward"><span>Forward</span><i class="fas fa-share"></i></div>` +
        `<div class="cp-ctx-item" data-action="task"><span>Create task</span><i class="far fa-square-check"></i></div>` +
        (isMine ? `<div class="ctx-divider"></div><div class="cp-ctx-item cp-ctx-del" data-action="delete"><span>Delete</span><i class="far fa-trash-can"></i></div>` : '');

    menu.style.display = 'block';

    /* position:fixed coords = viewport coords from getBoundingClientRect */
    const btnRect = btn.getBoundingClientRect();
    const mW = menu.offsetWidth || 140;
    const mH = menu.offsetHeight || 110;
    let x = btnRect.left + btnRect.width / 2 - mW / 2;
    let y = btnRect.bottom + 6;
    if (y + mH > window.innerHeight - 8) y = btnRect.top - mH - 6;
    x = Math.max(8, Math.min(x, window.innerWidth - mW - 8));
    y = Math.max(8, y);
    menu.style.left = x + 'px';
    menu.style.top  = y + 'px';
}

// Delegate contextmenu from the message area
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('cp-msg-area').addEventListener('contextmenu', function(e) {
        const row = e.target.closest('[data-msg-id]');
        if (!row || !row.dataset.msgId) return;
        e.preventDefault();
        const msgId = +row.dataset.msgId;
        if (!msgId) return;
        const nowTs = Math.floor(Date.now()/1000);
        const createdTs = +(row.dataset.createdTs || 0);
        const isMine = row.dataset.mine === '1';
        const canEdit = isMine && (nowTs - createdTs) < 86400;
        const fakeBtn = { getBoundingClientRect: () => ({left:e.clientX, right:e.clientX, bottom:e.clientY, top:e.clientY, width:0, height:0}) };
        cpShowCtxAt(fakeBtn, msgId, isMine, canEdit);
    });

    // Delegate clicks on context menu items
    document.getElementById('cp-ctx-menu').addEventListener('click', function(e) {
        const item = e.target.closest('[data-action]');
        if (!item) return;
        const action = item.dataset.action;
        const msgId  = _ctxMsgId;
        cpHideCtx();
        if (!msgId) return;
        if (action === 'edit') {
            const row = document.querySelector(`[data-msg-id="${msgId}"]`);
            if (!row) return;
            const textEl = row.querySelector('[data-msg-text]');
            _editingMsgId = msgId;
            const ta = document.getElementById('cp-textarea');
            ta.value = textEl ? textEl.dataset.raw || '' : '';
            ta.focus();
            document.getElementById('cp-edit-bar').style.display = 'flex';
            const _sn = document.getElementById('cp-edit-snip'); if (_sn) _sn.textContent = (ta.value || '').replace(/\s+/g, ' ').slice(0, 120);
        } else if (action === 'reply') {
            const row = document.querySelector(`[data-msg-id="${msgId}"]`);
            if (!row) return;
            const textEl = row.querySelector('[data-msg-text]');
            const raw = textEl ? textEl.dataset.raw || '' : '';
            const senderName = row.dataset.mine === '1' ? 'You' : (row.dataset.sender || 'Someone');
            const preview = raw.replace(/\[img\].*?\[\/img\]/g,'[image]').replace(/\[file name="[^"]*"\].*?\[\/file\]/g,'[file]').replace(/\[voice[^\]]*\].*?\[\/voice\]/g,'[voice]').substring(0, 120);
            _cpReplyToId = msgId;
            _cpReplyPreview = {author: senderName, text: preview};
            document.getElementById('cp-reply-name').textContent = senderName;
            document.getElementById('cp-reply-text').textContent = preview;
            document.getElementById('cp-reply-bar').style.display = 'flex';
            document.getElementById('cp-textarea').focus();
        } else if (action === 'copy') {
            const row = document.querySelector(`[data-msg-id="${msgId}"]`);
            const textEl = row ? row.querySelector('[data-msg-text]') : null;
            const raw = textEl ? textEl.dataset.raw || '' : '';
            if (navigator.clipboard) navigator.clipboard.writeText(raw).catch(()=>{});
        } else if (action === 'forward' || action === 'task') {
            const row = document.querySelector(`[data-msg-id="${msgId}"]`);
            const raw = row?.querySelector('[data-msg-text]')?.dataset.raw || '';
            if (!raw) return;
            if (action === 'forward') MsgUX.forward(raw, _cpAllConvs, _cpActiveConvId); else MsgUX.task(raw);
        } else if (action === 'delete') {
            cpAskDelete(msgId);
        }
    });
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('#cp-ctx-menu') && !e.target.closest('.cp-action-btn')) cpHideCtx();
    if (!e.target.closest('#cp-conv-ctx') && !e.target.closest('.cp-conv-dots')) cpHideConvCtx();
});
document.addEventListener('keydown', function(e) { if(e.key==='Escape') { cpHideCtx(); cpHideConvCtx(); cpCancelEdit(); } });

// Move fixed-position popups to body: <main>'s own fade-in animation leaves a lingering
// transform on it (animation:...both keeps applying its final keyframe forever), and any
// transform at all turns an element into the containing block for position:fixed descendants
// instead of the real viewport — so these menus, nested inside <main>, would compute their
// left/top relative to <main>'s box instead of the actual click position. Matches the same
// workaround already used for the task panel's own overlay/popups.
document.addEventListener('DOMContentLoaded', function() {
    ['cp-ctx-menu','cp-conv-ctx'].forEach(function(id){
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });
});

/* ── Conversation context menu ── */
let _ctxConvId = null;
function cpHideConvCtx() { document.getElementById('cp-conv-ctx').style.display='none'; _ctxConvId=null; }

document.getElementById('cp-conv-list').addEventListener('contextmenu', function(e) {
    const row = e.target.closest('.cp-conv-item[data-id]');
    if (!row) return;
    e.preventDefault();
    _ctxConvId = +row.dataset.id;
    const menu = document.getElementById('cp-conv-ctx');
    menu.style.display = 'block';
    const x = Math.min(e.clientX, window.innerWidth  - menu.offsetWidth  - 8);
    const y = Math.min(e.clientY, window.innerHeight - menu.offsetHeight - 8);
    menu.style.left = x + 'px';
    menu.style.top  = y + 'px';
});

document.getElementById('cp-conv-ctx').addEventListener('click', async function(e) {
    const item = e.target.closest('[data-caction]');
    if (!item) return;
    const convId = _ctxConvId;
    cpHideConvCtx();
    if (!convId) return;
    if (item.dataset.caction === 'delete') {
        if (!confirm('Delete this chat from your list?')) return;
        await fetch(API_BASE + '/api/chat/convs/' + convId + '/leave', {method:'POST',headers:{'X-CSRF-TOKEN':CSRF}});
        if (_cpActiveConvId === convId) {
            _cpActiveConvId = null;
            try { localStorage.removeItem('cp_active_conv'); } catch(e) {}
            document.getElementById('cp-right-empty').style.display = 'flex';
            document.getElementById('cp-right-head').style.display  = 'none';
            document.getElementById('cp-msg-area').style.display    = 'none';
            document.getElementById('cp-input-area').style.display  = 'none';
        }
        await cpLoad();
    }
});

/* ── Reply ── */
let _cpReplyToId = null, _cpReplyPreview = null;
window.cpCancelReply = function() {
    _cpReplyToId = null;
    _cpReplyPreview = null;
    document.getElementById('cp-reply-bar').style.display = 'none';
};

/* ── Edit ── */
let _editingMsgId = null;
window.cpCancelEdit = function() {
    _editingMsgId = null;
    document.getElementById('cp-textarea').value = '';
    document.getElementById('cp-textarea').style.height = 'auto';
    document.getElementById('cp-edit-bar').style.display = 'none';
};

/* ── Delete dialog ── */
window.cpAskDelete = function(msgId) {
    const dlg = document.getElementById('cp-del-dlg');
    dlg.style.display = 'flex';
    document.getElementById('cp-del-everyone').onclick = () => { dlg.style.display='none'; cpDoDelete(msgId,'everyone'); };
    document.getElementById('cp-del-me').onclick       = () => { dlg.style.display='none'; cpDoDelete(msgId,'me'); };
    document.getElementById('cp-del-cancel').onclick   = () => { dlg.style.display='none'; };
};
async function cpDoDelete(msgId, scope) {
    const row = document.querySelector(`[data-msg-id="${msgId}"]`);
    if (row) row.style.opacity = '.35';
    let ok = false;
    try {
        const r = await fetch(API_BASE + '/api/chat/msgs/' + msgId + '?scope=' + scope, {
            method:'DELETE', headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}
        });
        ok = r.ok;
    } catch (e) {}
    if (!ok) { if (row) row.style.opacity = ''; if (window.showToast) showToast('Could not delete the message.'); return; }
    if (row) row.remove();
    cpLoad();
}

function renderContent(text, isMine) {
    const parts = (text||'').split(/(\[img\].*?\[\/img\]|\[file name="[^"]*"\].*?\[\/file\]|\[voice(?:\s+dur="[^"]*")?\].*?\[\/voice\])/g);
    const allImgs = [];
    parts.forEach(p => { const m = p.match(/^\[img\](.*?)\[\/img\]$/); if (m) allImgs.push(m[1]); });
    const galKey = allImgs.length > 1 && window.registerGallery ? window.registerGallery(allImgs) : null;
    let out = '', imgIdx = 0;
    parts.forEach(part => {
        const imgM   = part.match(/^\[img\](.*?)\[\/img\]$/);
        const fileM  = part.match(/^\[file name="([^"]*)"\](.*?)\[\/file\]$/);
        const voiceM = part.match(/^\[voice(?:\s+dur="([^"]*)")?\](.*?)\[\/voice\]$/);
        if (imgM) {
            const ci = imgIdx++;
            if (allImgs.length > 1 && window.msgImgMosaic) { if (ci === 0) out += window.msgImgMosaic(allImgs, galKey); return; }
            const fn = galKey !== null ? `imgLightbox(${galKey},${ci})` : `imgLightbox('${esc(imgM[1])}',0)`;
            out += `<img src="${esc(imgM[1])}" style="max-width:280px;max-height:220px;object-fit:cover;border-radius:8px;display:block;margin:4px 0;cursor:zoom-in;transition:opacity .15s;" loading="lazy" onmouseover="this.style.opacity='.88'" onmouseout="this.style.opacity='1'" onclick="${fn}">`;
        } else if (fileM) {
            const _fn = fileM[1], _url = fileM[2];
            const _ext = (_fn.split('.').pop()||'').toLowerCase();
            const _ic = {pdf:['fa-file-pdf','#ef4444'],doc:['fa-file-word','#2563eb'],docx:['fa-file-word','#2563eb'],xls:['fa-file-excel','#16a34a'],xlsx:['fa-file-excel','#16a34a'],ppt:['fa-file-powerpoint','#ea580c'],pptx:['fa-file-powerpoint','#ea580c'],zip:['fa-file-archive','#ca8a04'],rar:['fa-file-archive','#ca8a04'],txt:['fa-file-alt','#64748b']};
            const [_ico, _bg] = _ic[_ext] || ['fa-file','#0ea5e9'];
            out += `<a href="${esc(window.fileViewHref ? fileViewHref(_url) : _url)}"${window.fileLinkAttrs?fileLinkAttrs(_url,_fn):' target="_blank" rel="noopener"'} style="display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.65);border:1px solid rgba(0,0,0,.1);border-radius:10px;padding:10px 14px;text-decoration:none;margin:4px 0;min-width:190px;max-width:280px;">
                <div style="width:40px;height:40px;border-radius:8px;background:${_bg};display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas ${_ico}" style="color:#fff;font-size:18px;"></i></div>
                <div style="min-width:0;flex:1;overflow:hidden;"><p style="font-size:13px;font-weight:600;color:#1e293b;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(_fn)}</p><p style="font-size:11px;color:rgba(0,0,0,.5);margin:2px 0 0;letter-spacing:.4px;">${_ext.toUpperCase()}</p></div>
                <i class="fas fa-download" style="color:rgba(0,0,0,.4);font-size:12px;flex-shrink:0;"></i>
            </a>`;
        } else if (voiceM) {
            out += window.voiceBubbleHtml ? window.voiceBubbleHtml(voiceM[2]||'', voiceM[1]||'0:00', !!isMine) : '';
        } else if (part && !(allImgs.length > 1 && !part.trim())) {
            out += `<span style="white-space:pre-wrap;word-break:break-word;">${window.MsgUX ? MsgUX.highlightMentions(linkify(part)) : linkify(part)}</span>`;
        }
    });
    return out;
}

function reactionBadge(reactions, myReactions, msgId) {
    const pills = MsgUX.pills(reactions, ME_ID, 'cpLikeClick', msgId);
    return `<div id="cp-rxn-${msgId}" style="${pills ? 'display:flex;flex-wrap:wrap;gap:4px;margin-top:4px;' : 'min-height:0;'}">${pills}</div>`;
}

function cpQuoteHtml(parentPreview, isMine, parentId) {
    if (!parentPreview) return '';
    const barColor = isMine ? '#5fa83c' : '#20a0e0';
    const click = parentId ? ` onclick="jumpToMsg(${parentId})"` : '';
    const cursor = parentId ? 'cursor:pointer;' : '';
    return `<div${click} style="${cursor}border-left:3px solid ${barColor};padding:3px 8px;margin-bottom:5px;background:rgba(0,0,0,.04);border-radius:4px;overflow:hidden;">
        <div style="font-size:12.5px;font-weight:600;color:${barColor};">${esc(parentPreview.author||'')}</div>
        <div style="font-size:13px;color:rgba(0,0,0,.55);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(parentPreview.text||'')}</div>
    </div>`;
}
function bubble(m) {
    const {isMine, name, avatar, text, time, showName=true, msgId, editedAt, createdTs, isDeleted, reactions, myReactions, parentPreview, parentId} = m;
    const dataAttrs = msgId ? `data-msg-id="${msgId}" data-mine="${isMine?'1':'0'}" data-created-ts="${createdTs||0}" data-sender="${esc(name||'')}"` : '';
    const quote = cpQuoteHtml(parentPreview, isMine, parentId);

    if (isDeleted) {
        const align = isMine ? 'flex-end' : 'flex-start';
        return `<div ${dataAttrs} style="display:flex;justify-content:${align};margin-bottom:2px;user-select:none;">
            <div style="max-width:70%;background:rgba(255,255,255,.28);border-radius:10px;padding:8px 14px;border:1px solid rgba(255,255,255,.35);">
                <span style="font-size:13.5px;color:#123c36;font-style:italic;"><i class="fas fa-ban" style="font-size:10px;margin-right:5px;"></i>This message was deleted</span>
            </div>
        </div>`;
    }

    const editedHtml = editedAt ? `<span style="font-size:9.5px;color:rgba(255,255,255,.3);margin-right:4px;font-style:italic;">edited</span>` : '';
    const content = renderContent(text, isMine);

    const actions = msgId ? `<div class="cp-msg-actions">
        <button class="cp-action-btn like" onclick="MsgUX.pick(event,this,'cp',${msgId})" title="React"><i class="far fa-thumbs-up"></i></button>
        <button class="cp-action-btn" onclick="cpDotsClick(event,this,${msgId},${isMine?'true':'false'},${createdTs||0})" title="More"><i class="fas fa-ellipsis"></i></button>
    </div>` : '';

    if (isMine) {
        const rxn = msgId ? reactionBadge(reactions, myReactions, msgId) : '';
        return `<div ${dataAttrs} class="cp-msg-outer" style="display:flex;justify-content:flex-end;align-items:center;gap:5px;margin-bottom:2px;">
            ${actions}
            <div style="max-width:85%;min-width:0;">
                <div class="cp-bubble-bg" style="background:#e3f9c9;border-radius:14px 4px 14px 14px;padding:10px 14px 7px;cursor:default;">
                    ${quote}
                    <div data-msg-text data-raw="${esc(text)}" style="font-size:15.5px;color:#173a20;line-height:1.5;">${content}</div>
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:4px;margin-top:3px;">
                        ${editedHtml}<span style="font-size:11.5px;color:rgba(0,0,0,.4);">${time}</span>
                        ${cpTickHtml(createdTs)}
                    </div>
                </div>
                ${MsgUX.dlAllHtml(text)}
                ${rxn}
            </div>
        </div>`;
    }
    const av = avatar
        ? `<img src="${avatar}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;flex-shrink:0;margin-top:2px;">`
        : `<div style="width:44px;height:44px;border-radius:50%;background:rgba(100,116,139,.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;font-size:15px;color:#94a3b8;">${(name||'?')[0]}</div>`;
    const nm = showName ? `<span style="font-size:13px;color:#4f7f76;font-weight:600;display:block;margin-bottom:2px;">${esc(name)}</span>` : '';
    const editedHtmlOther = editedAt ? `<span style="font-size:9.5px;color:rgba(0,0,0,.3);margin-right:4px;font-style:italic;">edited</span>` : '';
    const rxnOther = msgId ? reactionBadge(reactions, myReactions, msgId) : '';
    return `<div ${dataAttrs} class="cp-msg-outer" style="display:flex;align-items:center;gap:5px;margin-bottom:2px;${showName?'margin-top:6px':''}">
        ${av}
        <div style="max-width:85%;min-width:0;">
            ${nm}
            <div class="cp-bubble-bg" style="background:#ffffff;border-radius:4px 14px 14px 14px;padding:10px 14px 7px;cursor:default;">
                ${quote}
                <div data-msg-text data-raw="${esc(text)}" style="font-size:15.5px;color:#1e293b;line-height:1.5;">${content}</div>
                <div style="display:flex;align-items:center;justify-content:flex-end;gap:2px;margin-top:3px;">
                    ${editedHtmlOther}<span style="font-size:11.5px;color:rgba(0,0,0,.4);">${time}</span>
                </div>
            </div>
            ${MsgUX.dlAllHtml(text)}
            ${rxnOther}
        </div>
        ${actions}
    </div>`;
}

window.cpDotsClick = function(e, btn, msgId, isMine, createdTs) {
    e.stopPropagation();
    const canEdit = isMine && (Date.now()/1000 - createdTs) < 86400;
    cpShowCtxAt(btn, msgId, isMine, canEdit);
};
window.cpLikeClick = async function(e, btn, msgId, emoji) {
    if (e) e.stopPropagation();
    const em = emoji || '👍';
    if (btn) btn.style.opacity = '0.5';
    try {
        const r = await fetch(`${API_BASE}/api/chat/msgs/${msgId}/react`, {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({emoji: em})
        });
        const d = await r.json();
        /* update reaction badge on bubble in-place (no full re-render) */
        const rxnEl = document.getElementById(`cp-rxn-${msgId}`);
        const row   = document.querySelector(`[data-msg-id="${msgId}"]`);
        const isMine = row?.dataset.mine === '1';
        if (rxnEl) {
            const rxns = d.reactions || {};
            const myR  = Object.keys(rxns).filter(k => (rxns[k]||[]).includes({{ auth()->id() }}));
            const badges = MsgUX.pills(rxns, ME_ID, 'cpLikeClick', msgId);
            rxnEl.style.display = badges ? 'flex' : 'none';
            rxnEl.innerHTML = badges;
            rxnEl.style.flexWrap = 'wrap';
            rxnEl.style.gap = '3px';
            rxnEl.style.marginTop = '3px';
        }
    } catch(err) {}
    if (btn) btn.style.opacity = '';
};

/* ── Conversation avatar with online dot ── */
function convAvatar(c, size, noDot) {
    const s = size+'px';
    let inner = '';
    if (c.type==='notes') return `<div style="width:${s};height:${s};border-radius:50%;background:#2fc7f7;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-bookmark" style="font-size:${Math.round(size*.4)}px;color:#fff;"></i></div>`;
        if (c.type==='general') inner = `<div style="width:${s};height:${s};border-radius:50%;background:rgba(0,212,232,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-globe" style="font-size:${Math.round(size*.42)}px;color:#00D4E8;"></i></div>`;
    else if (c.type==='group') inner = `<div style="width:${s};height:${s};border-radius:50%;background:rgba(139,92,246,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-users" style="font-size:${Math.round(size*.38)}px;color:#a78bfa;"></i></div>`;
    else if (c.avatar) inner = `<img src="${c.avatar}" style="width:${s};height:${s};border-radius:50%;object-fit:cover;flex-shrink:0;">`;
    else {
        const initials = (c.name||'?').split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
        inner = `<div style="width:${s};height:${s};border-radius:50%;background:rgba(27,114,232,.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#60a5fa;font-size:${Math.round(size*.38)}px;font-weight:700;">${initials}</div>`;
    }
    const dot = (c.type==='direct' && !noDot)
        ? `<div style="position:absolute;bottom:0;right:0;width:11px;height:11px;border-radius:50%;background:${c.online?'#22c55e':'#f97316'};border:2px solid #fff;"></div>`
        : '';
    return `<div style="position:relative;flex-shrink:0;">${inner}${dot}</div>`;
}

/* ── Load conversations ── */
// cpLoad() is called from several places (the 3s poll, sending a message, selecting a conv…), so
// calls can overlap and resolve out of order. This guard makes only the last call started ever
// apply its result, so a slow, stale response can't overwrite fresher state and hide a notification.
let _cpLoadSeq = 0;
let _cpConvSig = '';
async function cpLoad() {
    const mySeq = ++_cpLoadSeq;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs');
        const d = await r.json();
        if (mySeq !== _cpLoadSeq) return; // superseded by a newer call
        const prevUnread = _cpLoaded ? Object.fromEntries(_cpAllConvs.map(c => [c.id, c.unread || 0])) : null;
        _cpAllConvs = d.convs || [];
        _cpLoaded   = true;
        LocalCache.set('convs', 'all', _cpAllConvs);
        // Redrawing the whole list on every poll (even with nothing new) is what made the sidebar
        // flicker and jerk — only touch the DOM when the data really differs or it isn't drawn yet.
        const sig = JSON.stringify(_cpAllConvs);
        if (sig !== _cpConvSig || !document.querySelector('#cp-conv-list .cp-conv-item')) cpRenderFilteredConvs();
        _cpConvSig = sig;
        // Flash + sound for conversations where unread count went up (skip active conv — cpPoll handles its sound)
        if (prevUnread) {
            _cpAllConvs.forEach(c => {
                if ((c.unread || 0) > (prevUnread[c.id] || 0) && c.id !== _cpActiveConvId) {
                    if (typeof chatPlaySound === 'function') chatPlaySound();
                    const row = document.querySelector(`.cp-conv-item[data-id="${c.id}"]`);
                    if (row) { row.classList.remove('flash'); void row.offsetWidth; row.classList.add('flash'); }
                }
            });
        }
    } catch(e) {
        document.getElementById('cp-conv-list').innerHTML = '<div style="padding:30px;text-align:center;color:rgba(255,82,82,.7);font-size:12px;">Failed to load</div>';
    }
}

function cpRenderConvs(list) {
    const el = document.getElementById('cp-conv-list');
    if (!list.length) {
        el.innerHTML = '<div style="padding:40px 16px;text-align:center;color:rgba(255,255,255,.6);font-size:12px;">No conversations yet</div>';
        return;
    }
    el.innerHTML = list.map(c => {
        const av      = convAvatar(c, 48, true);
        const lm      = c.lastMsg;
        const unread  = (c.unread && _cpActiveConvId !== c.id) ? c.unread : 0;
        const lastLine = lm
            ? `<span style="color:${unread?'#333':'#7d8790'};font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;${unread?'font-weight:600;':''}" class="cp-cl">${lm.byMe?'<i class="fas fa-reply" style="font-size:11px;margin-right:7px;color:#9aa5ad;"></i>':(c.type!=='direct'?esc(lm.senderName||'')+': ':'')}${esc(cpPreviewText(lm.text).substring(0,45))}</span>`
            : `<span style="color:#94a3b8;font-size:14px;">No messages yet</span>`;
        const timeStr = lm ? `<span class="cp-ct" style="color:${unread?'#0891b2':'#9aa5ad'};font-size:12px;flex-shrink:0;">${lm.time}</span>` : '';
        const badge   = unread ? `<div style="min-width:18px;height:18px;border-radius:9px;background:#0891b2;color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;padding:0 4px;flex-shrink:0;">${unread>99?'99+':unread}</div>` : '';
        const unreadClass = (_cpActiveConvId!==c.id && unread) ? ' unread' : '';
        return `<div class="cp-conv-item${_cpActiveConvId===c.id?' active':''}${unreadClass}" onclick="cpSelect(${c.id})" data-id="${c.id}">
            ${av}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2px;">
                    <span class="cp-cn" style="color:#333;font-size:15.5px;font-weight:${unread?'600':'500'};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:190px;">${esc(c.name)}</span>
                    ${timeStr}
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:4px;">
                    <div style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${lastLine}</div>
                    ${badge}
                </div>
            </div>
        </div>`;
    }).join('');
}

window.cpFilterConvs = function(q) {
    _cpSearchQuery = q || '';
    cpRenderFilteredConvs();
};
// Re-render against whatever search text is currently typed — used both by the search box itself
// and by every background refresh of _cpAllConvs, so a poll landing mid-search doesn't silently
// wipe the filter back to the full list a few seconds after typing.
function cpRenderFilteredConvs() {
    const q = _cpSearchQuery;
    cpRenderConvs(q ? _cpAllConvs.filter(c => c.name.toLowerCase().includes(q.toLowerCase())) : _cpAllConvs);
}

/* ── Select conversation ── */
window.cpSelect = async function(id) {
    if (window._cpSearch) _cpSearch.reset();
    if (window._cpAbout) _cpAbout.reset();
    _cpSelecting    = true;
    _cpActiveConvId = id;
    _cpMsgCount     = 0;
    _cpLastMsgId    = 0;
    _cpFirstMsgTs   = 0;
    _cpHasMore      = false;
    _cpLoadingOlder = false;
    try { localStorage.setItem('cp_active_conv', id); } catch(e) {}
    cpCancelEdit();
    document.querySelectorAll('.cp-conv-item').forEach(el => el.classList.toggle('active', +el.dataset.id === id));
    const msgArea = document.getElementById('cp-msg-area');
    document.getElementById('cp-right-empty').style.display = 'none';
    document.getElementById('cp-right-head').style.display  = 'flex';
    try { const _c0 = _cpAllConvs.find(c => c.id === id); if (_c0) cpUpdateHeader(_c0); } catch(e) {}
    msgArea.style.display        = 'flex';
    msgArea.style.flexDirection  = 'column';
    document.getElementById('cp-input-area').style.display  = 'block';

    // Show whatever we last saw in this conversation instantly instead of a blank spinner — a
    // fresh copy is still fetched right away below and swapped in silently if anything actually
    // changed, so this never shows stale data for more than a moment.
    window._cpMsgCache = window._cpMsgCache || {};
    const _cpCached = window._cpMsgCache[id] || LocalCache.get('msgs', id);      // in memory, else what this browser saw last time
    if (_cpCached) window._cpMsgCache[id] = _cpCached;
    if (_cpCached) {
        cpRenderMsgs(_cpCached.messages, true);
        _cpConvType = _cpCached.convType || '';
        _cpHasMore  = !!_cpCached.hasMore;
        if (_cpCached.messages.length) {
            _cpLastMsgId  = Math.max(..._cpCached.messages.map(m => m.id));
            _cpFirstMsgTs = Math.min(..._cpCached.messages.map(m => m.createdTs));
            _cpFirstMsgId = Math.min(..._cpCached.messages.filter(m => m.createdTs === _cpFirstMsgTs).map(m => m.id));
        }
    } else {
        msgArea.innerHTML = '<div style="flex:1 0 auto;display:flex;align-items:center;justify-content:center;"><i class="fas fa-spinner fa-spin" style="font-size:22px;color:rgba(255,255,255,.3);"></i></div>';
    }

    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/msgs');
        const d = await r.json();
        cpUpdateHeader(d.conv);
        _cpConvType = d.conv?.type || '';
        _cpOtherLastReadTs = d.otherLastReadTs || 0;
        _cpOtherLastSeenTs = d.otherLastSeenTs || 0;
        const _initMsgs = d.messages || [];
        _cpHasMore = !!d.hasMore;
        const _cpChanged = !_cpCached || JSON.stringify(_initMsgs) !== JSON.stringify(_cpCached.messages);
        window._cpMsgCache[id] = { messages: _initMsgs, hasMore: _cpHasMore, convType: _cpConvType };
        LocalCache.set('msgs', id, { messages: _initMsgs.slice(-40), hasMore: _cpHasMore || _initMsgs.length > 40, convType: _cpConvType });
        if (_cpChanged) { const _ma = document.getElementById('cp-msg-area'); const _moved = !!(_ma && _ma._userMoved); cpRenderMsgs(_initMsgs, !_moved, _moved); }   // already scrolling? then don't pull them down
        setTimeout(function () { const a = document.getElementById('cp-msg-area'); if (a && a.scrollHeight <= a.clientHeight + 40) cpLoadOlderMsgs(); }, 300);
        if (_initMsgs.length) {
            _cpLastMsgId  = Math.max(..._initMsgs.map(m => m.id));
            _cpFirstMsgTs = Math.min(..._initMsgs.map(m => m.createdTs));
            _cpFirstMsgId = Math.min(..._initMsgs.filter(m => m.createdTs === _cpFirstMsgTs).map(m => m.id));
        }
        cpUpdateSeen();
        // Zero unread immediately in local cache so badge clears right away
        const _ac = _cpAllConvs.find(c => c.id === id);
        if (_ac) _ac.unread = 0;
        cpRenderFilteredConvs();
        const ta = document.getElementById('cp-textarea');
        if (ta) ta.focus();
    } catch(e) {
        // Leave the cached view up rather than replacing it with an error — the fetch will
        // just retry next time this conversation is opened or the poll ticks.
        if (!_cpCached) msgArea.innerHTML = '<div style="padding:30px;text-align:center;color:rgba(255,82,82,.7);font-size:12px;">Failed to load</div>';
    } finally {
        _cpSelecting = false;
    }
};

function cpUpdateHeader(conv) {
    if (window.Call) Call.updateButton('cp-call-btn', (_cpAllConvs || []).find(x => x.id === conv.id) || conv);
    const avEl   = document.getElementById('cp-rh-avatar');
    const nameEl = document.getElementById('cp-rh-name');
    const subEl  = document.getElementById('cp-rh-sub');
    nameEl.textContent = conv.name || 'Chat';
    const _onl0 = document.getElementById('cp-rh-online'); if (_onl0) _onl0.textContent = '';
    if (conv.type === 'general') {
        avEl.innerHTML = '<i class="fas fa-globe" style="font-size:18px;color:#00D4E8;"></i>';
        avEl.style.background = 'rgba(0,212,232,.15)';
        subEl.innerHTML = 'General channel';
    } else if (conv.type === 'notes') {
        avEl.innerHTML = '<i class="fas fa-bookmark" style="font-size:18px;color:#fff;"></i>';
        avEl.style.background = '#2fc7f7';
        subEl.textContent = 'Only you can see this chat';
    } else if (conv.type === 'group') {
        avEl.innerHTML = '<i class="fas fa-users" style="font-size:16px;color:#a78bfa;"></i>';
        avEl.style.background = 'rgba(139,92,246,.15)';
        subEl.innerHTML = conv.members + ' members';
    } else {
        const c = _cpAllConvs.find(x => x.id === conv.id);
        const _av = conv.avatar || (c && c.avatar);
        if (_av) {
            avEl.innerHTML = `<img src="${_av}" style="width:100%;height:100%;object-fit:cover;">`;
            avEl.style.background = 'transparent';
        } else {
            const ini = (conv.name||'?').split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
            avEl.innerHTML = `<span style="font-size:14px;font-weight:700;color:#60a5fa;">${ini}</span>`;
            avEl.style.background = 'rgba(27,114,232,.2)';
        }
        subEl.textContent = conv.position || (c && c.position) || 'Direct message';
        const onl = document.getElementById('cp-rh-online');
        if (onl) onl.textContent = conv.online ? 'Online' : (conv.last_seen ? 'Last seen ' + conv.last_seen : 'Offline');
    }
}

function cpDayLabel(dateStr) {
    const _pad = n => String(n).padStart(2,'0');
    const _n = new Date(); const today = _n.getFullYear()+'-'+_pad(_n.getMonth()+1)+'-'+_pad(_n.getDate());
    const _y = new Date(Date.now()-86400000); const yest = _y.getFullYear()+'-'+_pad(_y.getMonth()+1)+'-'+_pad(_y.getDate());
    if (dateStr === today) return 'Today';
    if (dateStr === yest)  return 'Yesterday';
    return new Date(dateStr).toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'});
}

// keepPlace: the reader has already scrolled away, so a redraw must leave them where they are
function cpRenderMsgs(msgs, scrollToBottom, keepPlace) {
    const el = document.getElementById('cp-msg-area');
    const wasNearBottom = (el.scrollHeight - el.scrollTop) < (el.clientHeight + 140);
    const prevDist = el.scrollHeight - el.scrollTop;          // distance from the bottom before the redraw

    if (!msgs.length) {
        el.innerHTML = '<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;color:rgba(255,255,255,.7);font-size:13px;font-weight:500;"><i class="fas fa-comment-dots" style="font-size:32px;color:rgba(255,255,255,.4);"></i>No messages yet — say hello!</div>';
        return;
    }

    let html = '', prevDate = null, prevAuthor = null;
    msgs.forEach(m => {
        const deletedForMe = Array.isArray(m.deletedFor) && m.deletedFor.includes(ME_ID);
        const isDeleted    = deletedForMe || !m.text || m.text === 'This message has been deleted.';
        if (m.date !== prevDate) {
            html += `<div style="display:flex;align-items:center;justify-content:center;margin:14px 0 8px;">
                <span style="color:#fff;font-size:13px;white-space:nowrap;background:#538b7f;padding:3px 16px;border-radius:14px;font-weight:600;">${cpDayLabel(m.date).toLowerCase()}</span>
            </div>`;
            prevDate = m.date; prevAuthor = null;
        }
        const showName = _cpConvType !== 'direct' && !m.isMine && prevAuthor !== m.author.id;
        html += bubble({isMine:m.isMine, name:m.author.name, avatar:m.author.avatar,
            text:m.text||'', time:m.time, showName, msgId:m.id,
            editedAt:m.editedAt, createdTs:m.createdTs, isDeleted,
            reactions:m.reactions, myReactions:m.myReactions, parentPreview:m.parentPreview, parentId:m.parentId});
        prevAuthor = m.author.id;
        _cpLastAuthorId = m.author.id;
    });

    el.innerHTML = `<div id="cp-msg-inner" style="display:flex;flex-direction:column;gap:3px;margin:auto auto 0;width:100%;max-width:860px;">${html}</div>`;

    const newCount = msgs.length;
    const hasNew   = newCount > _cpMsgCount;
    const doScroll = !keepPlace && (scrollToBottom || hasNew || wasNearBottom);
    if (hasNew) _cpMsgCount = newCount;

    // pins to the newest message while images load, but lets go as soon as the reader scrolls themselves
    const goBottom = doScroll ? window.chatPin(el) : null;
    if (!doScroll) el.scrollTop = el.scrollHeight - prevDist;     // keep the reader exactly where they were
    if (doScroll) {
        requestAnimationFrame(function() {
            goBottom();
            const inner = document.getElementById('cp-msg-inner');
            if (inner) {
                inner.querySelectorAll('img').forEach(function(img) {
                    if (!img.complete) img.addEventListener('load', goBottom, { once: true });
                });
            }
        });
    }

    const _cpImgs = [...el.querySelectorAll('img[style*="cursor:zoom-in"]')];
    if (_cpImgs.length > 1 && window.registerGallery) {
        const _cpGk = window.registerGallery(_cpImgs.map(i => i.src));
        _cpImgs.forEach((img, idx) => img.setAttribute('onclick', `imgLightbox(${_cpGk},${idx})`));
    }
}

/* ── Send ── */
window.cpSend = async function() {
    if (!_cpActiveConvId) return;
    const ta = document.getElementById('cp-textarea');
    const text = ta.value.trim();
    const attachTags = window.getAttachmentTags ? window.getAttachmentTags('cp-textarea') : '';

    // Handle edit mode
    if (_editingMsgId) {
        if (!text) return;
        if (msgTooLong(text.length)) return;
        const _id = _editingMsgId;
        cpCancelEdit();
        const _r = await fetch(API_BASE + '/api/chat/msgs/' + _id, {
            method:'PATCH',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({content:text}),
        });
        if (!_r.ok) { if (window.showToast) showToast('Could not edit the message.'); return; }
        const _row = document.querySelector(`[data-msg-id="${_id}"]`);
        const _t = _row && _row.querySelector('[data-msg-text]');
        if (_t) {
            _t.dataset.raw = text;
            _t.innerHTML = renderContent(text, true);
            const _meta = _t.nextElementSibling;
            if (_meta && !_meta.querySelector('.cp-edited')) _meta.insertAdjacentHTML('afterbegin', '<span class="cp-edited" style="font-size:11px;color:rgba(0,0,0,.4);margin-right:4px;font-style:italic;">edited</span>');
        }
        return;
    }

    if (window.uploadGuard && uploadGuard('cp-textarea')) return;       // a file is still going up: it would be left out
    if (!text && !attachTags) return;
    if (msgTooLong((attachTags ? attachTags.length + 1 : 0) + text.length)) return;   // nothing cleared yet, so nothing is lost
    ta.value = ''; ta.style.height = 'auto';
    if (window.clearAttachments) window.clearAttachments('cp-textarea', 'cp-attach-preview');
    if (typeof chatSendSound === 'function') chatSendSound();
    const replyToId = _cpReplyToId, replyPreview = _cpReplyPreview;
    cpCancelReply();
    // Attachment(s) first, caption below — matches how every other chat app shows a captioned photo.
    const fullText = attachTags ? attachTags + (text ? '\n' + text : '') : text;
    const now = new Date();
    const timeStr = now.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ}).toLowerCase();
    const el = document.getElementById('cp-msg-area');
    const _inner = document.getElementById('cp-msg-inner') || el;

    _inner.insertAdjacentHTML('beforeend', bubble({isMine:true, name:'Me', avatar:'', text:fullText, time:timeStr, showName:false, parentPreview: replyPreview, parentId: replyToId}));
    const _echo = _inner.lastElementChild;
    if (_echo) { _echo.dataset.local = '1'; _echo.dataset.echoText = fullText; if (window.markSending) markSending(_echo); }   // lets the poll recognise it instead of adding it twice
    el.scrollTop = el.scrollHeight;
    _cpMsgCount++;
    _cpSending = true;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + _cpActiveConvId + '/send', {
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({content:fullText, parent_id: replyToId}),
        });
        const d = await r.json();
        if (!r.ok || !d.message?.id) { _cpMsgCount--; msgSendFailed(_echo, ta, text, d); return; }
        if (d.message?.id) {
            _cpLastMsgId = Math.max(_cpLastMsgId, d.message.id);
            if (_echo && _echo.dataset.local === '1') {
                // Rebuild the bubble from scratch now that the real id/createdTs exist — the
                // optimistic version was built with no msgId, so bubble() left out the react/more
                // (and therefore delete) button entirely; patching a couple of data-* attributes
                // in place never added it back. This also fixes the tick for free.
                const rebuilt = document.createElement('div');
                rebuilt.innerHTML = bubble({isMine:true, name:'Me', avatar:'', text:fullText, time:timeStr, showName:false, parentPreview:replyPreview, parentId:replyToId, msgId:d.message.id, createdTs:d.message.createdTs});
                if (rebuilt.firstElementChild) _echo.replaceWith(rebuilt.firstElementChild);
            }
        }
        cpLoad();
    } catch(e) { _cpMsgCount--; msgSendFailed(_echo, ta, text, null); } finally { _cpSending = false; }
};

/* ── Send raw tag (voice note) ── */
window.cpSendRaw = async function(tag) {
    if (!_cpActiveConvId) return;
    const now = new Date();
    const timeStr = now.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit',hour12:true,timeZone:APP_TZ}).toLowerCase();
    const el = document.getElementById('cp-msg-area');
    const _inner2 = document.getElementById('cp-msg-inner') || el;
    _inner2.style.paddingTop = '0';
    _inner2.insertAdjacentHTML('beforeend', bubble({isMine:true, name:'Me', avatar:'', text:tag, time:timeStr, showName:false}));
    const _echo2 = _inner2.lastElementChild;
    if (_echo2) { _echo2.dataset.local = '1'; _echo2.dataset.echoText = tag; }
    el.scrollTop = el.scrollHeight;
    _cpMsgCount++;
    _cpSending = true;
    try {
        const r2 = await fetch(API_BASE + '/api/chat/convs/' + _cpActiveConvId + '/send', {
            method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body: JSON.stringify({content:tag}),
        });
        const d2 = await r2.json();
        if (d2.message?.id) {
            _cpLastMsgId = Math.max(_cpLastMsgId, d2.message.id);
            if (_echo2 && _echo2.dataset.local === '1') {
                // See cpSend()'s rebuild — the optimistic echo has no msgId so bubble() left out
                // the react/more (delete) button; rebuild it now that the real id/createdTs exist.
                const rebuilt2 = document.createElement('div');
                rebuilt2.innerHTML = bubble({isMine:true, name:'Me', avatar:'', text:tag, time:timeStr, showName:false, msgId:d2.message.id, createdTs:d2.message.createdTs});
                if (rebuilt2.firstElementChild) _echo2.replaceWith(rebuilt2.firstElementChild);
            }
        }
        cpLoad();
    } catch(e) {} finally { _cpSending = false; }
};

/* ── New Direct ── */
window.cpNewDirect = async function() {
    document.getElementById('cp-direct-modal').classList.add('cp-show');
    document.getElementById('cp-emp-search').value = '';
    if (!_cpAllEmps.length) {
        const r = await fetch(API_BASE + '/api/employees-list');
        _cpAllEmps = await r.json();
    }
    cpFilterEmps('');
};
window.cpCloseNewDirect = function() { document.getElementById('cp-direct-modal').classList.remove('cp-show'); };
window.cpFilterEmps = function(q) {
    const list = q ? _cpAllEmps.filter(e => e.name.toLowerCase().includes(q.toLowerCase())) : _cpAllEmps;
    document.getElementById('cp-emp-list').innerHTML = list.map(e =>
        `<div onclick="cpStartDirect(${e.id})"
              style="display:flex;align-items:center;gap:12px;padding:11px 20px;cursor:pointer;transition:background .12s;"
              onmouseover="this.style.background='rgba(255,255,255,.06)'" onmouseout="this.style.background='none'">
            <img src="${e.avatar}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <span style="color:#fff;font-size:13.5px;font-weight:500;">${esc(e.name)}</span>
        </div>`
    ).join('');
};
window.cpStartDirect = async function(userId) {
    const r = await fetch(API_BASE + '/api/chat/direct',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({user_id:userId})});
    const d = await r.json();
    cpCloseNewDirect();
    await cpLoad();
    if (d.conv_id) cpSelect(d.conv_id);
};

/* ── New Group ── */
window.cpNewGroup = async function() {
    document.getElementById('cp-group-modal').classList.add('cp-show');
    document.getElementById('cp-group-name').value = '';
    if (!_cpAllEmps.length) {
        const r = await fetch(API_BASE + '/api/employees-list');
        _cpAllEmps = await r.json();
    }
    document.getElementById('cp-group-members').innerHTML = _cpAllEmps.map(e =>
        `<label style="display:flex;align-items:center;gap:10px;padding:8px 4px;cursor:pointer;">
            <input type="checkbox" value="${e.id}" style="width:16px;height:16px;accent-color:#00D4E8;flex-shrink:0;">
            <img src="${e.avatar}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
            <span style="color:rgba(255,255,255,.85);font-size:13px;">${esc(e.name)}</span>
        </label>`
    ).join('');
};
window.cpCloseNewGroup = function() { document.getElementById('cp-group-modal').classList.remove('cp-show'); };
window.cpCreateGroup = async function() {
    const name    = document.getElementById('cp-group-name').value.trim();
    if (!name) { showToast('Enter a group name'); return; }
    const members = [...document.querySelectorAll('#cp-group-members input:checked')].map(i => +i.value);
    if (!members.length) { showToast('Select at least one member'); return; }
    const r = await fetch(API_BASE + '/api/chat/group',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({name,members})});
    const d = await r.json();
    cpCloseNewGroup();
    await cpLoad();
    if (d.conv_id) cpSelect(d.conv_id);
};

/* ── Polling ── */
function cpPoll() {
    // Skip while the tab is backgrounded — this was the single biggest driver of the account's
    // monthly bandwidth: the /chat page is exactly the kind of tab people leave open for hours,
    // and this poll had no pause for that at all. The interval keeps ticking every 3s so it
    // resumes as soon as the tab is visible again; we just skip the network calls meanwhile.
    if (document.hidden) return;
    // With the realtime socket up the server pushes changes, so this only runs as a slow backstop.
    if (window.Realtime && Realtime.skip('cpPoll', 20)) return;
    cpLoad();
    cpFetchNew();
}
// Pull whatever is new in the open conversation (also refreshes the read/seen ticks). Overlapping
// calls (a push landing while a poll is in flight) collapse into one follow-up fetch.
let _cpFetching = false, _cpFetchAgain = false;
function cpFetchNew() {
    if (!_cpActiveConvId || _cpSelecting || _cpSending) return;
    if (_cpFetching) { _cpFetchAgain = true; return; }
    _cpFetching = true;
    const url = API_BASE + '/api/chat/convs/' + _cpActiveConvId + '/msgs'
              + (_cpLastMsgId ? '?after=' + _cpLastMsgId : '');
    // 12s cap so a hung connection can't leave _cpFetching stuck and silence every later fetch
    fetch(url, { signal: AbortSignal.timeout(12000) }).then(r=>r.json()).then(d => {
        const msgs = d.messages || [];
        if ((d.otherLastReadTs && d.otherLastReadTs !== _cpOtherLastReadTs) || (d.otherLastSeenTs && d.otherLastSeenTs !== _cpOtherLastSeenTs)) {
            _cpOtherLastReadTs = d.otherLastReadTs || _cpOtherLastReadTs;
            _cpOtherLastSeenTs = d.otherLastSeenTs || _cpOtherLastSeenTs;
            cpUpdateSeen();
        }
        if (!msgs.length) return;
        if (_cpLastMsgId === 0) {
            cpRenderMsgs(msgs, false);
        } else {
            if (msgs.some(m => !m.isMine) && typeof chatPlaySound === 'function') chatPlaySound();
            cpAppendMsgs(msgs);
        }
        _cpLastMsgId = Math.max(...msgs.map(m => m.id));
        cpUpdateSeen();
    }).catch(()=>{}).finally(() => {
        _cpFetching = false;
        if (_cpFetchAgain) { _cpFetchAgain = false; cpFetchNew(); }
    });
}

/* ── Realtime: react to server pushes (see the Realtime module in layouts/app.blade.php) ── */
let _cpLoadTimer = null;
window.addEventListener('rt:chat', function (e) {
    const d = e.detail || {};
    clearTimeout(_cpLoadTimer);
    _cpLoadTimer = setTimeout(cpLoad, 80);              // list order, previews, unread badges
    if (!_cpActiveConvId || d.c !== _cpActiveConvId) return;
    if (d.k === 'new' || d.k === 'read') {
        // A send/open is mid-flight: its own response covers it, but someone else's message that
        // lands in the same moment must not be dropped, so look again shortly after.
        if (_cpSending || _cpSelecting) setTimeout(cpFetchNew, 500); else cpFetchNew();
    } else cpSilentRefresh();                           // edit / delete / reaction by someone else
});
window.addEventListener('rt:resync', function () { cpLoad(); cpFetchNew(); });
// Re-fetch the latest page of the open conversation and redraw only if it really changed — and only
// when you're at the bottom, so it never yanks you out of older history you scrolled up to read.
async function cpSilentRefresh() {
    const id = _cpActiveConvId;
    const el = document.getElementById('cp-msg-area');
    if (!id || _cpSelecting || !el || (el.scrollHeight - el.scrollTop) > (el.clientHeight + 140)) return;
    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + id + '/msgs');
        const d = await r.json();
        if (id !== _cpActiveConvId) return;
        const msgs = d.messages || [];
        const cached = (window._cpMsgCache || {})[id];
        if (cached && JSON.stringify(cached.messages) === JSON.stringify(msgs)) return;
        (window._cpMsgCache = window._cpMsgCache || {})[id] = { messages: msgs, hasMore: !!d.hasMore, convType: _cpConvType };
        LocalCache.set('msgs', id, { messages: msgs.slice(-40), hasMore: !!d.hasMore || msgs.length > 40, convType: _cpConvType });
        cpRenderMsgs(msgs, true);
        if (msgs.length) _cpLastMsgId = Math.max(_cpLastMsgId, ...msgs.map(m => m.id));
        cpUpdateSeen();
    } catch(e) {}
}
function cpUpdateSeen() {
    if (_cpConvType !== 'direct') return;
    const inner = document.getElementById('cp-msg-inner');
    if (!inner) return;
    // Re-render every "mine" tick against the latest read/seen thresholds (cheap for a chat's
    // worth of bubbles, and avoids tracking which ones actually need to change).
    inner.querySelectorAll('.cp-tick').forEach(el => {
        const ts = parseInt(el.dataset.createdTs || '0');
        el.outerHTML = cpTickHtml(ts);
    });
}
function cpAppendMsgs(msgs) {
    const el    = document.getElementById('cp-msg-area');
    const inner = document.getElementById('cp-msg-inner');
    if (!inner) { cpRenderMsgs(msgs, true); return; }
    const wasNearBottom = (el.scrollHeight - el.scrollTop) < (el.clientHeight + 140);
    msgs.forEach(m => {
        // already on screen (sent from this tab)? then don't add it a second time
        if (inner.querySelector('[data-msg-id="' + m.id + '"]')) return;
        if (m.isMine) {
            const echo = [...inner.querySelectorAll('[data-local="1"]')].find(x => x.dataset.echoText === (m.text || ''));
            if (echo) {
                // Rebuild rather than patch a few data-* attrs in place — the optimistic echo was
                // built with no msgId, so bubble() left the react/more (delete) button out
                // entirely, and that never gets added back by editing attributes after the fact.
                const rebuilt = document.createElement('div');
                rebuilt.innerHTML = bubble({
                    isMine: true, name: m.author.name, avatar: m.author.avatar, text: m.text || '', time: m.time,
                    showName: false, msgId: m.id, editedAt: m.editedAt, createdTs: m.createdTs,
                    isDeleted: Array.isArray(m.deletedFor) && m.deletedFor.includes(ME_ID),
                    reactions: m.reactions, myReactions: m.myReactions, parentPreview: m.parentPreview, parentId: m.parentId,
                });
                if (rebuilt.firstElementChild) echo.replaceWith(rebuilt.firstElementChild);
                return;
            }
        }
        inner.insertAdjacentHTML('beforeend', bubble({
            isMine: m.isMine, name: m.author.name, avatar: m.author.avatar,
            text: m.text || '', time: m.time, showName: _cpConvType !== 'direct' && !m.isMine && _cpLastAuthorId !== m.author.id,
            msgId: m.id, editedAt: m.editedAt, createdTs: m.createdTs,
            isDeleted: Array.isArray(m.deletedFor) && m.deletedFor.includes(ME_ID),
            reactions: m.reactions, myReactions: m.myReactions, parentPreview: m.parentPreview, parentId: m.parentId,
        }));
        _cpLastAuthorId = m.author.id;
    });
    _cpMsgCount += msgs.length;
    if (wasNearBottom) el.scrollTop = el.scrollHeight + 9999;
}

/* ── Load older messages on scroll up ── */
async function cpLoadOlderMsgs() {
    if (_cpLoadingOlder || !_cpHasMore || !_cpFirstMsgTs || !_cpActiveConvId) return;
    _cpLoadingOlder = true;

    const el = document.getElementById('cp-msg-area');
    const inner = document.getElementById('cp-msg-inner');

    // Show loader at top
    const loader = document.createElement('div');
    loader.id = 'cp-older-loader';
    loader.style.cssText = 'text-align:center;padding:10px;color:rgba(255,255,255,.4);font-size:12px;';
    loader.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:6px;"></i>Loading older messages...';
    if (inner) inner.prepend(loader); else el.prepend(loader);

    try {
        const r = await fetch(API_BASE + '/api/chat/convs/' + _cpActiveConvId + '/msgs?before_ts=' + _cpFirstMsgTs + '&before_id=' + _cpFirstMsgId);
        const d = await r.json();
        const msgs = d.messages || [];
        _cpHasMore = !!d.hasMore;

        if (msgs.length) {
            _cpFirstMsgTs = Math.min(...msgs.map(m => m.createdTs));
            _cpFirstMsgId = Math.min(...msgs.filter(m => m.createdTs === _cpFirstMsgTs).map(m => m.id));

            // Remember scroll position so page doesn't jump
            const prevHeight = el.scrollHeight;

            // Build HTML for older messages
            let html = '', prevDate = null, prevAuthor = null;
            msgs.forEach(m => {
                const deletedForMe = Array.isArray(m.deletedFor) && m.deletedFor.includes(ME_ID);
                const isDeleted    = deletedForMe || !m.text || m.text === 'This message has been deleted.';
                if (m.date !== prevDate) {
                    html += `<div style="display:flex;align-items:center;gap:10px;margin:14px 0 8px;">
                        <div style="flex:1;height:1px;background:rgba(255,255,255,.18);"></div>
                        <span style="color:rgba(255,255,255,.8);font-size:11.5px;white-space:nowrap;background:rgba(0,0,0,.32);padding:2px 12px;border-radius:20px;font-weight:600;letter-spacing:.3px;">${cpDayLabel(m.date)}</span>
                        <div style="flex:1;height:1px;background:rgba(255,255,255,.18);"></div>
                    </div>`;
                    prevDate = m.date; prevAuthor = null;
                }
                const showName = !m.isMine && prevAuthor !== m.author.id;
                html += bubble({isMine:m.isMine, name:m.author.name, avatar:m.author.avatar,
                    text:m.text||'', time:m.time, showName, msgId:m.id,
                    editedAt:m.editedAt, createdTs:m.createdTs, isDeleted,
                    reactions:m.reactions, myReactions:m.myReactions, parentPreview:m.parentPreview, parentId:m.parentId});
                prevAuthor = m.author.id;
            });

            // Remove loader then prepend messages
            loader.remove();
            const tmp = document.createElement('div');
            tmp.innerHTML = html;
            if (inner) {
                while (tmp.firstChild) inner.prepend(tmp.firstChild);
            }

            // Restore scroll position so view doesn't jump
            el.scrollTop = el.scrollHeight - prevHeight;
        } else {
            loader.remove();
        }
    } catch(e) {
        loader.remove();
    }

    _cpLoadingOlder = false;
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', function() {
    // the list as it was last time, drawn immediately; the fresh one replaces it a moment later
    const _storedConvs = LocalCache.get('convs', 'all');
    if (Array.isArray(_storedConvs) && _storedConvs.length && !_cpAllConvs.length) { _cpAllConvs = _storedConvs; cpRenderFilteredConvs(); }
    cpLoad().then(function() {
        const params    = new URLSearchParams(location.search);
        const fromQuery = params.get('conv');
        const fromStore = localStorage.getItem('cp_active_conv');
        const toOpen    = fromQuery ? +fromQuery : (fromStore ? +fromStore : null);
        if (toOpen) setTimeout(() => cpSelect(toOpen), 100);
    });
    _cpPollTimer = setInterval(cpPoll, 3000);

    window._cpAbout = ChatAbout.init({ rightId: 'cp-right', convId: () => _cpActiveConvId });
    window._cpSearch = ChatSearch.init({ rightId: 'cp-right', areaId: 'cp-msg-area', convId: () => _cpActiveConvId, hasMore: () => _cpHasMore, loadOlder: () => cpLoadOlderMsgs() });

    // Scroll-up listener for loading older messages
    const msgArea = document.getElementById('cp-msg-area');
    if (msgArea) {
        msgArea.addEventListener('scroll', function() {
            if (this.scrollTop < 80) cpLoadOlderMsgs();
        });
    }
});
})();

/* ── Chat drag-and-drop ── */
(function() {
    var right   = document.getElementById('cp-right');
    var overlay = document.getElementById('cp-drop-overlay');
    if (!right || !overlay) return;

    function hideOverlay() { overlay.style.display = 'none'; }

    right.addEventListener('dragenter', function(e) {
        if (!e.dataTransfer || !Array.from(e.dataTransfer.types).includes('Files')) return;
        if (!_cpActiveConvId) return;
        e.preventDefault();
        overlay.style.display = 'flex';
    });

    right.addEventListener('dragleave', function(e) {
        if (!e.relatedTarget || !right.contains(e.relatedTarget)) hideOverlay();
    });

    right.addEventListener('dragover', function(e) {
        if (!e.dataTransfer || !Array.from(e.dataTransfer.types).includes('Files')) return;
        if (!_cpActiveConvId) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
    });

    right.addEventListener('drop', async function(e) {
        e.preventDefault();
        hideOverlay();
        if (!_cpActiveConvId) return;
        const files = Array.from(e.dataTransfer.files);
        for (const file of files) {
            await window.uploadFileDirect(file, 'cp-textarea', 'cp-attach-preview');
        }
        const ta = document.getElementById('cp-textarea');
        if (ta) ta.focus();
    });

    // Fallback: ESC or drop outside browser
    document.addEventListener('dragend', hideOverlay);
    document.addEventListener('drop', function(e) { if (!right.contains(e.target)) hideOverlay(); });
})();
</script>
@endsection
