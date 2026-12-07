// Recalculate the overlay's tab boundary after a submenu expands or collapses.
document.addEventListener('keydown', (event) => {
	if (event.key !== 'Tab' || !(event.target instanceof Element)) return;
	const menu = event.target.closest('.jstemplate-primary-navigation .is-menu-open');
	if (!menu) return;
	const items = [...menu.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex]:not([tabindex="-1"])')]
		.filter(item => item.tabIndex >= 0 && item.getClientRects().length && getComputedStyle(item).visibility !== 'hidden');
	if (!items.length) return;
	event.stopPropagation();
	const first = items[0], last = items[items.length - 1];
	if (event.shiftKey && event.target === first) {
		event.preventDefault();
		last.focus();
	} else if (!event.shiftKey && event.target === last) {
		event.preventDefault();
		first.focus();
	}
}, true);
