<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card bg-white shadow-sm">
            <div class="card-header bg-white border-bottom text-center">
                <h5 class="mb-0 text-dark">Document Action</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-1">Barcode</p>
                <h4 class="text-dark mb-3"><?= esc($barcode) ?></h4>

                <p class="text-muted mb-1">Title</p>
                <h5 class="text-dark mb-4"><?= esc($document['title'] ?? 'Untitled Document') ?></h5>

                <?php if (!empty($document['information'])): ?>
                    <p class="text-muted mb-1">Information</p>
                    <p class="text-dark mb-4"><?= esc($document['information']) ?></p>
                <?php endif; ?>

                <?php if ($isCompleted): ?>
                    <div class="alert alert-success">This document has already been completed.</div>
                <?php elseif (!$isCurrentOffice): ?>
                    <div class="alert alert-warning">Document is currently at <strong><?= esc($document['current_office'] ?? 'Unknown Office') ?></strong>.</div>
                <?php else: ?>
                    <div class="alert alert-success">Document is currently with your department (<strong><?= esc($userDepartment) ?></strong>).</div>
                <?php endif; ?>

                <?php if ($isCurrentOffice && !$isCompleted): ?>
                    <?php if ($canReceive): ?>
                        <?php if (!empty($nextDepartment)): ?>
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-info-circle"></i> <strong>Next Department:</strong> <?= esc($nextDepartment) ?>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="btn btn-primary btn-lg w-100 mb-3" id="receiveBtn">
                            <i class="bi bi-inbox"></i> Receive Document
                        </button>
                    <?php endif; ?>

                    <?php if ($canForward): ?>
                        <?php if (!empty($nextDepartment)): ?>
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-arrow-right-circle"></i> <strong>Will forward to:</strong> <?= esc($nextDepartment) ?>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="btn btn-success btn-lg w-100" id="forwardBtn">
                            <i class="bi bi-send"></i> Forward to Next Department
                        </button>
                    <?php endif; ?>

                    <?php if (!$canReceive && !$canForward): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> No actions available. Please check document status.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (!$isCurrentOffice && !$isCompleted): ?>
                    <a href="<?= base_url('/employee/scan') ?>" class="btn btn-outline-secondary mt-3">Back to Scanner</a>
                <?php endif; ?>

                <div id="actionStatus" class="mt-4"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const updateUrl = '<?= base_url('/employee/scan/update-status/' . rawurlencode($barcode)) ?>';
const userDepartment = <?= json_encode($userDepartment) ?>;
const nextDepartment = <?= json_encode($nextDepartment) ?>;

function setProcessingState(isProcessing) {
    $('#receiveBtn, #forwardBtn').prop('disabled', isProcessing);
}

function showStatus(type, message) {
    const classes = {
        success: 'alert-success',
        error: 'alert-danger',
        info: 'alert-info'
    };
    const icon = {
        success: 'check-circle',
        error: 'exclamation-triangle',
        info: 'info-circle'
    };
    $('#actionStatus').html(`
        <div class="alert ${classes[type]}" role="alert">
            <i class="bi bi-${icon[type]}"></i> ${message}
        </div>
    `);
}

function submitAction(action, extraData) {
    setProcessingState(true);
    showStatus('info', 'Processing request...');

    const payload = Object.assign({ action: action }, extraData || {});

    $.post(updateUrl, payload)
        .done(function(response) {
            if (response.success) {
                showStatus('success', response.message || 'Action completed successfully.');
                setTimeout(function() { window.location.reload(); }, 1500);
            } else {
                showStatus('error', response.message || 'Unable to complete action.');
                setProcessingState(false);
            }
        })
        .fail(function() {
            showStatus('error', 'An error occurred while processing the request.');
            setProcessingState(false);
        });
}

$(function() {
    $('#receiveBtn').on('click', function() {
        submitAction('received', { office: userDepartment });
    });

    $('#forwardBtn').on('click', function() {
        if (!nextDepartment) {
            showStatus('error', 'Next department not found.');
            return;
        }
        submitAction('forwarded', { office: userDepartment, forward_to: nextDepartment });
    });
});
</script>
<?= $this->endSection() ?>
