{{-- ═══════════════════════════════════════════════════════
     AI Health Assistant — Floating Chat Widget
     Powered by Google Gemini API
═══════════════════════════════════════════════════════ --}}

{{-- Floating toggle button --}}
<button id="aiChatToggle" onclick="toggleAiChat()"
        title="AI Health Assistant"
        style="position:fixed; bottom:28px; right:28px; z-index:9990;
               width:60px; height:60px; border-radius:50%;
               background:linear-gradient(135deg,#035829,#06b6d4);
               border:none; cursor:pointer; box-shadow:0 8px 32px rgba(29,78,216,.45);
               display:flex; align-items:center; justify-content:center;
               transition:transform .2s, box-shadow .2s;">
    <i id="aiChatIcon" class="fas fa-robot" style="color:#fff; font-size:22px;"></i>
    {{-- Unread dot --}}
    <span id="aiUnreadDot"
          style="display:none; position:absolute; top:4px; right:4px;
                 width:14px; height:14px; background:#ef4444;
                 border-radius:50%; border:2px solid #fff;"></span>
</button>

{{-- Chat panel --}}
<div id="aiChatPanel"
     style="display:none; position:fixed; bottom:100px; right:28px; z-index:9989;
            width:min(380px,calc(100vw - 32px));
            background:#fff; border-radius:24px;
            box-shadow:0 24px 64px rgba(0,0,0,.18);
            overflow:hidden; transform:scale(.9) translateY(20px); opacity:0;
            transition:transform .25s cubic-bezier(.34,1.4,.64,1), opacity .2s ease;">

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#1e3a8a,#035829);
                padding:16px 20px; display:flex; align-items:center; gap:12px;">
        <div style="width:42px; height:42px; border-radius:50%;
                    background:rgba(255,255,255,.2);
                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-robot" style="color:#fff; font-size:18px;"></i>
        </div>
        <div style="flex:1;">
            <div style="color:#fff; font-weight:700; font-size:.95rem; line-height:1.2;">Health Assistant</div>
            <div style="color:rgba(191,219,254,.9); font-size:.72rem; display:flex; align-items:center; gap:5px;">
                <span style="width:7px;height:7px;background:#4ade80;border-radius:50%;display:inline-block;"></span>
                Powered by AI · Semere Primary Hospital
            </div>
        </div>
        <button onclick="toggleAiChat()"
                style="background:rgba(255,255,255,.15); border:none; cursor:pointer;
                       width:32px; height:32px; border-radius:10px;
                       display:flex; align-items:center; justify-content:center; color:#fff;">
            <i class="fas fa-times" style="font-size:13px;"></i>
        </button>
    </div>

    {{-- Messages --}}
    <div id="aiMessages"
         style="height:320px; overflow-y:auto; padding:16px; display:flex;
                flex-direction:column; gap:12px; background:#f8fafc;">

        {{-- Welcome message --}}
        <div class="ai-msg ai-msg-bot" style="display:flex; gap:8px; align-items:flex-end;">
            <div style="width:28px; height:28px; border-radius:50%;
                        background:linear-gradient(135deg,#035829,#06b6d4);
                        display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i class="fas fa-robot" style="color:#fff; font-size:11px;"></i>
            </div>
            <div style="background:#fff; border:1px solid #e5e7eb; padding:10px 14px;
                        border-radius:18px 18px 18px 4px; max-width:85%;
                        font-size:.82rem; color:#374151; line-height:1.55; box-shadow:0 1px 4px rgba(0,0,0,.06);">
                👋 Hello! I'm your AI health assistant at <strong>Semere Primary Hospital</strong>.<br><br>
                I can help you with health questions, hospital services, booking appointments, and more.<br><br>
                <em style="color:#6b7280; font-size:.75rem;">Note: I provide general health information only — not medical diagnosis.</em>
            </div>
        </div>

        {{-- Quick suggestion chips --}}
        <div id="aiSuggestions" style="display:flex; flex-wrap:wrap; gap:6px; padding-left:36px;">
            @foreach(['What services do you offer?','How do I book an appointment?','What are your working hours?','I have a fever, what should I do?'] as $q)
            <button onclick="sendQuickMsg(this)"
                    style="background:#f0fdf4; color:#035829; border:1px solid #bbf7d0;
                           padding:5px 11px; border-radius:50px; font-size:.72rem;
                           font-weight:600; cursor:pointer; transition:background .15s;"
                    onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                {{ $q }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Typing indicator (hidden by default) --}}
    <div id="aiTyping" style="display:none; padding:0 16px 8px; padding-left:52px;">
        <div style="background:#fff; border:1px solid #e5e7eb; padding:10px 14px;
                    border-radius:18px 18px 18px 4px; display:inline-flex; gap:4px;
                    align-items:center; box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <span class="ai-dot" style="width:7px;height:7px;background:#9ca3af;border-radius:50%;animation:aiDotBounce 1.2s infinite;"></span>
            <span class="ai-dot" style="width:7px;height:7px;background:#9ca3af;border-radius:50%;animation:aiDotBounce 1.2s infinite .2s;"></span>
            <span class="ai-dot" style="width:7px;height:7px;background:#9ca3af;border-radius:50%;animation:aiDotBounce 1.2s infinite .4s;"></span>
        </div>
    </div>

    {{-- Input area --}}
    <div style="padding:12px 16px; border-top:1px solid #f1f5f9; background:#fff;
                display:flex; gap:8px; align-items:flex-end;">
        <textarea id="aiInput" rows="1" placeholder="Ask a health question..."
                  oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,100)+'px'"
                  onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendAiMsg();}"
                  style="flex:1; border:1px solid #e5e7eb; border-radius:14px;
                         padding:10px 14px; font-size:.82rem; resize:none; outline:none;
                         font-family:inherit; line-height:1.4; background:#f8fafc;
                         transition:border-color .15s; max-height:100px;"
                  onfocus="this.style.borderColor='#035829';this.style.background='#fff'"
                  onblur="this.style.borderColor='#e5e7eb';this.style.background='#f8fafc'"></textarea>
        <button onclick="sendAiMsg()" id="aiSendBtn"
                style="width:40px; height:40px; border-radius:12px;
                       background:linear-gradient(135deg,#035829,#035829);
                       border:none; cursor:pointer; flex-shrink:0;
                       display:flex; align-items:center; justify-content:center;
                       box-shadow:0 2px 8px rgba(29,78,216,.35); transition:opacity .15s;">
            <i class="fas fa-paper-plane" style="color:#fff; font-size:13px;"></i>
        </button>
    </div>

    {{-- Disclaimer --}}
    <div style="padding:6px 16px 10px; text-align:center; font-size:.68rem; color:#9ca3af;">
        <i class="fas fa-shield-alt" style="font-size:9px;"></i>
        For emergencies call
        @if(!empty($settings['site_phone']))
            <strong><a href="tel:{{ $settings['site_phone'] }}" style="color:#035829;">{{ $settings['site_phone'] }}</a></strong>
        @else
            <strong>the hospital directly</strong>
        @endif
        or visit our Emergency Dept. (24/7).
    </div>
</div>

<style>
@keyframes aiDotBounce {
    0%,80%,100% { transform: translateY(0); opacity:.5; }
    40%          { transform: translateY(-6px); opacity:1; }
}
#aiChatToggle:hover { transform:scale(1.1); box-shadow:0 12px 40px rgba(29,78,216,.55); }
#aiMessages::-webkit-scrollbar { width:4px; }
#aiMessages::-webkit-scrollbar-track { background:transparent; }
#aiMessages::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:4px; }
</style>

<script>
var aiOpen      = false;
var aiHistory   = [];   // [{role:'user',parts:[{text:'...'}]}, ...]
var aiBusy      = false;
var aiEndpoint  = "{{ route('ai.chat') }}";
var aiCsrf      = "{{ csrf_token() }}";

function toggleAiChat() {
    aiOpen = !aiOpen;
    var panel = document.getElementById('aiChatPanel');
    var icon  = document.getElementById('aiChatIcon');
    var dot   = document.getElementById('aiUnreadDot');
    if (aiOpen) {
        panel.style.display = 'flex';
        panel.style.flexDirection = 'column';
        dot.style.display = 'none';
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                panel.style.transform = 'scale(1) translateY(0)';
                panel.style.opacity   = '1';
            });
        });
        icon.className = 'fas fa-times';
        setTimeout(function(){ document.getElementById('aiInput').focus(); }, 300);
    } else {
        panel.style.transform = 'scale(.9) translateY(20px)';
        panel.style.opacity   = '0';
        setTimeout(function(){ panel.style.display = 'none'; }, 220);
        icon.className = 'fas fa-robot';
    }
}

