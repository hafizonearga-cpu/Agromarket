// Konfirmasi sebelum menghapus / membatalkan
document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => { if (!confirm(form.dataset.confirm)) e.preventDefault(); });
});

// Form registrasi: kolom khusus petani
const role = document.getElementById('role');
if (role) {
    const toggle = () => document.querySelectorAll('.farmer-only').forEach(el => el.classList.toggle('d-none', role.value !== 'petani'));
    role.addEventListener('change', toggle);
    toggle();
}

// Checkout: kolom alamat baru hanya tampil bila dipilih
const address = document.getElementById('address_id');
if (address) {
    const toggle = () => document.getElementById('new-address').classList.toggle('d-none', address.value !== '');
    address.addEventListener('change', toggle);
    toggle();
}

// Tombol kurang / tambah jumlah di detail produk
document.querySelectorAll('[data-step]').forEach(button => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        button.dataset.step === '1' ? input.stepUp() : input.stepDown();
    });
});
