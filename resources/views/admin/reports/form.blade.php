<link rel="stylesheet" href="{{ asset('css/report-modal.css') }}">

<div id="report-modal" class="report-modal" style="display:none;">
    <div class="report-modal-content">
        <h3>Submit Report</h3>

        <form id="report-form" method="POST" action="{{ url('/admin/reports') }}">
            @csrf
            <input type="hidden" name="id" id="report-id" value="">
            <input type="hidden" name="idOffer" id="report-idoffer" value="">

            <div style="margin: .5rem 0;">
                <label for="report-title">Title</label>
                <input id="report-title" name="title" type="text" placeholder="Short title" required style="width:100%; padding:.5rem;">
            </div>

            <div style="margin: .5rem 0;">
                <label for="report-comment">Details</label>
                <textarea id="report-comment" name="comment" rows="6" placeholder="Describe the issue" required style="width:100%; padding:.5rem;"></textarea>
            </div>

            <div style="text-align:right; margin-top: .5rem;">
                <button type="button" class="btn btn-cancel" id="report-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="report-submit">Send Report</button>
            </div>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('report-modal');
        var closeBtn = modal.querySelector('.report-modal-close');
        var cancelBtn = document.getElementById('report-cancel');
        var reportIdInput = document.getElementById('report-id');
        var reportOfferInput = document.getElementById('report-idoffer');

        function openReportModal(payload) {
            // payload
            reportIdInput.value = payload.id || '';
            reportOfferInput.value = payload.idOffer || '';
            modal.style.display = 'flex';
            // focus title
            var t = document.getElementById('report-title');
            if (t) t.focus();
        }

        function closeReportModal() {
            modal.style.display = 'none';
            // clear fields
            document.getElementById('report-form').reset();
            reportIdInput.value = '';
            reportOfferInput.value = '';
        }

        // Wire close/cancel buttons (closeBtn may have been removed)
        if (closeBtn) closeBtn.addEventListener('click', closeReportModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeReportModal);

        // Close when clicking outside content
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeReportModal();
        });

        // Attach to any report links/buttons
        document.querySelectorAll('.open-report-modal').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                var id = el.getAttribute('data-id');
                var idOffer = el.getAttribute('data-idoffer');
                openReportModal({
                    id: id,
                    idOffer: idOffer
                });
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('report-form');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            var btn = document.getElementById('report-submit');
            if (btn) btn.disabled = true;

            var formData = new FormData(form);

            var token = document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token');

            try {
                var resp = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'text/html'
                    },
                    body: new URLSearchParams(Array.from(formData.entries()))
                });

                if (resp.ok) {
                    var modal = document.getElementById('report-modal');
                    if (modal) modal.style.display = 'none';
                    window.location.reload();
                    return;
                }

                var text = await resp.text();
                alert('Failed to submit report. Server response: ' + resp.status);
                console.error('Report submission failed', resp.status, text);
            } catch (err) {
                alert('Error submitting report: ' + err.message);
                console.error(err);
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    });
</script>