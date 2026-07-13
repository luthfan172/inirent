document.addEventListener('DOMContentLoaded', function() {
    const sortSelector = document.getElementById('sortSelector');

    // Event Listener: Ketika opsi di select berubah
    sortSelector.addEventListener('change', function() {
        const selectedSort = this.value;
        if (selectedSort !== 'default') {
            // Reload halaman dengan parameter sort
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('sort', selectedSort);
            window.location.href = currentUrl.toString();
        } else {
            // Jika default, hapus parameter sort
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.delete('sort');
            window.location.href = currentUrl.toString();
        }
    });

    // Set nilai select berdasarkan parameter URL saat halaman dimuat
    const urlParams = new URLSearchParams(window.location.search);
    const initialSort = urlParams.get('sort');
    if (initialSort) {
        sortSelector.value = initialSort;
    }
});
