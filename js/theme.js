/**
 * Meridian Theme - Main JavaScript
 * Handles navigation menu toggle and mobile interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeMobileMenu();
});

/**
 * Initialize mobile menu toggle functionality
 */
function initializeMobileMenu() {
    const hamburgerBtn = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');

    if (!hamburgerBtn || !navMenu) {
        console.warn('Menu elements not found');
        return;
    }

    // Toggle menu on hamburger click
    hamburgerBtn.addEventListener('click', toggleMenu);

    // Close menu when clicking on a menu link
    const menuLinks = navMenu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // Close menu when clicking outside
    document.addEventListener('click', handleOutsideClick);
}

/**
 * Toggle mobile menu open/closed state
 */
function toggleMenu() {
    const navMenu = document.getElementById('nav-menu');
    const hamburgerBtn = document.getElementById('hamburger');

    if (!navMenu || !hamburgerBtn) return;

    const isOpen = navMenu.classList.toggle('open');
    hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
}

/**
 * Close mobile menu
 */
function closeMenu() {
    const navMenu = document.getElementById('nav-menu');
    const hamburgerBtn = document.getElementById('hamburger');

    if (!navMenu || !hamburgerBtn) return;

    navMenu.classList.remove('open');
    hamburgerBtn.setAttribute('aria-expanded', 'false');
}

/**
 * Handle clicks outside menu to close it
 */
function handleOutsideClick(event) {
    const navMenu = document.getElementById('nav-menu');
    const hamburgerBtn = document.getElementById('hamburger');

    if (!navMenu || !hamburgerBtn) return;

    const isClickInsideMenu = navMenu.contains(event.target);
    const isClickOnHamburger = hamburgerBtn.contains(event.target);

    if (!isClickInsideMenu && !isClickOnHamburger && navMenu.classList.contains('open')) {
        closeMenu();
    }
}