function sendQuickMsg(btn) {
    document.getElementById('aiInput').value = btn.textContent.trim();
    document.getElementById('aiSuggestions').style.display = 'none';
    sendAiMsg();
}

function sendAiMsg() {
    if (aiBusy) return;
    var input = document.getElementById('aiInput');
    var text  = input.value.trim();
    if (!text) return;

    input.value = '';
    input.style.height = 'auto';
    document.getElementById('aiSuggestions').style.display = 'none';

    appendMsg('user', text);
    aiBusy = true;
    document.getElementById('aiSendBtn').style.opacity = '.5';
    document.getElementById('aiTyping').style.display  = 'block';
    scrollChat();

    fetch(aiEndpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': aiCsrf,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ message: text, history: aiHistory }),
    })
    .then(function(r){ return r.json(); })
    .then(function(data) {
        document.getElementById('aiTyping').style.display = 'none';
        var reply = data.reply || "Sorry, I couldn't get a response. Please try again.";
        appendMsg('model', reply);

        // Update history (keep last 10 turns = 20 items)
        aiHistory.push({ role:'user',  parts:[{text: text}] });
        aiHistory.push({ role:'model', parts:[{text: reply}] });
        if (aiHistory.length > 20) aiHistory = aiHistory.slice(-20);
    })
    .catch(function() {
        document.getElementById('aiTyping').style.display = 'none';
        appendMsg('model', 'Sorry, something went wrong. Please check your connection and try again.');
    })
    .finally(function() {
        aiBusy = false;
        document.getElementById('aiSendBtn').style.opacity = '1';
        scrollChat();
        // Show unread dot if panel is closed
        if (!aiOpen) document.getElementById('aiUnreadDot').style.display = 'block';
    });
}

