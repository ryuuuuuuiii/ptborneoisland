import { getCurrentLang } from './i18n';

const STORAGE_KEY = 'borneo_ai_chat_history_v1';
const MAX_HISTORY = 16;

function escapeHtml(text) {
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatMessageHtml(rawText) {
    const safe = escapeHtml(rawText.trim());

    const lines = safe.split(/\r?\n/);
    const blocks = [];
    let listItems = [];

    const flushList = () => {
        if (listItems.length > 0) {
            blocks.push(`<ul class="list-disc pl-4 space-y-1 my-1.5">${listItems.join('')}</ul>`);
            listItems = [];
        }
    };

    const applyInline = (line) =>
        line
            .replace(/\*\*(.+?)\*\*/g, '<strong class="font-semibold text-[#13281B]">$1</strong>')
            .replace(/`([^`]+)`/g, '<code class="px-1 py-0.5 rounded bg-[#ECE5D8] text-xs font-mono">$1</code>');

    for (const line of lines) {
        const trimmed = line.trim();
        if (trimmed === '') {
            flushList();
            blocks.push('<div class="h-1.5"></div>');
            continue;
        }

        const headingMatch = trimmed.match(/^#{1,4}\s+(.+)$/);
        if (headingMatch) {
            flushList();
            blocks.push(`<p class="font-semibold text-[#13281B] mt-1.5 leading-snug">${applyInline(headingMatch[1])}</p>`);
            continue;
        }

        const bulletMatch = trimmed.match(/^(?:[-•*]|\d+[.)])\s+(.+)$/);
        if (bulletMatch) {
            listItems.push(`<li>${applyInline(bulletMatch[1])}</li>`);
            continue;
        }

        flushList();
        blocks.push(`<p class="leading-relaxed">${applyInline(trimmed)}</p>`);
    }

    flushList();
    return blocks.join('');
}

function loadHistory() {
    try {
        const raw = sessionStorage.getItem(STORAGE_KEY);
        if (!raw) return [];
        const parsed = JSON.parse(raw);
        if (!Array.isArray(parsed)) return [];
        return parsed
            .filter((m) => m && (m.role === 'user' || m.role === 'assistant') && typeof m.content === 'string')
            .slice(-MAX_HISTORY);
    } catch {
        return [];
    }
}

function saveHistory(history) {
    try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history.slice(-MAX_HISTORY)));
    } catch {
        // Ignore storage quota errors
    }
}

function createBubble(role, text, isError = false) {
    const wrapper = document.createElement('div');
    wrapper.className = role === 'user' ? 'flex justify-end' : 'flex items-start gap-2.5';

    if (role === 'user') {
        const bubble = document.createElement('div');
        bubble.className = 'max-w-[82%] rounded-2xl rounded-br-md bg-[#1A3524] text-[#F7F5EE] px-3.5 py-2.5 text-sm leading-relaxed shadow-sm whitespace-pre-wrap break-words';
        bubble.textContent = text;
        wrapper.appendChild(bubble);
        return wrapper;
    }

    const avatar = document.createElement('div');
    avatar.className = 'w-7 h-7 rounded-full bg-[#1A3524] text-[#DFC89F] flex items-center justify-center shrink-0 mt-0.5';
    avatar.innerHTML = `<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/></svg>`;

    const bubble = document.createElement('div');
    bubble.className = isError
        ? 'max-w-[85%] rounded-2xl rounded-tl-md bg-amber-50 border border-amber-200 text-amber-900 px-3.5 py-2.5 text-sm leading-relaxed shadow-xs break-words'
        : 'max-w-[85%] rounded-2xl rounded-tl-md bg-white border border-[#E0D8C8] text-[#1A2E21] px-3.5 py-2.5 text-sm shadow-xs break-words';
    bubble.innerHTML = formatMessageHtml(text);

    wrapper.appendChild(avatar);
    wrapper.appendChild(bubble);
    return wrapper;
}

function createTypingIndicator() {
    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-start gap-2.5';
    wrapper.innerHTML = `
        <div class="w-7 h-7 rounded-full bg-[#1A3524] text-[#DFC89F] flex items-center justify-center shrink-0 mt-0.5">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/></svg>
        </div>
        <div class="rounded-2xl rounded-tl-md bg-white border border-[#E0D8C8] px-4 py-3 flex items-center gap-1.5 shadow-xs" aria-label="Asisten AI sedang mengetik">
            <span class="ai-typing-dot"></span>
            <span class="ai-typing-dot"></span>
            <span class="ai-typing-dot"></span>
        </div>
    `;
    return wrapper;
}

function mountAiChatSession({
    root,
    messagesEl,
    suggestionsEl,
    form,
    input,
    sendBtn,
    resetBtn,
    promptButtons = [],
}) {
    const endpoint = root.dataset.endpoint || '/ai-chat';
    const companyName = root.dataset.companyName || 'PT Borneo Island';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let isSending = false;
    let history = loadHistory();

    function scrollToBottom() {
        const scroller = messagesEl.closest('.ai-chat-scroll') || messagesEl;
        scroller.scrollTop = scroller.scrollHeight;
    }

    function autoResizeInput() {
        input.style.height = 'auto';
        const nextHeight = Math.min(input.scrollHeight, 112);
        input.style.height = `${nextHeight}px`;
        input.style.overflowY = input.scrollHeight > 112 ? 'auto' : 'hidden';
    }

    function renderMessages() {
        messagesEl.innerHTML = '';

        const isEn = getCurrentLang() === 'en';
        const welcomeText = isEn
            ? `Hello! I'm the **${companyName} AI Assistant**. How can I help you with Natural Seashell Powder, Dried Corncobs, Dried Banana Leaf Powder, packaging prices, or land dosage estimates?`
            : `Halo! Saya **Asisten AI ${companyName}**. Ada yang bisa saya bantu mengenai Bubuk Cangkang Kerang, Bonggol Jagung Kering, Bubuk Daun Pisang Kering, harga kemasan, atau perhitungan dosis lahan Anda?`;
        messagesEl.appendChild(createBubble('assistant', welcomeText));

        history.forEach((item) => {
            messagesEl.appendChild(createBubble(item.role, item.content));
        });

        if (suggestionsEl) {
            suggestionsEl.classList.toggle('hidden', history.length > 0);
        }

        scrollToBottom();
    }

    async function sendMessage(rawText) {
        const text = rawText.trim();
        if (!text || isSending) return;

        isSending = true;
        sendBtn.disabled = true;
        input.disabled = true;

        const prevHistory = history.slice(-MAX_HISTORY);

        messagesEl.appendChild(createBubble('user', text));
        if (suggestionsEl) {
            suggestionsEl.classList.add('hidden');
        }

        const typingEl = createTypingIndicator();
        messagesEl.appendChild(typingEl);
        scrollToBottom();

        try {
            const lang = getCurrentLang();
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Site-Locale': lang,
                },
                body: JSON.stringify({
                    message: text,
                    locale: lang,
                    history: prevHistory,
                }),
            });

            const data = await response.json().catch(() => ({}));
            typingEl.remove();

            if (!response.ok || !data.ok || !data.reply) {
                const fallbackErr = lang === 'en'
                    ? 'Sorry, there was an error contacting the AI Assistant. Please try again.'
                    : 'Maaf, terjadi gangguan saat menghubungi Asisten AI. Silakan coba lagi.';
                const errMsg = data.message || fallbackErr;
                messagesEl.appendChild(createBubble('assistant', errMsg, true));
            } else {
                history.push({ role: 'user', content: text });
                history.push({ role: 'assistant', content: data.reply });
                if (history.length > MAX_HISTORY) {
                    history = history.slice(-MAX_HISTORY);
                }
                saveHistory(history);
                messagesEl.appendChild(createBubble('assistant', data.reply));
            }
        } catch {
            typingEl.remove();
            const netErr = getCurrentLang() === 'en'
                ? 'Connection lost. Please check your internet connection and try sending again.'
                : 'Koneksi terputus. Mohon periksa jaringan internet Anda lalu coba kirim ulang.';
            messagesEl.appendChild(createBubble('assistant', netErr, true));
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            input.disabled = false;
            scrollToBottom();
            input.focus();
        }
    }

    resetBtn?.addEventListener('click', () => {
        if (isSending) return;
        history = [];
        saveHistory(history);
        renderMessages();
        input.focus();
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = input.value;
        if (!text.trim() || isSending) return;
        input.value = '';
        autoResizeInput();
        sendMessage(text);
    });

    input.addEventListener('input', autoResizeInput);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    promptButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const prompt = btn.dataset.aiPrompt || '';
            if (prompt) {
                sendMessage(prompt);
            }
        });
    });

    renderMessages();
    window.addEventListener('borneo:langchange', () => {
        if (!isSending) renderMessages();
    });

    return {
        scrollToBottom,
        focusInput: () => input.focus(),
    };
}

