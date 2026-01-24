import Alpine from 'alpinejs';

Alpine.data('fretboardController', (initialRoot, initialScale) => ({
    rootNote: initialRoot,
    scaleType: initialScale,
    scaleNotesDisplay: '',
    loading: false,

    init() {
        this.readScaleNotesFromDom();
    },

    async updateFretboard() {
        if (this.loading) return;

        this.loading = true;
        this.updateUrl();

        const url = `/fretboard?root=${encodeURIComponent(this.rootNote)}&scale=${encodeURIComponent(this.scaleType)}`;

        try {
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('Failed to fetch fretboard');
            }

            const html = await response.text();
            const container = document.getElementById('fretboard-container');

            if (container) {
                container.innerHTML = html;
            }

            this.readScaleNotesFromDom();
        } catch (error) {
            console.error('Error updating fretboard:', error);
        } finally {
            this.loading = false;
        }
    },

    updateUrl() {
        const url = new URL(window.location);
        url.searchParams.set('root', this.rootNote);
        url.searchParams.set('scale', this.scaleType);
        window.history.replaceState({}, '', url);
    },

    readScaleNotesFromDom() {
        const scaleData = document.getElementById('scale-data');
        this.scaleNotesDisplay = scaleData?.dataset.notes ?? '';
    }
}));

window.Alpine = Alpine;
