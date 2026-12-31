document.addEventListener('DOMContentLoaded', () => {
    // 1. Accessible Show/Hide Password Toggle
    document.querySelectorAll('[data-auto-submit]').forEach((select) => {
        select.addEventListener('change', () => {
            select.closest('form')?.requestSubmit();
        });
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        const targetId = button.getAttribute('data-toggle-password');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi',
            );

            const eyeOpen = button.querySelector('[data-icon-show]');
            const eyeOff = button.querySelector('[data-icon-hide]');
            if (eyeOpen && eyeOff) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeOff.classList.toggle('hidden', !isHidden);
            }
        });
    });

    // 2. Reusable Native <dialog> Confirmation Modal for Destructive Actions
    const confirmDialog = document.getElementById('confirm-delete-dialog');
    const confirmForm = document.getElementById('confirm-delete-form');
    const confirmTargetName = document.getElementById('confirm-delete-target');

    if (confirmDialog && confirmForm) {
        document.querySelectorAll('[data-delete-action]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const action = trigger.getAttribute('data-delete-action');
                const label = trigger.getAttribute('data-delete-label') || 'data ini';
                if (!action) return;

                confirmForm.setAttribute('action', action);
                if (confirmTargetName) {
                    confirmTargetName.textContent = label;
                }
                confirmDialog.showModal();
            });
        });

        confirmDialog.querySelectorAll('[data-dialog-cancel]').forEach((cancelBtn) => {
            cancelBtn.addEventListener('click', () => confirmDialog.close());
        });

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutside = (event, dialog) => {
                const rect = dialog.getBoundingClientRect();
                return (
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom
                );
            };
            let pressedOutside = false;
            confirmDialog.addEventListener('pointerdown', (event) => {
                pressedOutside = isOutside(event, confirmDialog);
            });
            confirmDialog.addEventListener('pointerup', (event) => {
                if (pressedOutside && isOutside(event, confirmDialog)) {
                    confirmDialog.close();
                }
            });
        }
    }

    // 3. Native <dialog> Navigation Drawer for Mobile Breakpoints
    const drawer = document.getElementById('drawer');
    const openBtn = document.getElementById('drawer-open');
    if (!drawer || !openBtn) return;

    const scroller = drawer.querySelector('.Drawer-scroller');
    const sheet = drawer.querySelector('.Drawer-sheet');
    const closeBtn = document.getElementById('drawer-close');
    if (!scroller || !sheet) return;

    async function openDrawer() {
        drawer.showModal();

        if (!CSS.supports('scroll-initial-target', 'nearest')) {
            scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
            await new Promise((resolve) =>
                requestAnimationFrame(() => requestAnimationFrame(resolve)),
            );
        }

        scroller.scrollTo({ left: 0, behavior: 'auto' });
    }

    function closeDrawer() {
        scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
    }

    if (!CSS.supports('animation-timeline: scroll()')) {
        scroller.addEventListener('scroll', () => {
            const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / sheet.offsetWidth));
            drawer.style.setProperty('--drawer-backdrop', String(ratio));
        });
    }

    const visibleThreshold = 1 / Math.max(window.innerWidth, 320);
    const observer = new IntersectionObserver(
        (entries) => {
            const entry = entries.at(-1);
            if (!entry) return;
            if (entry.intersectionRatio < visibleThreshold && drawer.open) {
                drawer.close();
                openBtn.setAttribute('aria-expanded', 'false');
            } else if (entry.intersectionRatio === 1) {
                openBtn.setAttribute('aria-expanded', 'true');
            }
        },
        { root: drawer, threshold: [visibleThreshold, 1] },
    );
    observer.observe(sheet);

    openBtn.addEventListener('click', openDrawer);
    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);

    drawer.addEventListener('click', (event) => {
        if (!sheet.contains(event.target)) {
            closeDrawer();
        }
    });

    drawer.addEventListener('cancel', (event) => {
        if (event.cancelable) {
            event.preventDefault();
            closeDrawer();
        }
    });
});
