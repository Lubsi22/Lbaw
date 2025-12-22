document.addEventListener('DOMContentLoaded', function() {
    console.log('Script Profile Edit Loaded!');

    const previewImage = document.getElementById('preview_image');
    const removeBtn = document.getElementById('btn-remove-photo');
    const removeInput = document.getElementById('remove_profile_picture');
    const fileInput = document.getElementById('profile_picture');
    const triggerUpload = document.getElementById('trigger-upload');

    if (!previewImage || !removeBtn || !removeInput || !fileInput) {
        console.error('Not Found.');
        return;
    } -
    removeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Remove Button Clicked');

        const defaultSrc = previewImage.getAttribute('data-default-src');

        if (defaultSrc) {
            previewImage.src = defaultSrc;
        }

        fileInput.value = '';
        removeInput.value = '1';
        removeBtn.style.display = 'none';
    });

    if (triggerUpload) {
        triggerUpload.addEventListener('click', function() {
            fileInput.click();
        });
    }

    fileInput.addEventListener('change', function(event) {
        console.log('File Selected');
        if (event.target.files && event.target.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImage.src = e.target.result;
                removeBtn.style.display = 'inline-block';
                removeInput.value = '0';
            };

            reader.readAsDataURL(event.target.files[0]);
        }
    });
});
