/**
 * Chat Module
 * Handles auto-scroll, file preview, and real-time chat features
 */

class ChatHandler {
    constructor() {
        // DOM Elements
        this.chatBox = document.getElementById('chat-box');
        this.chatForm = document.getElementById('chat-form');
        this.fileInput = document.getElementById('file');
        this.messageInput = document.getElementById('message-input');
        
        // Preview Elements
        this.preview = {
            box: document.getElementById('file-preview'),
            image: document.getElementById('preview-image'),
            video: document.getElementById('preview-video'),
            file: document.getElementById('preview-file'),
            removeBtn: document.getElementById('remove-preview')
        };

        // Theme Elements
        this.themeToggle = document.getElementById('theme-toggle');
        this.themeIconLight = document.getElementById('theme-icon-light');
        this.themeIconDark = document.getElementById('theme-icon-dark');

        this.init();
    }

    init() {
        this.disableScrollRestoration();
        this.initScrollHandler();
        this.initFilePreview();
        this.initLocalTimeConversion();
        this.initScrollPersistence();
        this.initKeyboardShortcuts();
        this.initThemeToggle();
    }

    // ==========================================
    // Scroll Management
    // ==========================================

    disableScrollRestoration() {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
    }

    scrollToBottom() {
        if (!this.chatBox) return;

        // Multiple methods for reliability
        this.chatBox.scrollTop = this.chatBox.scrollHeight;
        this.chatBox.scrollTo({ top: this.chatBox.scrollHeight, behavior: 'instant' });
        this.chatBox.lastElementChild?.scrollIntoView({ behavior: 'instant', block: 'end' });
    }

    scheduleScrolls(delays = [0, 50, 100, 200]) {
        delays.forEach(delay => {
            setTimeout(() => this.scrollToBottom(), delay);
        });
    }

    initScrollHandler() {
        // Initial scroll
        this.scheduleScrolls();

        // Scroll on window load
        window.addEventListener('load', () => {
            this.scheduleScrolls([0, 100, 500]);
        });

        if (!this.chatBox) return;

        // Scroll when images load
        this.chatBox.querySelectorAll('img').forEach(img => {
            if (img.complete) {
                this.scrollToBottom();
            } else {
                img.addEventListener('load', () => this.scrollToBottom());
            }
        });

        // Scroll when videos load
        this.chatBox.querySelectorAll('video').forEach(video => {
            video.addEventListener('loadedmetadata', () => this.scrollToBottom());
        });

        // Observe DOM changes
        const observer = new MutationObserver(() => this.scrollToBottom());
        observer.observe(this.chatBox, {
            childList: true,
            subtree: true,
            attributes: true,
            characterData: true
        });
    }

    // ==========================================
    // File Preview
    // ==========================================

    initFilePreview() {
        if (!this.fileInput) return;

        this.fileInput.addEventListener('change', () => this.handleFileSelect());
        this.preview.removeBtn?.addEventListener('click', () => this.clearPreview());
    }

    handleFileSelect() {
        const file = this.fileInput.files[0];
        if (!file) return;

        this.showPreviewBox();
        this.hideAllPreviews();

        const reader = new FileReader();
        reader.onload = (e) => this.renderPreview(file, e.target.result);
        reader.readAsDataURL(file);
    }

    renderPreview(file, src) {
        const { image, video, file: fileEl } = this.preview;

        if (file.type.startsWith('image/')) {
            image.src = src;
            image.classList.remove('hidden');
            image.onload = () => this.scrollToBottom();
        } else if (file.type.startsWith('video/')) {
            video.src = src;
            video.classList.remove('hidden');
            video.onloadedmetadata = () => this.scrollToBottom();
        } else {
            fileEl.textContent = `📎 ${file.name}`;
            fileEl.classList.remove('hidden');
            setTimeout(() => this.scrollToBottom(), 50);
        }
    }

    showPreviewBox() {
        this.preview.box?.classList.remove('hidden');
    }

    hideAllPreviews() {
        const { image, video, file } = this.preview;
        [image, video, file].forEach(el => el?.classList.add('hidden'));
    }

    clearPreview() {
        if (this.fileInput) this.fileInput.value = '';
        
        this.preview.box?.classList.add('hidden');
        if (this.preview.image) this.preview.image.src = '';
        if (this.preview.video) this.preview.video.src = '';
        
        this.scrollToBottom();
    }

    // ==========================================
    // Time Conversion
    // ==========================================

    initLocalTimeConversion() {
        document.querySelectorAll('.local-time').forEach(el => {
            const utcTime = new Date(`${el.dataset.time} UTC`);
            el.textContent = utcTime.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
        });
    }

    // ==========================================
    // Scroll Persistence
    // ==========================================

    initScrollPersistence() {
        const STORAGE_KEY = 'chatScrollNeeded';

        // Save scroll state on form submit
        this.chatForm?.addEventListener('submit', () => {
            localStorage.setItem(STORAGE_KEY, Date.now().toString());
        });

        // Restore scroll after reload
        const scrollNeeded = localStorage.getItem(STORAGE_KEY);
        if (scrollNeeded) {
            localStorage.removeItem(STORAGE_KEY);
            this.scheduleScrolls([0, 100, 200, 300, 400, 500, 700, 900]);
        }
    }

    // ==========================================
    // Keyboard Shortcuts
    // ==========================================

    initKeyboardShortcuts() {
        this.messageInput?.addEventListener('keydown', (e) => {
            // Enter to send, Shift+Enter for new line
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.chatForm?.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new ChatHandler();
});