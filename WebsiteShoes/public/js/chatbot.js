document.addEventListener('DOMContentLoaded', function () {
    const widget = document.getElementById('aiChatbotWidget');
    if (!widget || widget.dataset.chatbotInitialized === '1') return;
    widget.dataset.chatbotInitialized = '1';

    const toggleBtn = document.getElementById('chatToggleBtn');
    const closeBtn = document.getElementById('chatCloseBtn');
    const expandBtn = document.getElementById('chatExpandBtn');
    const backdrop = document.getElementById('chatBackdrop');
    const chatBox = document.getElementById('chatBox');
    const chatBody = document.getElementById('chatBody');
    const historyContainer = document.getElementById('aiHistoryContainer');
    const resultContainer = document.getElementById('aiResult');
    const form = widget.querySelector('form');
    const submitBtn = document.getElementById('aiSubmitBtn');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let historyLoaded = false;

    function scrollToBottom() {
        if (chatBody) {
            chatBody.scrollTop = chatBody.scrollHeight;
        }
    }

    function appendAiNotice(text, isError) {
        if (!resultContainer) return;
        const msg = document.createElement('div');
        msg.className = 'chat-msg ai';
        if (isError) {
            msg.style.color = '#b02a37';
        }
        msg.textContent = text;
        resultContainer.appendChild(msg);
        scrollToBottom();
    }

    function buildUserPreviewText(payload) {
        const foot = Number(payload.foot_length_cm);
        if (payload.mode === 'size') {
            return `Tôi đang xem mẫu này với chiều dài chân là ${foot} cm, không biết có size nào phù hợp không?`;
        }

        const genderMap = {
            male: ' dành cho Nam',
            female: ' dành cho Nữ',
            unisex: ' dành cho Unisex',
        };
        const genderPhrase = genderMap[payload.gender] || '';
        const needType = (payload.need_type || '').trim();
        const min = payload.price_min ? Number(payload.price_min).toLocaleString('vi-VN') : null;
        const max = payload.price_max ? Number(payload.price_max).toLocaleString('vi-VN') : null;

        let pricePhrase = '';
        if (min && max) {
            pricePhrase = ` nằm trong khoảng giá ${min} - ${max} vnđ`;
        } else if (min) {
            pricePhrase = ` có giá từ ${min} vnđ trở lên`;
        } else if (max) {
            pricePhrase = ` có giá dưới ${max} vnđ`;
        }

        return `Tôi cần tìm giày phục vụ nhu cầu ${needType}${genderPhrase} với chiều dài chân là ${foot} cm${pricePhrase}`;
    }

    async function loadHistoryIfNeeded() {
        const historyUrl = widget.dataset.historyUrl;
        if (!historyUrl || historyLoaded || !historyContainer) return;

        historyLoaded = true;
        try {
            const res = await fetch(historyUrl, {
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) return;

            const data = await res.json();
            if (data.html) {
                historyContainer.innerHTML = data.html;
                scrollToBottom();
            }
        } catch (err) {
            // Bỏ qua nếu không tải được lịch sử
        }
    }

    function setExpanded(expanded) {
        widget.classList.toggle('is-expanded', expanded);
        if (expandBtn) {
            expandBtn.className = expanded ? 'fa fa-compress' : 'fa fa-expand';
            expandBtn.title = expanded ? 'Thu nhỏ về góc màn hình' : 'Phóng to khung chat';
        }
        scrollToBottom();
    }

    function toggleChat() {
        const isOpen = chatBox.style.display === 'flex' || widget.classList.contains('is-expanded');

        if (isOpen) {
            setExpanded(false);
            chatBox.style.display = 'none';
        } else {
            chatBox.style.display = 'flex';
            loadHistoryIfNeeded();
            scrollToBottom();
        }
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleChat);
    if (closeBtn) closeBtn.addEventListener('click', toggleChat);

    if (expandBtn) {
        expandBtn.addEventListener('click', function () {
            const willExpand = !widget.classList.contains('is-expanded');
            chatBox.style.display = 'flex';
            setExpanded(willExpand);
            loadHistoryIfNeeded();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setExpanded(false);
            chatBox.style.display = 'flex';
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && widget.classList.contains('is-expanded')) {
            setExpanded(false);
            chatBox.style.display = 'flex';
        }
    });

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());

            if (!payload.foot_length_cm || Number(payload.foot_length_cm) <= 0) {
                appendAiNotice('Vui lòng nhập chiều dài bàn chân hợp lệ (cm).', true);
                return;
            }

            const turns = chatBody.querySelectorAll('.chat-turn');
            const lastTimestamp = turns.length > 0
                ? (turns[turns.length - 1].dataset.timestamp || null)
                : null;
            if (lastTimestamp) {
                payload.last_timestamp = lastTimestamp;
            }

            const originalText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'AI đang phân tích...';
            }

            const pendingTurn = document.createElement('div');
            pendingTurn.className = 'chat-turn';
            pendingTurn.style.marginTop = '10px';

            const userBubble = document.createElement('div');
            userBubble.className = 'chat-msg user';
            userBubble.textContent = buildUserPreviewText(payload);

            const loadingBubble = document.createElement('div');
            loadingBubble.className = 'chat-msg ai';
            loadingBubble.textContent = 'Đang kiểm tra bảng size và tìm sản phẩm phù hợp...';

            pendingTurn.appendChild(userBubble);
            pendingTurn.appendChild(loadingBubble);
            resultContainer.appendChild(pendingTurn);
            scrollToBottom();

            try {
                const res = await fetch(widget.dataset.recommendUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                pendingTurn.remove();

                if (!res.ok) {
                    if (res.status === 422 && data.errors) {
                        const firstErr = Object.values(data.errors).flat()[0];
                        appendAiNotice(firstErr || 'Thông tin nhập vào chưa hợp lệ.', true);
                    } else if (res.status === 429) {
                        appendAiNotice('Bạn gửi yêu cầu quá nhanh, vui lòng đợi một lát rồi thử lại nhé.', true);
                    } else if (data.html) {
                        resultContainer.insertAdjacentHTML('beforeend', data.html);
                    } else {
                        appendAiNotice(data.message || 'Hệ thống AI đang bận, vui lòng thử lại sau ít phút.', false);
                    }
                } else if (data.html) {
                    resultContainer.insertAdjacentHTML('beforeend', data.html);
                } else if (data.message) {
                    appendAiNotice(data.message, false);
                }
            } catch (err) {
                pendingTurn.remove();
                appendAiNotice('Hệ thống AI đang bận, vui lòng thử lại sau ít phút.', true);
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
                scrollToBottom();
            }
        });
    }
});
