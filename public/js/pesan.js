document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('bertemu').addEventListener('change', function() {
        var selectedValue = this.value;
        if (selectedValue) {
            fetch('/pesan/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ bertemu: selectedValue })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Data berhasil dikirim:', data.message);
                } else {
                    console.error('Error:', 'Terjadi kesalahan saat mengirim data.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    });
});
