$(document).on("submit", "#kunjunganForm", function (e) {
    e.preventDefault();

    var nama = document.getElementById("nama").value.trim();
    var alamat = document.getElementById("alamat").value.trim();
    var no_hp = document.getElementById("no_hp").value.trim();
    var instansi = document.getElementById("instansi").value.trim();
    var rincian = document.getElementById("rincian").value.trim();
    var gender = document.getElementById("gender").value;
    var tujuan = document.getElementById("tujuan").value;
    var jam = document.getElementById("jam").value; // Jam kedatangan
    var bertemu = document.getElementById("bertemu").value;
    var lokasi = document.getElementById("lokasi").value;
    var photo = document.getElementById("photo").value;

    // Validasi Nama
    if (!nama || nama === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: 'Nama harus diisi dan tidak boleh hanya menggunakan tanda "-"',
        });
        return;
    }

    // Validasi Alamat
    if (!alamat || alamat === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: 'Alamat harus diisi dan tidak boleh hanya menggunakan tanda "-"',
        });
        return;
    }

    // Validasi Nomor Telepon
    if (!no_hp || no_hp === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: 'No. Telepon harus diisi dan tidak boleh hanya menggunakan tanda "-"',
        });
        return;
    } else if (!/^\d+$/.test(no_hp)) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "No. Telepon harus diisi dengan angka.",
        });
        return;
    }

    // Validasi Instansi
    if (!instansi || instansi === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: 'Instansi harus diisi dan tidak boleh hanya menggunakan tanda "-"',
        });
        return;
    }

    // Validasi Rincian Keperluan
    if (!rincian || rincian === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: 'Rincian keperluan harus diisi dan tidak boleh hanya menggunakan tanda "-"',
        });
        return;
    }

    // Validasi Jenis Kelamin
    if (!gender) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Jenis Kelamin harus dipilih.",
        });
        return;
    }

    // Validasi Keperluan
    if (!tujuan) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Keperluan harus dipilih.",
        });
        return;
    }

    // Validasi Bertemu Dengan
    if (!bertemu) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Bertemu Dengan harus dipilih.",
        });
        return;
    }

    // Validasi Jam Kedatangan
    if (!jam || jam === "-") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Jam kedatangan harus diisi.",
        });
        return;
    }

    // Validasi Lokasi berdasarkan pilihan Bertemu Dengan
    if (
        (bertemu === "Kepala Sub Bagian Umum/Ketua Tim Kerja Manajerial" ||
            bertemu === "Kepala Tim Kerja Penyuluhan Perikanan" ||
            bertemu === "PPID") &&
        lokasi !== "Sempur"
    ) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Lokasi harus di Sempur.",
        });
        return;
    } else if (
        bertemu === "Penanggung Jawab Instalasi Cibalagung" &&
        lokasi !== "Cibalagung"
    ) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Lokasi harus di Cibalagung.",
        });
        return;
    } else if (
        bertemu === "Penanggung Jawab Instalasi Cijeruk" &&
        lokasi !== "Cijeruk"
    ) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Lokasi harus di Cijeruk.",
        });
        return;
    } else if (
        bertemu === "Penanggung Jawab Instalasi Depok" &&
        lokasi !== "Depok"
    ) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Lokasi harus di Depok.",
        });
        return;
    }

    // Validasi Foto Diri
    // if (!photo) {
    //     Swal.fire({
    //         icon: 'error',
    //         title: 'Oops...',
    //         text: 'Anda harus mengambil foto diri untuk melanjutkan.'
    //     });
    //     return;
    // }

    Swal.fire({
        position: "center",
        icon: "success",
        title: "Formulir Anda telah dikirim!",
        showConfirmButton: false,
        timer: 1000,
    }).then(() => {
        this.submit();
    });
});
