const navigation = document.querySelector('.site-navigation');
const menuToggle = navigation.querySelector('.site-navigation-toggle');
const signOut = navigation.querySelector('.site-navigation-signout');
const mobileNavigation = window.matchMedia('(max-width: 40rem)');

function closeMenu() {
    menuToggle.setAttribute('aria-expanded', 'false');
}

menuToggle.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
});

navigation.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        closeMenu();
        menuToggle.focus();
    }
});

document.addEventListener('click', (event) => {
    if (!navigation.contains(event.target)) {
        closeMenu();
    }
});

mobileNavigation.addEventListener('change', closeMenu);

signOut?.addEventListener('click', (event) => {
    if (!window.confirm('Sign out of OpenRoad SA?')) {
        event.preventDefault();
    }
});

navigation.classList.add('site-navigation-ready');
