function previewImage(event) {
    const reader = new FileReader();
    
    reader.onload = function() {
        const output = document.getElementById('preview_image');
        output.src = reader.result;
        
        const removeBtn = document.getElementById('btn-remove-photo');
        if (removeBtn) {
            removeBtn.style.display = 'inline-block';
        }
        
        document.getElementById('remove_profile_picture').value = '0';
    };
    
    if (event.target.files.length > 0) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

function removeProfileImage() {
    const imgElement = document.getElementById('preview_image');
    const defaultSrc = imgElement.getAttribute('data-default-src');
    
    imgElement.src = defaultSrc;

    document.getElementById('profile_picture').value = '';
    document.getElementById('remove_profile_picture').value = '1';
    document.getElementById('btn-remove-photo').style.display = 'none';
}