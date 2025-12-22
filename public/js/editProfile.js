function openDeleteModal() {
    const modal = document.getElementById('delete-account-modal');
    if (modal) modal.style.display = 'flex';
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-account-modal');
    if (modal) modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Script Profile Edit Loaded!');

    const previewImage = document.getElementById('preview_image');
    const removeBtn = document.getElementById('btn-remove-photo');
    const removeInput = document.getElementById('remove_profile_picture');
    const fileInput = document.getElementById('profile_picture');
    const triggerUpload = document.getElementById('trigger-upload');

    if (!previewImage || !removeBtn || !removeInput || !fileInput) {
        console.error('Essential elements not found.');
        return;
    }

    removeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const defaultSrc = previewImage.getAttribute('data-default-src');
        if (defaultSrc) previewImage.src = defaultSrc;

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

    const resumeInput = document.getElementById('resume');
    const resumeFilename = document.getElementById('resume-filename');
    const resumeArea = document.getElementById('resume-upload-area');

    if (resumeInput && resumeFilename && resumeArea) {
        resumeInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const file = e.target.files[0];

                resumeFilename.textContent = "Selected: " + file.name;
                resumeFilename.style.color = "#255D8E";
                resumeFilename.style.fontWeight = "700";

                resumeArea.style.borderColor = "#255D8E";
                resumeArea.style.backgroundColor = "#f0f9ff";
            }
        });
    }

    window.addNewExperience = function() {
        const input = document.getElementById('experience-new');
        const list = document.getElementById('experience-list');
        if (!input || !list || !input.value.trim()) return;

        const div = document.createElement('div');
        div.className = 'repeat-item';
        div.style.display = 'flex';
        div.style.gap = '6px';
        div.style.marginBottom = '6px';
        div.style.fontSize = '0.9rem';

        const field = document.createElement('input');
        field.type = 'text';
        field.name = 'experience[]';
        field.className = 'form-control';
        field.value = input.value.trim();
        field.readOnly = true;
        field.tabIndex = -1;
        field.style.backgroundColor = '#f5f5f5';
        field.style.fontSize = '0.9rem';
        field.style.padding = '6px 10px';
        field.style.pointerEvents = 'none';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm';
        btn.style.backgroundColor = '#e74c3c';
        btn.style.color = 'white';
        btn.style.fontSize = '0.85rem';
        btn.style.padding = '6px 12px';
        btn.innerHTML = '<i class="fas fa-trash"></i>';
        btn.addEventListener('click', function() { div.remove(); });

        div.appendChild(field);
        div.appendChild(btn);
        list.appendChild(div);
        input.value = '';
    }

    window.addNewEducation = function() {
        const input = document.getElementById('education-new');
        const list = document.getElementById('education-list');
        if (!input || !list || !input.value.trim()) return;

        const div = document.createElement('div');
        div.className = 'repeat-item';
        div.style.display = 'flex';
        div.style.gap = '6px';
        div.style.marginBottom = '6px';
        div.style.fontSize = '0.9rem';

        const field = document.createElement('input');
        field.type = 'text';
        field.name = 'education[]';
        field.className = 'form-control';
        field.value = input.value.trim();
        field.readOnly = true;
        field.tabIndex = -1;
        field.style.backgroundColor = '#f5f5f5';
        field.style.fontSize = '0.9rem';
        field.style.padding = '6px 10px';
        field.style.pointerEvents = 'none';
        field.style.padding = '6px 10px';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm';
        btn.style.backgroundColor = '#e74c3c';
        btn.style.color = 'white';
        btn.style.fontSize = '0.85rem';
        btn.style.padding = '6px 12px';
        btn.innerHTML = '<i class="fas fa-trash"></i>';
        btn.addEventListener('click', function() { div.remove(); });

        div.appendChild(field);
        div.appendChild(btn);
        list.appendChild(div);
        input.value = '';
    }

    window.addNewCertification = function() {
        const input = document.getElementById('certifications-new');
        const list = document.getElementById('certifications-list');
        if (!input || !list || !input.value.trim()) return;

        const div = document.createElement('div');
        div.className = 'repeat-item';
        div.style.display = 'flex';
        div.style.gap = '6px';
        div.style.marginBottom = '6px';
        div.style.fontSize = '0.9rem';

        const field = document.createElement('input');
        field.type = 'text';
        field.name = 'certifications[]';
        field.className = 'form-control';
        field.value = input.value.trim();
        field.readOnly = true;
        field.tabIndex = -1;
        field.style.backgroundColor = '#f5f5f5';
        field.style.fontSize = '0.9rem';
        field.style.padding = '6px 10px';
        field.style.pointerEvents = 'none';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm';
        btn.style.backgroundColor = '#e74c3c';
        btn.style.color = 'white';
        btn.style.fontSize = '0.85rem';
        btn.style.padding = '6px 12px';
        btn.innerHTML = '<i class="fas fa-trash"></i>';
        btn.addEventListener('click', function() { div.remove(); });

        div.appendChild(field);
        div.appendChild(btn);
        list.appendChild(div);
        input.value = '';
    }

    window.removeItem = function(btn) {
        const parent = btn.closest('.repeat-item');
        if (parent) parent.remove();
    }

    window.addEventListener('click', function(event) {
        const modal = document.getElementById('delete-account-modal');
        if (event.target === modal) {
            closeDeleteModal();
        }
    });
});