export function initAiChatWidget() {
    const widget = document.getElementById('aiChatWidget');
    if (!widget) return;

    const panel = document.getElementById('aiChatPanel');
    const toggleBtn = document.getElementById('aiChatToggleBtn');
    const closeBtn = document.getElementById('aiChatCloseBtn');
    const resetBtn = document.getElementById('aiChatResetBtn');
    const messagesEl = document.getElementById('aiChatMessages');
    const suggestionsEl = document.getElementById('aiChatSuggestions');
    const form = document.getElementById('aiChatForm');
    const input = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiChatSendBtn');

    if (!panel || !toggleBtn || !messagesEl || !form || !input || !sendBtn) return;

    const iconOpen = toggleBtn.querySelector('[data-ai-icon-open]');
    const iconClose = toggleBtn.querySelector('[data-ai-icon-close]');
    const pulseDot = toggleBtn.querySelector('[data-ai-pulse]');
    const btnLabel = toggleBtn.querySelector('[data-ai-btn-label]');

    const session = mountAiChatSession({
        root: widget,
        messagesEl,
        suggestionsEl,
        form,
        input,
        sendBtn,
        resetBtn,
        promptButtons: Array.from(suggestionsEl?.querySelectorAll('[data-ai-prompt]') || []),
    });

    let isOpen = false;

    function setOpenState(open) {
        isOpen = open;
        panel.classList.toggle('hidden', !open);
        panel.classList.toggle('is-open', open);
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');

        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
        pulseDot?.classList.toggle('hidden', open);
        if (btnLabel) {
            btnLabel.textContent = open ? 'Tutup Chat' : 'Chat AI';
        }

        if (open) {
            session.scrollToBottom();
            setTimeout(() => session.focusInput(), 120);
        }
    }

    toggleBtn.addEventListener('click', () => setOpenState(!isOpen));
    closeBtn?.addEventListener('click', () => setOpenState(false));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) {
            setOpenState(false);
        }
    });
}

export function initAiChatPage() {
    const pageRoot = document.getElementById('aiChatPage');
    if (!pageRoot) return;

    const messagesEl = document.getElementById('aiPageMessages');
    const suggestionsEl = document.getElementById('aiPageSuggestions');
    const form = document.getElementById('aiPageForm');
    const input = document.getElementById('aiPageInput');
    const sendBtn = document.getElementById('aiPageSendBtn');
    const resetBtn = document.getElementById('aiPageResetBtn');

    if (!messagesEl || !form || !input || !sendBtn) return;

    mountAiChatSession({
        root: pageRoot,
        messagesEl,
        suggestionsEl,
        form,
        input,
        sendBtn,
        resetBtn,
        promptButtons: Array.from(pageRoot.querySelectorAll('[data-ai-prompt]')),
    });
}
