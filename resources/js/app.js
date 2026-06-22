// resources/js/app.js
import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import './chat.js';
import './notifications.js';
import lottie from 'lottie-web';

// Import Rive
import { Rive } from '@rive-app/canvas';

document.addEventListener('DOMContentLoaded', () => {
    // =============================================
    // Rive Animation sebagai Background Login
    // (Untuk halaman login/register)
    // =============================================
    const loginBgCanvas = document.getElementById('riveBackground');
    
    if (loginBgCanvas) {
        // Set canvas size to full screen
        const resizeLoginCanvas = () => {
            loginBgCanvas.width = window.innerWidth;
            loginBgCanvas.height = window.innerHeight;
        };
        resizeLoginCanvas();

        const loginBgRive = new Rive({
            src: '/animations/6421-12447-anime-girl.riv',
            canvas: loginBgCanvas,
            autoplay: true,
            stateMachines: 'State Machine 1',
            fit: 'cover', // Cover seluruh area
            alignment: 'center',
            onLoad: () => {
                console.log('Login Background Rive animation loaded!');
                loginBgRive.resizeDrawingSurfaceToCanvas();
            },
            onLoadError: (err) => {
                console.error('Failed to load login background Rive:', err);
                // Fallback: gradient background
                showFallbackBackground(loginBgCanvas);
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            resizeLoginCanvas();
            if (loginBgRive) {
                loginBgRive.resizeDrawingSurfaceToCanvas();
            }
        });

        // Optional: Mouse tracking untuk interaksi
        document.addEventListener('mousemove', (e) => {
            try {
                const inputs = loginBgRive.stateMachineInputs('State Machine 1');
                if (inputs) {
                    // Cari input untuk mouse X dan Y (nama bisa berbeda di file .riv)
                    const mouseX = inputs.find(i => i.name === 'mouseX' || i.name === 'x');
                    const mouseY = inputs.find(i => i.name === 'mouseY' || i.name === 'y');
                    
                    if (mouseX) mouseX.value = e.clientX / window.innerWidth;
                    if (mouseY) mouseY.value = e.clientY / window.innerHeight;
                }
            } catch (err) {
                // State machine inputs tidak tersedia
            }
        });
    }

    // =============================================
    // Rive Animation sebagai Background Welcome
    // (Untuk halaman welcome/landing page)
    // =============================================
    const welcomeBgCanvas = document.getElementById('riveBackgroundWelcome');
    
    if (welcomeBgCanvas) {
        // Set canvas size to full screen
        const resizeWelcomeCanvas = () => {
            welcomeBgCanvas.width = window.innerWidth;
            welcomeBgCanvas.height = window.innerHeight;
        };
        resizeWelcomeCanvas();

        const welcomeBgRive = new Rive({
            src: '/animations/20576-39205-mouse-following-anime-character.riv',
            canvas: welcomeBgCanvas,
            autoplay: true,
            stateMachines: 'State Machine 1',
            fit: 'cover', // Cover seluruh area
            alignment: 'center',
            onLoad: () => {
                console.log('Welcome Background Rive animation loaded!');
                welcomeBgRive.resizeDrawingSurfaceToCanvas();
            },
            onLoadError: (err) => {
                console.error('Failed to load welcome background Rive:', err);
                // Fallback: gradient background
                showFallbackBackground(welcomeBgCanvas);
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            resizeWelcomeCanvas();
            if (welcomeBgRive) {
                welcomeBgRive.resizeDrawingSurfaceToCanvas();
            }
        });

        // Optional: Mouse tracking untuk interaksi
        document.addEventListener('mousemove', (e) => {
            try {
                const inputs = welcomeBgRive.stateMachineInputs('State Machine 1');
                if (inputs) {
                    // Cari input untuk mouse X dan Y
                    const mouseX = inputs.find(i => i.name === 'mouseX' || i.name === 'x');
                    const mouseY = inputs.find(i => i.name === 'mouseY' || i.name === 'y');
                    
                    if (mouseX) mouseX.value = e.clientX / window.innerWidth;
                    if (mouseY) mouseY.value = e.clientY / window.innerHeight;
                }
            } catch (err) {
                // State machine inputs tidak tersedia
            }
        });
    }

    // =============================================
    // Rive Animation Hero Section (untuk di tengah halaman)
    // =============================================
    const canvas = document.getElementById('riveAnimation');
    
    if (canvas) {
        const rive = new Rive({
            src: '/animations/20576-39205-mouse-following-anime-character.riv',
            canvas: canvas,
            autoplay: true,
            stateMachines: 'State Machine 1',
            onLoad: () => {
                console.log('Rive animation loaded successfully!');
                rive.resizeDrawingSurfaceToCanvas();
            },
            onLoadError: (err) => {
                console.error('Failed to load Rive animation:', err);
            }
        });

        window.addEventListener('resize', () => {
            rive.resizeDrawingSurfaceToCanvas();
        });
    }
});

// Fallback jika Rive gagal load - tampilkan animated gradient
function showFallbackBackground(canvas) {
    const parent = canvas.parentElement;
    if (parent) {
        canvas.style.display = 'none';
        
        const fallback = document.createElement('div');
        fallback.className = 'absolute inset-0 bg-gradient-to-br from-purple-600 via-pink-500 to-purple-800 animate-gradient';
        fallback.innerHTML = `
            <style>
                @keyframes gradient {
                    0%, 100% { background-position: 0% 50%; }
                    50% { background-position: 100% 50%; }
                }
                .animate-gradient {
                    background-size: 200% 200%;
                    animation: gradient 8s ease infinite;
                }
            </style>
        `;
        
        parent.insertBefore(fallback, parent.firstChild);
    }
}