import Alpine from 'alpinejs';

Alpine.data('fretboardController', (initialRoot, initialScale) => ({
    rootNote: initialRoot,
    scaleType: initialScale,
    scaleNotesDisplay: '',
    loading: false,

    init() {
        this.updateScaleNotesDisplay();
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

            this.updateScaleNotesDisplay();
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

    updateScaleNotesDisplay() {
        const scaleIntervals = this.getScaleIntervals(this.scaleType);
        const rootIndex = this.getNoteIndex(this.rootNote);
        const notes = scaleIntervals.map(interval => this.getNoteByIndex((rootIndex + interval) % 12));
        this.scaleNotesDisplay = notes.join(', ');
    },

    getNoteIndex(note) {
        const notes = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
        return notes.indexOf(note);
    },

    getNoteByIndex(index) {
        const notes = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
        return notes[index];
    },

    getScaleIntervals(scaleType) {
        const scales = {
            'major': [0, 2, 4, 5, 7, 9, 11],
            'minor': [0, 2, 3, 5, 7, 8, 10],
            'major_pentatonic': [0, 2, 4, 7, 9],
            'minor_pentatonic': [0, 3, 5, 7, 10],
            'blues': [0, 3, 5, 6, 7, 10],
            'dorian': [0, 2, 3, 5, 7, 9, 10],
            'phrygian': [0, 1, 3, 5, 7, 8, 10],
            'lydian': [0, 2, 4, 6, 7, 9, 11],
            'mixolydian': [0, 2, 4, 5, 7, 9, 10],
            'locrian': [0, 1, 3, 5, 6, 8, 10],
            'harmonic_minor': [0, 2, 3, 5, 7, 8, 11],
            'melodic_minor': [0, 2, 3, 5, 7, 9, 11],
        };
        return scales[scaleType] || scales['major'];
    }
}));

window.Alpine = Alpine;
