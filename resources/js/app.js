import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;

window.sliraGenerateQrDataUrl = async function (text) {
    try {
        return await QRCode.toDataURL(String(text || ''), {
            width: 480,
            margin: 2,
            color: { dark: '#0F172A', light: '#FFFFFF' },
        });
    } catch (_) {
        return '';
    }
};

function formatIdr(amount) {
    const n = Math.max(0, Math.round(Number(amount) || 0));
    return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

window.sliraFormatIdr = formatIdr;

window.sliraTrackWaClick = function (slug) {
    if (!slug) return;
    try {
        const url = `/api/track/${encodeURIComponent(slug)}/wa-click`;
        if (navigator.sendBeacon) {
            navigator.sendBeacon(url, new Blob([], { type: 'text/plain' }));
        } else {
            fetch(url, { method: 'POST', keepalive: true }).catch(() => {});
        }
    } catch (_) {}
};

window.sliraTrackView = function (slug) {
    if (!slug) return;
    try {
        const today = new Date().toISOString().slice(0, 10);
        const storageKey = `slira_viewed_${slug}_${today}`;
        if (sessionStorage.getItem(storageKey)) {
            return;
        }
        sessionStorage.setItem(storageKey, '1');
        const url = `/api/track/${encodeURIComponent(slug)}/view`;
        if (navigator.sendBeacon) {
            navigator.sendBeacon(url, new Blob([], { type: 'text/plain' }));
        } else {
            fetch(url, { method: 'POST', keepalive: true }).catch(() => {});
        }
    } catch (_) {}
};

window.sliraCopyText = async function (text) {
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return true;
        }
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        textarea.remove();
        return true;
    } catch (_) {
        return false;
    }
};

