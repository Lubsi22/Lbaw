let targetFormId = null;
const withdrawModal = document.getElementById('js-withdraw-modal');
const viewModal = document.getElementById('js-view-modal');
const editModal = document.getElementById('js-edit-modal');

//  Universal Close
document.querySelectorAll('.js-modal').forEach(el => {
    el.addEventListener('click', (event) => {
        if (event.target === el) {
            el.close();
        }
    });
});

// Withdraw Modal
function openWithdrawModal(applicationId) {
    targetFormId = 'withdraw-form-' + applicationId;
    withdrawModal.showModal();
}

function confirmWithdraw() {
    if (targetFormId) {
        document.getElementById(targetFormId).submit();
    }
}

withdrawModal.addEventListener('close', () => {
    targetFormId = null;
});


// Edit Modal
const editForm = document.getElementById('js-edit-form');
const editDescInput = document.getElementById('js-edit-description');

function openEditModal(btn) {
    const description = btn.getAttribute('data-description');
    const updateUrl = btn.getAttribute('data-update-url');

    // 1. Populate current description
    editDescInput.value = description;

    // 2. Update form action URL dynamically
    editForm.action = updateUrl;

    // 3. Show Modal
    editModal.showModal();
}


// View Modal
const viewDescriptionEl = document.getElementById('js-view-description');
const viewCvImgEl = document.getElementById('js-view-cv-img');
const viewCvIframeEl = document.getElementById('js-view-cv-iframe');
const viewCvLinkEl = document.getElementById('js-view-cv-link');
const viewCvErrorEl = document.getElementById('js-view-cv-error');
const viewCvActionsEl = document.getElementById('js-view-cv-actions');

function openViewModal(buttonElement) {
    const description = buttonElement.getAttribute('data-description');
    const cvPath = buttonElement.getAttribute('data-cv-path');

    // 1. Set Text
    viewDescriptionEl.textContent = description;
    viewCvLinkEl.href = cvPath;

    // 2. Hide everything initially
    viewCvImgEl.classList.add('js-hidden');
    viewCvIframeEl.classList.add('js-hidden');
    viewCvErrorEl.classList.add('js-hidden');
    viewCvActionsEl.classList.add('js-hidden');

    // 3. Show Modal
    viewModal.showModal();

    // 4. Fetch to check if file exists
    fetch(cvPath, {
            method: 'HEAD'
        })
        .then(response => {
            if (response.ok) {
                viewCvActionsEl.classList.remove('js-hidden');
                const extension = cvPath.split('.').pop().toLowerCase();
                if (extension === 'pdf') {
                    viewCvIframeEl.src = cvPath;
                    viewCvIframeEl.classList.remove('js-hidden');
                } else {
                    viewCvImgEl.src = cvPath;
                    viewCvImgEl.classList.remove('js-hidden');
                }
            } else {
                throw new Error('File not found');
            }
        })
        .catch(error => {
            console.error('CV Load Error:', error);
            viewCvErrorEl.classList.remove('js-hidden');
        });
}

viewModal.addEventListener('close', () => {
    setTimeout(() => {
        viewCvImgEl.src = '';
        viewCvIframeEl.src = '';
    }, 200);
});