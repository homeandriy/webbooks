import Swiper from 'swiper';
import { A11y, Navigation, Zoom } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/a11y';
import 'swiper/css/zoom';
import '../assets/css/gallery.css';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function createViewer(stage, main, counter, initialSlide = 0, zoom = false) {
    const count = main.querySelectorAll('.swiper-slide').length;
    const previous = stage.querySelector('[data-gallery-prev]');
    const next = stage.querySelector('[data-gallery-next]');
    const slider = new Swiper(main, {
        modules: [A11y, Navigation, Zoom],
        initialSlide,
        slidesPerView: 1,
        slidesPerGroup: 1,
        longSwipesRatio: 0.2,
        threshold: 8,
        loop: count > 1,
        speed: reducedMotion ? 0 : 300,
        watchOverflow: true,
        zoom: zoom ? {maxRatio: 3, toggle: true, panOnMouseMove: false} : false,
        navigation: {prevEl: previous, nextEl: next},
        a11y: {
            prevSlideMessage: previous?.getAttribute('aria-label') || '',
            nextSlideMessage: next?.getAttribute('aria-label') || '',
        },
    });
    const updateCounter = () => {
        counter.textContent = (slider.realIndex + 1) + ' / ' + count;
        counter.setAttribute('aria-label', counter.dataset.position
            .replace('%1$d', String(slider.realIndex + 1)).replace('%2$d', String(count)));
    };
    slider.on('realIndexChange', updateCounter);
    updateCounter();
    return slider;
}

function navigate(event, viewer) {
    if (!viewer || !['ArrowRight', 'ArrowLeft'].includes(event.key)) return;
    event.preventDefault();
    event.stopPropagation();
    if (event.key === 'ArrowRight') viewer.slideNext();
    else viewer.slidePrev();
}

export function initializeGalleries() {
    document.querySelectorAll('[data-book-gallery]').forEach(root => {
        if (root.dataset.initialized) return;
        root.dataset.initialized = 'true';
        const stage = root.querySelector('[data-gallery-stage]');
        const main = stage.querySelector('.book-gallery-main');
        // Save uninitialized markup: loop mode can reorder live slides.
        const pristineMain = main.cloneNode(true);
        const viewer = createViewer(stage, main, root.querySelector('[data-gallery-counter]'));
        const dialog = root.querySelector('dialog');
        const dialogStage = dialog.querySelector('[data-gallery-dialog-stage]');
        const content = dialog.querySelector('[data-gallery-dialog-content]');
        const expand = root.querySelector('[data-gallery-expand]');
        let expandedViewer = null;

        function openDialog() {
            if (dialog.open) return;
            const expandedMain = pristineMain.cloneNode(true);
            content.replaceChildren(expandedMain);
            dialog.showModal();
            expandedViewer = createViewer(dialogStage, expandedMain,
                dialog.querySelector('[data-gallery-dialog-counter]'), viewer.realIndex, true);
        }
        expand.addEventListener('click', openDialog);
        main.addEventListener('click', event => {
            if (event.target instanceof HTMLImageElement && viewer.allowClick) openDialog();
        });
        stage.addEventListener('keydown', event => navigate(event, viewer));
        dialog.addEventListener('keydown', event => navigate(event, expandedViewer));
        dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => {
            if (expandedViewer) {
                viewer.slideToLoop(expandedViewer.realIndex, 0);
                expandedViewer.destroy(true, true);
                expandedViewer = null;
            }
            content.replaceChildren();
            expand.focus({preventScroll: true});
        });
    });
}

initializeGalleries();
