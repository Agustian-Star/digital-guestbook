const tanggalInput = document.getElementById('tanggal');

// Mendapatkan tanggal hari ini
const today = new Date();
const day = String(today.getDate()).padStart(2, '0'); // Mengambil tanggal dan menambahkan '0' jika kurang dari 10
const month = String(today.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0, jadi perlu ditambah 1
const year = today.getFullYear(); // Mengambil tahun

// Mengatur format DD-MM-YYYY
const formattedDate = `${day}-${month}-${year}`;

// Set nilai ke input text
tanggalInput.value = formattedDate;
