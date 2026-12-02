/* KG Studios theme scripts. Vanilla JS, no dependencies. */
(() => {
	'use strict';
	const $ = (s, r = document) => r.querySelector(s);
	const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

	/* Mobile menu */
	const burger = $('.burger');
	const nav = $('#nav');
	if (burger && nav) {
		const set = (open) => {
			nav.classList.toggle('is-open', open);
			burger.setAttribute('aria-expanded', String(open));
		};
		burger.addEventListener('click', () => set(!nav.classList.contains('is-open')));
		nav.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
		addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
	}

	/* Before / after sliders */
	$$('[data-ba]').forEach((fig) => {
		const range = $('.ba__range', fig);
		const set = () => fig.style.setProperty('--pos', range.value + '%');
		range.addEventListener('input', set);
		set();
	});

	/* Quote calculator: indicative range from the per-slide rates set in the Customizer */
	const K = window.KG || {};
	$$('[data-calc]').forEach((box) => {
		const range = $('[data-calc-slides]', box);
		const num = $('[data-calc-n]', box);
		const out = $('[data-calc-range]', box);
		const cta = $('[data-calc-cta]', box);
		const fmt = (v) => new Intl.NumberFormat('en-IN').format(v);
		const update = () => {
			const s = +range.value;
			num.textContent = s;
			out.textContent = `${K.currency || ''}${fmt(s * K.rateLow)} – ${K.currency || ''}${fmt(s * K.rateHigh)}`;
			const u = new URL(cta.href);
			u.searchParams.set('slides', s);
			u.hash = 'contact';
			cta.href = u.toString();
		};
		range.addEventListener('input', update);
		update();
	});

	/* Cookie consent (Google Consent Mode v2). Analytics stays denied until accepted. */
	const banner = $('.consent');
	if (banner) {
		const stored = () => { try { return localStorage.getItem('kg_consent'); } catch (e) { return null; } };
		const choose = (v) => {
			try { localStorage.setItem('kg_consent', v); } catch (e) { /* storage blocked: choice lasts this page only */ }
			if (window.gtag) window.gtag('consent', 'update', { analytics_storage: v });
			banner.hidden = true;
		};
		if (!stored()) banner.hidden = false;
		$$('[data-consent]').forEach((b) => b.addEventListener('click', () => choose(b.dataset.consent)));
		$$('[data-consent-open]').forEach((b) => b.addEventListener('click', () => { banner.hidden = false; }));
	}
})();
