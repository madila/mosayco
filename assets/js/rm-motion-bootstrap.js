document.addEventListener('DOMContentLoaded', () => {
	const {scrolled, scrollY} = window;
	const isScrolled = scrollY > 0;

	if (scrolled !== isScrolled) {
		window.scrolled = isScrolled;
		document.documentElement.classList.toggle('scrolled', isScrolled);
	}
});
