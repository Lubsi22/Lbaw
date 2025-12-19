<link rel="stylesheet" href="{{ asset('css/modal.css') }}">

<div id="admin-modal" class="admin-modal" style="display:none;">
    <div class="admin-modal-content">
        <h3 id="modal-title">Create New Admin</h3>

        <form id="admin-modal-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div style="margin: .5rem 0;">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" required style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" required style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" style="width:100%; padding:.5rem;">
            </div>

            <div style="text-align:right; margin-top: 1rem;">
                <button type="button" class="btn btn-cancel" id="admin-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="admin-submit">Create Admin</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('admin-modal');
    const form = document.getElementById('admin-modal-form');
    const cancelBtn = document.getElementById('admin-cancel');
    const submitBtn = document.getElementById('admin-submit');

    window.openAdminModal = function() {
        form.action = "{{ route('admins.store') }}"; 
        form.reset();
        modal.style.display = 'flex';
    };

    if (cancelBtn) cancelBtn.addEventListener('click', () => modal.style.display = 'none');

    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.style.display = 'none';
    });

    document.querySelectorAll('.open-create-trigger').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            openAdminModal();
        });
    });

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        submitBtn.disabled = true;

        const formData = new FormData(form);
        try {
            const resp = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: new URLSearchParams(Array.from(formData.entries()))
            });

            if (resp.ok) {
                window.location.reload();
            } else {
                const res = await resp.json();
                alert('Error: ' + res.message);
            }
        } catch (err) {
            alert('Submission error');
        } finally {
            submitBtn.disabled = false;
        }
    });
});
</script>