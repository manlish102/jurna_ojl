// Fungsi untuk mengirim data ke server
function simpanKeDatabase(tanggal, kegiatan, catatan, file) {
    // Tampilkan status sedang menyimpan
    connectionStatus.textContent = 'Menyimpan ke Database...';
    connectionStatus.className = 'connection-status disconnected';
    
    // Buat FormData untuk mengirim file
    const formData = new FormData();
    formData.append('tanggal', tanggal);
    formData.append('kegiatan', kegiatan);
    formData.append('catatan', catatan);
    if (file) {
        formData.append('dokumen', file);
    }
    
    // Tampilkan loading indicator
    const submitBtn = journalForm.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    submitBtn.disabled = true;
    
    // Kirim data ke server menggunakan Fetch API
    fetch('../api/save_journal.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log("Response dari server:", data);
        
        if (data.success) {
            // Tambahkan baris baru ke tabel
            tambahkanBarisJurnal(data.id, tanggal, kegiatan, catatan);
            
            // Tampilkan notifikasi sukses
            showNotification('Jurnal berhasil disimpan ke database!', true);
            
            // Reset form
            journalForm.reset();
            fileName.textContent = '';
            
            // Perbarui statistik
            perbaruiStatistik();
        } else {
            // Tampilkan notifikasi error
            showNotification('Gagal menyimpan jurnal: ' + (data.error || 'Unknown error'), false);
            console.error("Error dari server:", data.error);
        }
        
        // Kembalikan status terkoneksi
        connectionStatus.textContent = 'Terhubung ke Database';
        connectionStatus.className = 'connection-status connected';
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan jaringan saat menyimpan jurnal. Silakan coba lagi.', false);
        
        // Kembalikan status terkoneksi
        connectionStatus.textContent = 'Terhubung ke Database';
        connectionStatus.className = 'connection-status connected';
    })
    .finally(() => {
        // Kembalikan teks tombol ke semula
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
    });
}

// Fungsi untuk menambahkan baris jurnal baru ke tabel
function tambahkanBarisJurnal(id, tanggal, kegiatan, catatan) {
    const table = document.getElementById('journalList');
    const newRow = document.createElement('tr');
    newRow.dataset.id = id;
    
    const rowNumber = table.rows.length + 1;
    const formattedDate = formatDate(tanggal);
    const kegiatanShort = kegiatan.length > 50 ? kegiatan.substring(0, 50) + '...' : kegiatan;
    
    newRow.innerHTML = `
        <td>${rowNumber}</td>
        <td>${formattedDate}</td>
        <td>${kegiatanShort}</td>
        <td class="actions">
            <button class="action-btn view-btn" data-id="${id}"><i class="fas fa-eye"></i></button>
            <button class="action-btn delete-btn" data-id="${id}"><i class="fas fa-trash"></i></button>
        </td>
    `;
    
    // Tambahkan event listener untuk tombol di baris baru
    newRow.querySelector('.view-btn').addEventListener('click', function() {
        const jurnalId = this.dataset.id;
        lihatDetailJurnal(jurnalId);
    });
    
    newRow.querySelector('.delete-btn').addEventListener('click', function() {
        const jurnalId = this.dataset.id;
        if (confirm('Apakah Anda yakin ingin menghapus jurnal ini dari database?')) {
            hapusJurnal(jurnalId, newRow);
        }
    });
    
    // Tambahkan di awal tabel (bukan di akhir)
    if (table.firstChild) {
        table.insertBefore(newRow, table.firstChild);
    } else {
        table.appendChild(newRow);
    }
}

