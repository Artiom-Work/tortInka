export function initBlogLoadMore() {
	const list = document.querySelector('[data-js-blog-list]');
	const button = document.querySelector('[data-js-blog-more]');
	if (!list || !button) return;

	const step = Number(button.dataset.step) || 3;

	button.addEventListener('click', () => {
		list.querySelectorAll(':scope > li.hidden').forEach((item, index) => {
			if (index < step) item.classList.remove('hidden');
		});

		if (!list.querySelector(':scope > li.hidden')) {
			button.classList.add('hidden');
		}
	});
}