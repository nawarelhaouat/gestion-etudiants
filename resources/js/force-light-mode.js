// Désactive complètement le dark mode
document.documentElement.classList.remove('dark');
document.documentElement.classList.add('light');

// Supprime toute préférence stockée
if (localStorage.getItem('dark-mode') === 'true') {
    localStorage.setItem('dark-mode', 'false');
}

// Override Tailwind dark mode
const style = document.createElement('style');
style.textContent = `
    .dark { display: none !important; }
    .dark\\:bg-gray-800 { background-color: inherit !important; }
    .dark\\:bg-gray-900 { background-color: inherit !important; }
    .dark\\:text-gray-100 { color: inherit !important; }
    .dark\\:text-gray-300 { color: inherit !important; }
    .dark\\:border-gray-700 { border-color: inherit !important; }
`;
document.head.appendChild(style);