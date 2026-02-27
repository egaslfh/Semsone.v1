// Harga per item
const prices = {
    cireng_isi: 3000,
    dimsum: 15000,
    dimsum_mentai: 18000,
    wonton: 15000,
    kopi_gula_aren: 12000,
    markisa_sprite: 12000
};

//menghitung omset per baris
function calculateOmset(row) {
    const cells = row.querySelectorAll('td');
    let total = 0;
    for (let i = 1; i < cells.length - 2; i++) { 
        const itemName = Object.keys(prices)[i - 1];
        const quantity = parseInt(cells[i].textContent) || 0;
        total += quantity * prices[itemName];
    }
    return total;
}

document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('#selling-table tbody tr');
    rows.forEach(row => {
        if (row.cells.length > 1 && !row.querySelector('.no-data')) { 
            const omsetCell = row.querySelector('.omset');
            const total = calculateOmset(row);
            omsetCell.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    });
});
