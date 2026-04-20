<div class="chat-wrapper">
    <!-- Nút mở chat -->
    <div class="chat-toggle-btn" onclick="toggleChat()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        <span>Chat ngay</span>
    </div>

    <!-- Khung Chat -->
    <div class="chat-box" id="chatBox">
        <div class="chat-header">
            <span>Hỗ trợ trực tuyến</span>
            <span class="close-chat" onclick="toggleChat()">×</span>
        </div>
        
        <div class="chat-body" id="chatBody">
            <!-- Tin nhắn sẽ được JS đổ vào đây -->
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="chat-message system">
                    <p>Vui lòng <a href="login.php" style="color: #ee4d2d; text-decoration: underline;">đăng nhập</a> để chat với nhân viên hỗ trợ.</p>
                </div>
            <?php else: ?>
                <div class="chat-message system">
                    <p>Xin chào <strong><?php echo $_SESSION['user_name']; ?></strong>! Chúng tôi có thể giúp gì cho bạn?</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="chat-footer">
            <input type="text" id="chatInput" placeholder="Nhập tin nhắn..." onkeypress="handleEnter(event)">
            <button onclick="sendMessage()">➤</button>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    let chatOpen = false;
    let chatInterval = null;

    function toggleChat() {
        const box = document.getElementById('chatBox');
        if (chatOpen) {
            box.style.display = 'none';
            clearInterval(chatInterval); // Tắt cập nhật khi đóng
        } else {
            box.style.display = 'flex';
            loadMessages(); // Tải tin nhắn ngay
            chatInterval = setInterval(loadMessages, 3000); // Cập nhật mỗi 3 giây
            // Cuộn xuống cuối
            scrollToBottom();
        }
        chatOpen = !chatOpen;
    }

    function handleEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function scrollToBottom() {
        const body = document.getElementById('chatBody');
        body.scrollTop = body.scrollHeight;
    }

    // Gửi tin nhắn qua API
    function sendMessage() {
        const input = document.getElementById('chatInput');
        const msg = input.value.trim();
        if (!msg) return;

        const formData = new FormData();
        formData.append('message', msg);

        fetch('api_chat.php?action=send', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                input.value = ''; // Xóa ô nhập
                loadMessages(); // Tải lại tin nhắn ngay lập tức
            }
        });
    }

    // Tải tin nhắn từ API
    function loadMessages() {
        fetch('api_chat.php?action=load')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const body = document.getElementById('chatBody');
                // Giữ lại tin nhắn chào mừng đầu tiên (nếu muốn) hoặc xóa hết render lại
                // Ở đây mình sẽ render nối tiếp vào sau tin chào mừng
                
                // Cách đơn giản: Xóa hết render lại (để tránh trùng lặp)
                // Nhưng phải giữ lại tin chào mừng nếu nó là HTML tĩnh
                // -> Để đơn giản cho bài tập: Xóa hết và render lại từ data API
                
                let html = '';
                // (Giữ lại tin chào mừng PHP nếu cần, ở đây mình render lại từ đầu)
                // html += '<div class="chat-message system"><p>Hệ thống kết nối...</p></div>';

                data.data.forEach(msg => {
                    let className = (msg.type === 'khach') ? 'me' : 'admin';
                    html += `<div class="chat-message ${className}">
                                <div class="msg-content">${msg.msg}</div>
                                <div class="msg-time">${msg.time}</div>
                             </div>`;
                });
                
                // Chỉ cập nhật nếu có thay đổi để tránh nháy (nâng cao), ở đây cập nhật luôn
                const currentContent = body.innerHTML;
                // Chỉ update phần tin nhắn động, giữ nguyên tin nhắn chào mừng nếu chưa có tin nào
                if (data.data.length > 0) {
                     // Tìm thẻ div chào mừng
                     const welcomeMsg = body.querySelector('.system');
                     body.innerHTML = (welcomeMsg ? welcomeMsg.outerHTML : '') + html;
                }
            }
        });
    }
</script>