document.addEventListener('alpine:init', () => {
    Alpine.data('creditCalculator', (config = {}) => ({
        price: Number(config.price) || 275000000,
        dpPercent: Number(config.dpPercent) || 20,
        interestRate: Number(config.interestRate) || 5.5,
        tenor: Number(config.tenor) || 48,
        tenors: Array.isArray(config.tenors) && config.tenors.length ? config.tenors : [12, 24, 36, 48, 60],

        selectProduct(price) {
            const numeric = Number(price);
            if (numeric > 0) {
                this.price = numeric;
            }
        },
        get dpAmount() {
            return Math.round((this.price * this.dpPercent) / 100);
        },
        get principal() {
            return Math.max(0, this.price - this.dpAmount);
        },
        get monthlyInstallment() {
            if (this.tenor <= 0 || this.principal <= 0) return 0;
            const years = this.tenor / 12;
            const totalInterest = this.principal * (this.interestRate / 100) * years;
            return Math.round((this.principal + totalInterest) / this.tenor);
        },
        idr(val) {
            return formatIdr(val);
        },
    }));

    Alpine.data('eventCountdown', (config = {}) => ({
        days: '00',
        hours: '00',
        minutes: '00',
        seconds: '00',
        expired: false,
        timer: null,
        targetTime: null,

        init() {
            if (config.mode === 'evergreen_minutes') {
                const mins = Math.max(5, Number(config.value) || 120);
                const key = `slira_evergreen_${config.slug || 'promo'}`;
                let saved = Number(sessionStorage.getItem(key) || 0);
                if (!saved || saved < Date.now()) {
                    saved = Date.now() + mins * 60 * 1000;
                    try {
                        sessionStorage.setItem(key, String(saved));
                    } catch (_) {}
                }
                this.targetTime = saved;
            } else {
                const parsed = Date.parse(config.targetIso || '');
                this.targetTime = Number.isNaN(parsed) ? Date.now() + 86400000 * 30 : parsed;
            }

            this.tick();
            this.timer = setInterval(() => this.tick(), 1000);
        },
        destroy() {
            if (this.timer) clearInterval(this.timer);
        },
        tick() {
            const diff = this.targetTime - Date.now();
            if (diff <= 0) {
                this.expired = true;
                this.days = '00';
                this.hours = '00';
                this.minutes = '00';
                this.seconds = '00';
                return;
            }
            const totalSeconds = Math.floor(diff / 1000);
            this.days = String(Math.floor(totalSeconds / 86400)).padStart(2, '0');
            this.hours = String(Math.floor((totalSeconds % 86400) / 3600)).padStart(2, '0');
            this.minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
            this.seconds = String(totalSeconds % 60).padStart(2, '0');
        },
    }));

    Alpine.data('invitationExperience', (config = {}) => ({
        opened: Boolean(config.skipCover),
        guestName: 'Tamu Undangan',
        playing: false,
        copiedKey: null,
        audioCtx: null,
        audioInterval: null,
        noteIndex: 0,
        notes: Array.isArray(config.notes) && config.notes.length ? config.notes : [261.63, 329.63, 392.0, 523.25],
        audioEnabled: Boolean(config.audioEnabled),

        init() {
            try {
                const params = new URLSearchParams(window.location.search);
                const rawGuest = (params.get('to') || '').trim();
                if (rawGuest.length > 0) {
                    this.guestName = rawGuest.slice(0, 80);
                }
            } catch (_) {}
        },
        openInvitation() {
            this.opened = true;
            if (this.audioEnabled) {
                this.startMusic();
            }
        },
        toggleMusic() {
            if (this.playing) {
                this.stopMusic();
            } else {
                this.startMusic();
            }
        },
        startMusic() {
            if (this.playing) return;
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                if (!this.audioCtx) {
                    this.audioCtx = new AudioContextClass();
                }
                if (this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
                this.playing = true;
                this.playNote();
                this.audioInterval = setInterval(() => this.playNote(), 1800);
            } catch (_) {
                this.playing = false;
            }
        },
        playNote() {
            if (!this.audioCtx || !this.playing) return;
            const osc = this.audioCtx.createOscillator();
            const gain = this.audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.value = this.notes[this.noteIndex % this.notes.length];
            this.noteIndex++;
            const now = this.audioCtx.currentTime;
            gain.gain.setValueAtTime(0.0001, now);
            gain.gain.exponentialRampToValueAtTime(0.035, now + 0.25);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 1.65);
            osc.connect(gain);
            gain.connect(this.audioCtx.destination);
            osc.start(now);
            osc.stop(now + 1.7);
        },
        stopMusic() {
            this.playing = false;
            if (this.audioInterval) {
                clearInterval(this.audioInterval);
                this.audioInterval = null;
            }
        },
        async copyAccount(key, number) {
            const ok = await window.sliraCopyText(number);
            if (ok) {
                this.copiedKey = key;
                setTimeout(() => {
                    if (this.copiedKey === key) this.copiedKey = null;
                }, 2200);
            }
        },
    }));

    Alpine.data('digitalMenuCart', (config = {}) => ({
        activeCategory: config.firstCategory || 'all',
        items: {},
        customerName: '',
        tableNumber: '',
        orderNote: '',
        drawerOpen: false,
        slug: config.slug || '',
        waNumber: config.waNumber || '',
        waHeader: config.waHeader || 'Halo, saya ingin memesan:',
        askTableNumber: Boolean(config.askTableNumber),

        add(item) {
            if (!item || !item.id) return;
            if (!this.items[item.id]) {
                this.items[item.id] = { id: item.id, name: item.name, price: Number(item.price) || 0, qty: 0 };
            }
            this.items[item.id].qty++;
        },
        decrement(id) {
            if (!this.items[id]) return;
            this.items[id].qty--;
            if (this.items[id].qty <= 0) {
                delete this.items[id];
            }
        },
        qtyOf(id) {
            return this.items[id]?.qty || 0;
        },
        get cartList() {
            return Object.values(this.items);
        },
        get totalItems() {
            return this.cartList.reduce((sum, i) => sum + i.qty, 0);
        },
        get subtotal() {
            return this.cartList.reduce((sum, i) => sum + i.qty * i.price, 0);
        },
        idr(val) {
            return formatIdr(val);
        },
        checkoutWhatsapp() {
            if (this.totalItems === 0 || !this.waNumber) return;
            const lines = [this.waHeader, ''];
            this.cartList.forEach((item, idx) => {
                lines.push(`${idx + 1}. ${item.name} x${item.qty} = ${formatIdr(item.qty * item.price)}`);
            });
            lines.push('', `Total Estimasi: ${formatIdr(this.subtotal)}`);
            if (this.customerName.trim()) lines.push(`Nama: ${this.customerName.trim()}`);
            if (this.askTableNumber && this.tableNumber.trim()) lines.push(`Meja / Layanan: ${this.tableNumber.trim()}`);
            if (this.orderNote.trim()) lines.push(`Catatan: ${this.orderNote.trim()}`);

            window.sliraTrackWaClick(this.slug);
            const target = `https://wa.me/${this.waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
            window.open(target, '_blank', 'noopener,noreferrer');
        },
    }));

    Alpine.data('csrfGuard', (initialToken = '') => ({
        token: initialToken,
        refreshed: false,
        async ensureFreshToken() {
            if (this.refreshed) return;
            this.refreshed = true;
            try {
                const res = await fetch('/csrf-token', { headers: { Accept: 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    if (data.token) {
                        this.token = data.token;
                    }
                }
            } catch (_) {}
        },
    }));

    Alpine.data('copyHelper', () => ({
        copied: false,
        async copy(text) {
            if (await window.sliraCopyText(text)) {
                this.copied = true;
                setTimeout(() => (this.copied = false), 2000);
            }
        },
    }));

    Alpine.data('pageBuilder', (config = {}) => ({
        type: config.type || 'links_hub',
        theme: config.theme || 'masjid-serenity',
        slug: config.slug || '',
        title: config.title || '',
        metaDescription: config.metaDescription || '',
        isActive: config.isActive ?? true,
        isIndexable: config.isIndexable ?? true,
        payload: config.payload || {},
        templatesByType: config.templatesByType || {},
        defaultPayloads: config.defaultPayloads || {},
        pageId: config.pageId || null,
        slugStatus: null,
        slugMessage: '',
        checkingSlug: false,
        uploadingField: null,
        uploadError: '',
        csrfToken: config.csrfToken || '',
        checkSlugUrl: config.checkSlugUrl || '/dashboard/pages/check-slug',
        uploadUrl: config.uploadUrl || '/dashboard/media/upload',
        slugTimer: null,

        get availableThemes() {
            return this.templatesByType[this.type] || {};
        },
        onTypeChange() {
            const themes = Object.keys(this.availableThemes);
            if (themes.length && !themes.includes(this.theme)) {
                this.theme = themes[0];
            }
            if (this.defaultPayloads[this.type]) {
                this.payload = JSON.parse(JSON.stringify(this.defaultPayloads[this.type]));
            }
        },
        normalizeSlug() {
            this.slug = (this.slug || '')
                .toLowerCase()
                .replace(/[^a-z0-9-]+/g, '-')
                .replace(/-{2,}/g, '-')
                .replace(/^-+|-+$/g, '');
            this.scheduleSlugCheck();
        },
        scheduleSlugCheck() {
            clearTimeout(this.slugTimer);
            if (!this.slug || this.slug.length < 3) {
                this.slugStatus = null;
                this.slugMessage = this.slug ? 'Minimal 3 karakter.' : '';
                return;
            }
            this.slugTimer = setTimeout(() => this.checkSlug(), 350);
        },
        async checkSlug() {
            this.checkingSlug = true;
            try {
                const params = new URLSearchParams({ slug: this.slug });
                if (this.pageId) params.set('ignore_id', String(this.pageId));
                const res = await fetch(`${this.checkSlugUrl}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const data = await res.json();
                this.slugStatus = data.available ? 'available' : 'unavailable';
                this.slugMessage = data.message || '';
            } catch (_) {
                this.slugStatus = null;
            } finally {
                this.checkingSlug = false;
            }
        },
        setNested(path, value) {
            const keys = path.split('.');
            let ref = this.payload;
            for (let i = 0; i < keys.length - 1; i++) {
                if (ref[keys[i]] === undefined || ref[keys[i]] === null) {
                    ref[keys[i]] = {};
                }
                ref = ref[keys[i]];
            }
            ref[keys[keys.length - 1]] = value;
        },
        async uploadFile(event, targetPath, kind = 'image', appendToArray = false) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.uploadingField = targetPath;
            this.uploadError = '';

            try {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('kind', kind);
                if (this.pageId) {
                    formData.append('page_id', String(this.pageId));
                }
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        Accept: 'application/json',
                    },
                    body: formData,
                });
                const data = await res.json();
                if (!res.ok) {
                    this.uploadError = data.message || Object.values(data.errors || {})?.[0]?.[0] || 'Upload gagal.';
                    return;
                }
                if (appendToArray) {
                    const keys = targetPath.split('.');
                    let arr = this.payload;
                    for (const k of keys) arr = arr[k];
                    if (Array.isArray(arr)) arr.push(data.disk_path);
                } else {
                    this.setNested(targetPath, data.disk_path);
                }
            } catch (_) {
                this.uploadError = 'Koneksi terputus saat mengunggah file.';
            } finally {
                this.uploadingField = null;
                event.target.value = '';
            }
        },
        mediaUrl(path) {
            if (!path) return null;
            if (path.startsWith('http://') || path.startsWith('https://')) return path;
            return `/storage/${path.replace(/^\/+/, '')}`;
        },
        get payloadJson() {
            return JSON.stringify(this.payload);
        },
    }));
});

Alpine.start();
