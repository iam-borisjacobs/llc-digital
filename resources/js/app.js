import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Mobile Menu & Dropdown Toggle Logic
document.addEventListener('DOMContentLoaded', function() {
    // Main Hamburger Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if(mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    // Mobile Dropdown 1 Toggle
    const btn1 = document.getElementById('mobile-dropdown-btn-1');
    const content1 = document.getElementById('mobile-dropdown-content-1');
    const chevron1 = document.getElementById('mobile-chevron-1');
    if(btn1 && content1) {
        btn1.addEventListener('click', function() {
            content1.classList.toggle('hidden');
            content1.classList.toggle('flex');
            if (chevron1) chevron1.classList.toggle('rotate-180');
        });
    }
    // Mobile Dropdown 2 Toggle
    const btn2 = document.getElementById('mobile-dropdown-btn-2');
    const content2 = document.getElementById('mobile-dropdown-content-2');
    const chevron2 = document.getElementById('mobile-chevron-2');
    if(btn2 && content2) {
        btn2.addEventListener('click', function() {
            content2.classList.toggle('hidden');
            content2.classList.toggle('flex');
            if (chevron2) chevron2.classList.toggle('rotate-180');
        });
    }
});

