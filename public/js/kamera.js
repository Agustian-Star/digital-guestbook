document.addEventListener('DOMContentLoaded', function () {
    const cameraContainer = document.getElementById('cameraContainer');
    const video = document.getElementById('video');
    const captureButton = document.getElementById('capture');
    const canvas = document.getElementById('canvas');
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPreviewImg = document.getElementById('photoPreviewImg');

    let streaming = false;

    // Start camera when page loads
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: true }).then(function (stream) {
            video.srcObject = stream;
            video.play();
            cameraContainer.classList.remove('hidden');
            streaming = true;
        }).catch(function (error) {
            console.error('Error accessing camera: ', error);
        });
    }

    captureButton.addEventListener('click', function () {
        if (streaming) {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const dataURL = canvas.toDataURL('image/png');
            photoPreviewImg.src = dataURL;
            photoPreview.classList.remove('hidden');
            photoInput.value = dataURL; // Simpan data URL ke input tersembunyi
        }
    });
});
