/**
 *
 * This file is part of the "Download library" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

(() => {
	// Ask before deleting or archiving a document
	document.addEventListener('click', (event) => {
		const button = event.target.closest('.tx-downloadlibrary [data-confirm]');
		if (button && !window.confirm(button.dataset.confirm)) {
			event.preventDefault();
		}
	});

	// Highlight the labels of the fields with errors
	const markErrors = () => {
		document.querySelectorAll('.tx-downloadlibrary [data-error-field]').forEach((error) => {
			document.getElementById(error.dataset.errorField + 'Label')?.classList.add('error');
		});
	};
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', markErrors);
	} else {
		markErrors();
	}
})();
