/* Livewire ships Alpine and its focus plugin, nothing else has to be loaded here. */

const applyTheme = () => {
    document.documentElement.classList.toggle('dark', localStorage.getItem('theme') === 'dark');
};

applyTheme();
document.addEventListener('livewire:navigated', applyTheme);

const pad = (n) => String(n).padStart(2, '0');

const clock = (seconds) => {
    const s = Math.max(0, seconds);
    return `${pad(Math.floor(s / 3600))}:${pad(Math.floor(s / 60) % 60)}:${pad(s % 60)}`;
};

document.addEventListener('alpine:init', () => {
    const { Alpine } = window;

    Alpine.store('theme', {
        value: localStorage.getItem('theme') === 'dark' ? 'dark' : 'light',
        set(value) {
            this.value = value;
            localStorage.setItem('theme', value);
            applyTheme();
        },
        toggle() {
            this.set(this.value === 'dark' ? 'light' : 'dark');
        },
    });

    Alpine.store('timer', { running: false });

    /* The elapsed time is always computed from the start date, so a sleeping tab never drifts. */
    Alpine.data('timer', (start = null) => ({
        text: clock(0),
        interval: null,
        init() {
            Alpine.store('timer').running = start !== null;
            this.tick();
            if (start !== null) {
                this.interval = setInterval(() => this.tick(), 1000);
            }
        },
        destroy() {
            clearInterval(this.interval);
        },
        tick() {
            this.text = clock(start === null ? 0 : Math.floor((Date.now() - new Date(start).getTime()) / 1000));
        },
    }));

    /* Row menu, placed with fixed coordinates so that scrolling tables never crop it. */
    Alpine.data('menu', () => ({
        open: false,
        style: '',
        toggle() {
            if (this.open) {
                return this.close();
            }
            const box = this.$refs.button.getBoundingClientRect();
            const left = Math.max(8, box.right - 232);
            const above = box.bottom + 220 > window.innerHeight;
            this.style = above
                ? `left:${left}px;bottom:${window.innerHeight - box.top + 4}px`
                : `left:${left}px;top:${box.bottom + 4}px`;
            this.open = true;
            this.$nextTick(() => this.items()[0]?.focus());
        },
        close(refocus = false) {
            this.open = false;
            if (refocus) {
                this.$refs.button.focus();
            }
        },
        items() {
            return [...this.$refs.panel.querySelectorAll('[role=menuitem]:not([aria-disabled])')];
        },
        move(step) {
            const items = this.items();
            const next = items.indexOf(document.activeElement) + step;
            items[(next + items.length) % items.length]?.focus();
        },
    }));

    Alpine.data('toasts', () => ({
        list: [],
        push(detail) {
            const toast = { id: Date.now() + Math.random(), type: 'success', ...detail };
            this.list = [...this.list.slice(-2), toast];
            setTimeout(() => this.remove(toast.id), toast.action ? 8000 : 4000);
        },
        remove(id) {
            this.list = this.list.filter((toast) => toast.id !== id);
        },
        act(toast) {
            window.Livewire.dispatch(toast.action.event, toast.action.params ?? {});
            this.remove(toast.id);
        },
    }));
});
