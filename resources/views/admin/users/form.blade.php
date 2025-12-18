<link rel="stylesheet" href="{{ asset('css/modal.css') }}">

<div id="edit-user-modal" class="edit-modal" style="display:none;">
    <div class="edit-modal-content">
        <h3>Edit User Information</h3>

        <form id="edit-user-form" method="POST">
            @csrf
            @method('PUT') <div style="margin: .5rem 0;">
                <label for="edit-name">Full Name</label>
                <input id="edit-name" name="name" type="text" required style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="edit-username">Username</label>
                <input id="edit-username" name="username" type="text" required style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="edit-password">New Password (leave blank to keep current)</label>
                <input id="edit-password" name="password" type="password" style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="edit-password-confirmation">Confirm New Password</label>
                <input id="edit-password-confirmation" name="password_confirmation" type="password" style="width:100%; padding:.5rem;">
            </div>

            <div style="text-align:right; margin-top: 1rem;">
                <button type="button" class="btn btn-cancel" id="edit-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="edit-submit">Update User</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('edit-user-modal');
    const form = document.getElementById('edit-user-form');
    const cancelBtn = document.getElementById('edit-cancel');
    const submitBtn = document.getElementById('edit-submit');

    window.openEditModal = function(user) {
        form.action = `/admin/users/${user.id}`; 

        document.getElementById('edit-name').value = user.name || '';
        document.getElementById('edit-username').value = user.username || '';

        document.getElementById('edit-password').value = '';
        document.getElementById('edit-password-confirmation').value = '';

        modal.style.display = 'flex';
    };

    function closeEditModal() {
        modal.style.display = 'none';
        form.reset();
    }

    if (cancelBtn) cancelBtn.addEventListener('click', closeEditModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeEditModal();
    });

    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            if (submitBtn) submitBtn.disabled = true;

            const formData = new FormData(form);
            const token = document.querySelector('meta[name="csrf-token"]')?.content 
                          || formData.get('_token');

            try {
                const resp = await fetch(form.action, {
                    method: 'POST', 
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: new URLSearchParams(Array.from(formData.entries()))
                });

                if (resp.ok) {
                    closeEditModal();
                    window.location.reload();
                    return;
                }

                const result = await resp.json();
                alert('Update failed: ' + (result.message || 'Server error'));
            } catch (err) {
                alert('Error submitting form: ' + err.message);
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    document.querySelectorAll('.open-edit-trigger').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const userData = {
                id: el.getAttribute('data-id'),
                name: el.getAttribute('data-name'),
                username: el.getAttribute('data-username')
            };
            openEditModal(userData);
        });
    });
});
</script>