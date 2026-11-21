export default (targetId) => ({
    timer: null,
    controller: null,
    handlePopstate: null,

    // Debounce pencarian
    search() {
        clearTimeout(this.timer);

        this.timer = setTimeout(() => {
            this.fetchResults();
        }, 350);
    },

    // Mengambil data melalui AJAX
    async fetchResults(url = null, updateHistory = true) {
        // Batalkan request sebelumnya
        if (this.controller) {
            this.controller.abort();
        }

        const controller = new AbortController();
        this.controller = controller;

        // Ambil data form
        const params = new URLSearchParams(
            new FormData(this.$refs.searchForm)
        );

        // Buat URL request
        const queryString = params.toString();

        const requestUrl = url || (
            this.$el.action +
            (queryString ? `?${queryString}` : '')
        );

        try {
            const response = await fetch(requestUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                signal: controller.signal,
            });

            // Periksa HTTP error
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));

                console.error('AJAX Error:', {
                    status: response.status,
                    errors: errorData.errors ?? errorData,
                });

                return;
            }

            const data = await response.json();

            // Pastikan request masih terbaru
            if (this.controller !== controller) {
                return;
            }

            if (typeof data.html !== 'string') {
                console.error('Respons AJAX tidak valid.');
                return;
            }

            // Cari elemen target
            const target = document.getElementById(targetId);

            if (!target) {
                console.error(`Elemen #${targetId} tidak ditemukan.`);
                return;
            }

            // Perbarui konten
            target.innerHTML = data.html;

            // Perbarui URL browser
            if (updateHistory) {
                window.history.pushState({}, '', requestUrl);
            }

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('Gagal mengambil data:', error);

        } finally {
            if (this.controller === controller) {
                this.controller = null;
            }
        }
    },

    // Mengembalikan filter saat Back / Forward
    restoreHistory() {
        clearTimeout(this.timer);

        const params = new URLSearchParams(
            window.location.search
        );

        this.$refs.searchForm.querySelectorAll('[name]').forEach(input => {
            if (input.type === 'radio' || input.type === 'checkbox') {
                input.checked = params.getAll(input.name).includes(input.value);
            } else {
                input.value = params.get(input.name) ?? '';
            }
        });

        this.fetchResults(window.location.href, false);
    },

    // Inisialisasi
    init() {
        this.handlePopstate = () => {
            this.restoreHistory();
        };

        window.addEventListener('popstate', this.handlePopstate);
    },

    // Bersihkan event dan request
    destroy() {
        clearTimeout(this.timer);

        if (this.controller) {
            this.controller.abort();
        }

        window.removeEventListener('popstate', this.handlePopstate);
    },
});