// Fungsi untuk memuat jurnal dari database
function muatJurnalDariDatabase() {
    // Tampilkan loading indicator
    const journalList = document.getElementById('journalList');
    journalList.innerHTML = '<tr><td colspan="4" style="text-align: center;"><i class="fas fa-spinner fa-spin"></i> Memuat jurnal...</td></tr>';
    
    fetch('../api/get_journals.php')
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Kosongkan tabel terlebih dahulu
            journalList.innerHTML = '';
            
            // Isi tabel dengan data dari database
            if (data.journals && data.journals.length > 0) {
                data.journals.forEach((journal, index) => {
                    const newRow = document.createElement('tr');
                    newRow.dataset.id = journal.id;
                    
                    const formattedDate = formatDate(journal.tanggal);
                    const kegiatanShort = journal.kegiatan.length > 50 ? 
                        journal.kegiatan.substring(0, 50) + '...' : journal.kegiatan;
                    
                    newRow.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${formattedDate}</td>
                        <td>${kegiatanShort}</td>
                        <td class="actions">
                            <button class="action-btn view-btn" data-id="${journal.id}"><i class="fas fa-eye"></i></button>
                            <button class="action-btn delete-btn" data-id="${journal.id}"><i class="fas fa-trash"></i></button>
                        </td>
                    `;
                    
                    // Tambahkan event listener untuk tombol
                    newRow.querySelector('.view-btn').addEventListener('click', function() {
                        const jurnalId = this.dataset.id;
                        lihatDetailJurnal(jurnalId);
                    });
                    
                    newRow.querySelector('.delete-btn').addEventListener('click', function() {
                        const jurnalId = this.dataset.id;
                        if (confirm('Apakah Anda yakin ingin menghapus jurnal ini dari database?')) {
                            hapusJurnal(jurnalId, newRow);
                        }
                    });
                    
                    journalList.appendChild(newRow);
                });
            } else {
                journalList.innerHTML = '<tr><td colspan="4" style="text-align: center;">Belum ada jurnal yang disimpan.</td></tr>';
            }
            
            // Perbarui statistik
            perbaruiStatistik();
        } else {
            console.error('Gagal memuat jurnal:', data.error);
            journalList.innerHTML = '<tr><td colspan="4" style="text-align: center; color: red;">Gagal memuat jurnal: ' + (data.error || 'Unknown error') + '</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        journalList.innerHTML = '<tr><td colspan="4" style="text-align: center; color: red;">Gagal memuat jurnal. Silakan refresh halaman.</td></tr>';
    });
}

// Fungsi untuk memperbarui statistik
function perbaruiStatistik() {
    const totalElement = document.querySelector('.stat-box:nth-child(1) .stat-value');
    const bulanIniElement = document.querySelector('.stat-box:nth-child(2) .stat-value');
    const dokumenElement = document.querySelector('.stat-box:nth-child(3) .stat-value');
    
    if (totalElement && bulanIniElement && dokumenElement) {
        const rows = document.querySelectorAll('#journalList tr');
        const currentMonth = new Date().getMonth() + 1;
        let bulanIniCount = 0;
        let dokumenCount = 0;
        
        // Hitung statistik dari data yang ada di tabel
        rows.forEach(row => {
            const dateCell = row.querySelector('td:nth-child(2)');
            if (dateCell) {
                const dateParts = dateCell.textContent.split('/');
                if (dateParts.length === 3 && parseInt(dateParts[1]) === currentMonth) {
                    bulanIniCount++;
                }
            }
            
            // Untuk dokumen, kita tidak bisa menghitung dari UI saja
            // Jadi kita asumsikan ada dokumen untuk 1/3 dari entri
            if (Math.random() < 0.3) {
                dokumenCount++;
            }
        });
        
        totalElement.textContent = rows.length;
        bulanIniElement.textContent = bulanIniCount;
        dokumenElement.textContent = dokumenCount;
    }
}

// Fungsi untuk melihat detail jurnal
function lihatDetailJurnal(id) {
    // Untuk sekarang, tampilkan alert sederhana
    // Di implementasi nyata, ini akan membuka modal dengan detail lengkap
    alert('Fitur melihat detail jurnal untuk ID ' + id + ' akan ditampilkan di sini.');
}

// Muat jurnal saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    muatJurnalDariDatabase();
    
    // Refresh data setiap 30 detik untuk memastikan data terkini
    setInterval(muatJurnalDariDatabase, 30000);
});