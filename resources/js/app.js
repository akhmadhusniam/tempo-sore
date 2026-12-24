// Halaman produk: memilih warna mengganti foto dan daftar ukuran.
// Tanpa JavaScript semua warna dan ukuran tetap tampil.
const picker = document.querySelector('[data-picker]');

if (picker?.querySelector('input[name="color"]')) {
    const show = (color) => {
        const checked = picker.querySelector('input[name="variant_id"]:checked');
        const size = checked?.dataset.size;

        picker.querySelectorAll('[data-sizes]').forEach((group) => {
            const active = group.dataset.sizes === color;
            group.hidden = !active;

            if (active && checked && !group.contains(checked)) {
                checked.checked = false;
                const same = [...group.querySelectorAll('input')].find((input) => input.dataset.size === size && !input.disabled);
                if (same) same.checked = true;
            }
        });

        const photos = [...picker.querySelectorAll('[data-photo]')];
        const matching = photos.filter((photo) => photo.dataset.photo === color);
        photos.forEach((photo) => (photo.hidden = matching.length > 0 && !matching.includes(photo)));
    };

    picker.querySelectorAll('input[name="color"]').forEach((input) => input.addEventListener('change', () => show(input.value)));
    show(picker.querySelector('input[name="color"]:checked')?.value);
}

// Menu <details> di header tertutup saat pengunjung mengklik di luar atau menekan Escape.
const menus = document.querySelectorAll('header details');
const closeMenus = (target) => menus.forEach((menu) => menu.contains(target) || menu.removeAttribute('open'));
document.addEventListener('click', (event) => closeMenus(event.target));
document.addEventListener('keydown', (event) => event.key === 'Escape' && closeMenus(null));

// Filter katalog langsung diterapkan; tombolnya hanya dibutuhkan tanpa JavaScript.
document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
    form.querySelector('button').hidden = true;
    form.addEventListener('change', () => form.requestSubmit());
});
