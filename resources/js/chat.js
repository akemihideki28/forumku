// === Auto Scroll & File Preview Handler ===

document.addEventListener('DOMContentLoaded', () => {
    const chatBox = document.getElementById('chat-box');
    const fileInput = document.getElementById('file');
    const previewBox = document.getElementById('file-preview');
    const previewImg = document.getElementById('preview-image');
    const previewVid = document.getElementById('preview-video');
    const previewFile = document.getElementById('preview-file');
    const removeBtn = document.getElementById('remove-preview');
    const chatForm = document.getElementById('chat-form');

    // Disable scroll restoration
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    // === SCROLL HANDLER ===
    const forceScrollToBottom = () => {
        if (!chatBox) return;

        // Direct scroll
        chatBox.scrollTop = chatBox.scrollHeight;

        // ScrollTo (fallback)
        chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'instant' });

        // Last message scroll
        chatBox.lastElementChild?.scrollIntoView({ behavior: 'instant', block: 'end' });
    };

    // Multiple timed scroll attempts
    const scheduleScrolls = (times = [0, 50, 100, 200]) => {
        times.forEach(t => setTimeout(forceScrollToBottom, t));
    };

    // Run scroll when DOM ready
    scheduleScrolls();

    // Run scroll when window loaded
    window.addEventListener('load', () => scheduleScrolls([0, 100, 500]));

    // Re-scroll when media is loaded
    if (chatBox) {
        chatBox.querySelectorAll('img').forEach(img =>
            img.complete
                ? forceScrollToBottom()
                : img.addEventListener('load', forceScrollToBottom)
        );

        chatBox.querySelectorAll('video').forEach(video =>
            video.addEventListener('loadedmetadata', forceScrollToBottom)
        );

        // Observe chatBox for dynamic updates
        const observer = new MutationObserver(forceScrollToBottom);
        observer.observe(chatBox, { childList: true, subtree: true, attributes: true, characterData: true });
    }

    // === FILE PREVIEW HANDLER ===
    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (!file) return;

            previewBox.classList.remove('hidden');
            [previewImg, previewVid, previewFile].forEach(el => el.classList.add('hidden'));

            const reader = new FileReader();
            reader.onload = e => {
                const src = e.target.result;
                if (file.type.startsWith('image/')) {
                    previewImg.src = src;
                    previewImg.classList.remove('hidden');
                    previewImg.onload = forceScrollToBottom;
                } else if (file.type.startsWith('video/')) {
                    previewVid.src = src;
                    previewVid.classList.remove('hidden');
                    previewVid.onloadedmetadata = forceScrollToBottom;
                } else {
                    previewFile.textContent = `📎 ${file.name}`;
                    previewFile.classList.remove('hidden');
                    setTimeout(forceScrollToBottom, 50);
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // Remove preview
    removeBtn?.addEventListener('click', () => {
        if (fileInput) fileInput.value = '';
        previewBox.classList.add('hidden');
        previewImg.src = '';
        previewVid.src = '';
        forceScrollToBottom();
    });

    // === LOCAL TIME CONVERSION ===
    document.querySelectorAll('.local-time').forEach(el => {
        const utcTime = new Date(`${el.dataset.time} UTC`);
        el.textContent = utcTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    });

    // === SCROLL PERSISTENCE BETWEEN RELOAD ===
    chatForm?.addEventListener('submit', () => {
        localStorage.setItem('chatScrollNeeded', Date.now().toString());
    });

    const scrollNeeded = localStorage.getItem('chatScrollNeeded');
    if (scrollNeeded) {
        localStorage.removeItem('chatScrollNeeded');
        scheduleScrolls([0, 100, 200, 300, 400, 500, 700, 900]);
    }
});