function appendMsg(role, text) {
    var msgs = document.getElementById('aiMessages');
    var isUser = (role === 'user');

    var wrapper = document.createElement('div');
    wrapper.style.cssText = 'display:flex; gap:8px; align-items:flex-end;'
                          + (isUser ? 'flex-direction:row-reverse;' : '');

    // Avatar
    var av = document.createElement('div');
    av.style.cssText = 'width:28px;height:28px;border-radius:50%;flex-shrink:0;'
                     + 'display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff;'
                     + (isUser
                         ? 'background:linear-gradient(135deg,#4f46e5,#7c3aed);'
                         : 'background:linear-gradient(135deg,#035829,#06b6d4);');
    av.innerHTML = isUser ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';

    // Bubble
    var bubble = document.createElement('div');
    bubble.style.cssText = 'max-width:82%;padding:10px 14px;font-size:.82rem;line-height:1.6;'
                         + (isUser
                             ? 'background:linear-gradient(135deg,#035829,#035829);color:#fff;'
                               + 'border-radius:18px 18px 4px 18px;box-shadow:0 2px 8px rgba(29,78,216,.25);'
                             : 'background:#fff;color:#374151;border:1px solid #e5e7eb;'
                               + 'border-radius:18px 18px 18px 4px;box-shadow:0 1px 4px rgba(0,0,0,.06);');

    // Convert markdown-like bold and newlines
    var formatted = text
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/\n/g, '<br>');
    bubble.innerHTML = formatted;

    wrapper.appendChild(av);
    wrapper.appendChild(bubble);
    msgs.appendChild(wrapper);
    scrollChat();
}

function scrollChat() {
    var msgs = document.getElementById('aiMessages');
    msgs.scrollTop = msgs.scrollHeight;
}

// Show unread dot after 3 seconds if chat was never opened
setTimeout(function() {
    if (!aiOpen) {
        document.getElementById('aiUnreadDot').style.display = 'block';
    }
}, 3000);
</script>
