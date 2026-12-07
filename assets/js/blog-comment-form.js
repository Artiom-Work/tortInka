export function initCommentForm() {
	const dialog = document.getElementById('commentModal');
	const form = dialog?.querySelector('[data-comment-form]');

	if (!dialog || !form) return;

	// Одно окно на все записи: запоминаем, к какой записи относится нажатая кнопка
	document.addEventListener('click', (e) => {
		const btn = e.target.closest('[data-post-id]');
		if (btn) form.elements['comment_post_ID'].value = btn.dataset.postId;
	});

	form.addEventListener('submit', async (e) => {
		e.preventDefault();

		const submitBtn = form.querySelector('[type="submit"]');
		submitBtn.disabled = true;

		const data = new FormData(form);
		data.append('action', 'tortinka_post_comment');

		let ok = false;

		try {
			const res = await fetch(themeSettings.ajaxUrl, { method: 'POST', body: data });
			ok = (await res.json()).success === true;
		} catch (err) {
			ok = false;
		}

		dialog.close();
		if (ok) form.reset();
		document.getElementById(ok ? 'commentSuccessModal' : 'errorSubmitModal')?.showModal();
		submitBtn.disabled = false;
	});
}