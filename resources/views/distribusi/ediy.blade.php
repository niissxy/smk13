document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('distribusiForm');
    const quantityInputs = document.querySelectorAll('.quantity');

    // Fungsi untuk menghapus baris dan menambahkan kode_barang yang dihapus ke input hidden
    function deleteRow(event) {
        const row = event.target.closest('tr');
        const kodeBarang = row.querySelector('.kode-barang').value;  // Pastikan value bukan kosong

        console.log("Kode Barang yang akan dihapus:", kodeBarang); // Debugging

        if (kodeBarang) {
            // Tambahkan kode_barang yang dihapus ke input hidden
            const deletedRowInput = document.createElement('input');
            deletedRowInput.type = 'hidden';
            deletedRowInput.name = 'deleted_barang[]';
            deletedRowInput.value = kodeBarang;
            form.appendChild(deletedRowInput);

            row.remove(); // Hapus row dari tabel
            calculateTotals(); // Update subtotal dan total setelah baris dihapus
        } else {
            console.error("Kode barang tidak ditemukan di baris!");
        }
    }

    // Tambahkan event listener pada tombol delete untuk setiap baris
    document.querySelectorAll('.delete-row-btn').forEach(button => {
        button.addEventListener('click', deleteRow);
    });

    document.querySelectorAll('.quantity').forEach(input => {
        input.addEventListener('input', function() {
            const detailId = this.dataset.detailId; // Ambil detail_id dari data attribute
            const kodeBarang = this.dataset.kodeBarang; // Tetap simpan kode_barang jika diperlukan
            const newQuantity = parseFloat(this.value) || 0;

            console.log(`Update quantity untuk detail_id: ${detailId}, kode_barang: ${kodeBarang}, quantity: ${newQuantity}`);

            // Update hanya baris yang sesuai
            calculateTotals();
        });
    });


    // Fungsi untuk menghitung subtotal dan total
    
});