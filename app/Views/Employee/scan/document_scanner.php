<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card bg-white">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-dark">
                    Barcode Scanner
                </h5>
            </div>



            <div class="card-body text-center p-3 p-md-4">
                <!-- Quick Guide -->
                <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                    <h6 class="alert-heading mb-2">
                        Quick Scan Guide
                    </h6>
                    <div class="text-start small">
                        <strong>1st Scan:</strong> Document is <strong>RECEIVED</strong> by your office<br>
                        <strong>2nd Scan:</strong> <strong>APPROVE</strong> or <strong>REJECT</strong> the document<br>
                        <strong>3rd Scan:</strong> Document is <strong>FORWARDED</strong> to next office<br>
                    </div>
                </div>

                <!-- Scanner Interface -->
                <div id="scannerContainer" class="mb-4">
                    <div id="scanner" class="scanner-box">
                        <div class="scanner-placeholder">
                            <h5 class="text-muted mt-3">Camera Scanner</h5>
                            <p class="text-muted">Position the barcode within the frame</p>
                        </div>
                        <!-- Scanning Target Overlay -->
                        <div class="scanning-overlay">
                            <div class="scan-target">
                                <div class="scan-corners">
                                    <div class="corner top-left"></div>
                                    <div class="corner top-right"></div>
                                    <div class="corner bottom-left"></div>
                                    <div class="corner bottom-right"></div>
                                </div>
                                <div class="scan-line"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Camera Permission Notice -->
                <div id="cameraPermissionNotice" class="alert alert-info d-none">
                    <strong>Camera Access Required:</strong> This app needs camera permission to scan barcodes.
                    <div class="mt-2">
                        <small class="text-muted">
                            On mobile devices, tap the camera icon in your browser's address bar to allow camera access.
                        </small>
                    </div>
                    <div id="safariInstructions" class="mt-2 d-none">
                        <small class="text-warning">
                            <strong>Safari Users:</strong> Make sure you're using Safari 11+ and allow camera access when prompted.
                        </small>
                    </div>
                </div>


                
                <!-- HTTPS Notice for IP Address -->
                <div id="httpsNotice" class="alert alert-warning d-none">
                    <strong>HTTPS Required for Camera Access</strong><br>
                    Camera access requires HTTPS when using IP address. Please use one of these options:<br>
                    <ul class="mb-0 mt-2">
                        <li><strong>HTTPS:</strong> <a href="#" id="httpsLink" class="text-decoration-none">Use HTTPS version</a></li>
                        <li><strong>Localhost:</strong> <a href="#" id="localhostLink" class="text-decoration-none">Use localhost version</a></li>
                        <li><strong>Manual Entry:</strong> Use the manual barcode input below</li>
                    </ul>
                </div>

                <!-- Scanner Controls -->
                <div class="scanner-controls d-flex flex-column flex-sm-row justify-content-center gap-2">
                    <button class="btn btn-primary btn-lg" id="startScanner">
                        Start Scanner
                    </button>
                    <button class="btn btn-secondary btn-lg" id="stopScanner" style="display: none;">
                        Stop Scanner
                    </button>
                    <button class="btn btn-warning btn-lg" id="requestCameraPermission" style="display: none;">
                        Allow Camera
                    </button>
                </div>

                <!-- Manual Input -->
                <div class="manual-input-section">
                    <h6 class="text-dark mb-3">Enter Barcode Manually</h6>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-white text-dark" id="manualBarcode" placeholder="Enter barcode number" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                        <button class="btn btn-success" type="button" id="processManualBarcode">
                            Find Document
                        </button>
                    </div>
                </div>

                <!-- Status Messages -->
                <div id="scanStatus" class="mt-4"></div>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- QuaggaJS for barcode scanning -->
<script src="<?= base_url('assets/vendor/quagga/quagga.min.js') ?>"></script>
<script>
$(document).ready(function() {
    let scannerActive = false;
    let cameraPermissionGranted = false;

    // Show Safari-specific instructions if using Safari
    const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
    if (isSafari) {
        $('#safariInstructions').removeClass('d-none');
    }
    
    // Clear any existing status messages after a short delay
    setTimeout(function() {
        $('#scanStatus').empty();
    }, 100);
    
    // Always show the start button - let the user try to use the camera
    $('#startScanner').show();
    $('#requestCameraPermission').hide();
    $('#cameraPermissionNotice').addClass('d-none');
    
    // Log browser info for debugging
    console.log('Browser info:', {
        userAgent: navigator.userAgent,
        mediaDevices: !!navigator.mediaDevices,
        getUserMedia: !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia),
        isHTTPS: location.protocol === 'https:',
        hostname: location.hostname,
        protocol: location.protocol
    });
    
    // Check if we're on localhost or IP address
    const isLocalhost = location.hostname === 'localhost' || location.hostname === '127.0.0.1';
    const isIPAddress = /^\d+\.\d+\.\d+\.\d+$/.test(location.hostname);
    const needsHTTPS = isIPAddress && location.protocol !== 'https:';
    
    console.log('Connection info:', {
        isLocalhost: isLocalhost,
        isIPAddress: isIPAddress,
        needsHTTPS: needsHTTPS
    });
    
    // Auto-redirect to HTTPS if needed (for camera access)
    if (needsHTTPS) {
        const currentPath = window.location.pathname;
        const httpsUrl = 'https://' + location.hostname + currentPath;
        
        showStatus('info', 'Redirecting to HTTPS for camera access...');
        
        // Redirect after a short delay
        setTimeout(function() {
            window.location.href = httpsUrl;
        }, 2000);
    }

    // Start scanner button
    $('#startScanner').click(function() {
        // Always request permission when user clicks start
        requestCameraPermission();
    });

    // Stop scanner button
    $('#stopScanner').click(function() {
        stopBarcodeScanner();
    });

    // Request camera permission button
    $('#requestCameraPermission').click(function() {
        requestCameraPermission();
    });

    // Manual barcode processing
    $('#processManualBarcode').click(function() {
        let barcode = $('#manualBarcode').val().trim();
        
        // Normalize barcode input
        barcode = barcode.replace(/[^a-zA-Z0-9]/g, '');
        
        if (barcode) {
            processBarcode(barcode);
        } else {
            showStatus('error', 'Please enter a valid barcode number');
        }
    });

    // Enter key for manual input
    $('#manualBarcode').keypress(function(e) {
        if (e.which === 13) {
            $('#processManualBarcode').click();
        }
    });

    // Check for autostart parameter in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('autostart') === 'true') {
        console.log('Auto-starting scanner from URL parameter');
        // Auto-start the scanner after a short delay
        setTimeout(function() {
            $('#startScanner').click();
        }, 500);
    }

    // Camera permission functions

    function requestCameraPermission() {
        showStatus('info', 'Requesting camera permission...');
        $('#cameraPermissionNotice').removeClass('d-none');
        
        // Check if we need HTTPS for camera access
        const isLocalhost = location.hostname === 'localhost' || location.hostname === '127.0.0.1';
        const isIPAddress = /^\d+\.\d+\.\d+\.\d+$/.test(location.hostname);
        const needsHTTPS = isIPAddress && location.protocol !== 'https:';
        
        if (needsHTTPS) {
            // Redirect to HTTPS version to trigger browser security prompt
            const currentPath = window.location.pathname;
            const httpsUrl = 'https://' + location.hostname + currentPath;
            
            showStatus('info', 'Redirecting to HTTPS for camera access...');
            
            // Give user a moment to see the message, then redirect
            setTimeout(function() {
                window.location.href = httpsUrl;
            }, 1500);
            
            return;
        }
        
        // Check if camera API is available (modern or legacy)
        const hasModernAPI = navigator.mediaDevices && navigator.mediaDevices.getUserMedia;
        const hasLegacyAPI = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia || navigator.msGetUserMedia;
        
        if (!hasModernAPI && !hasLegacyAPI) {
            showStatus('error', 'Camera access not supported in this browser. Please use manual barcode entry.');
            $('#startScanner').show();
            $('#requestCameraPermission').hide();
            return;
        }
        
        // Check for Safari specifically
        const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        
        // Safari-compatible constraints
        const constraints = {
            video: {
                width: { ideal: 640 },
                height: { ideal: 480 },
                aspectRatio: { ideal: 4/3 }
            }
        };
        
        // Add facingMode for non-Safari browsers
        if (!isSafari) {
            constraints.video.facingMode = 'environment';
        }
        
        console.log('Requesting camera with constraints:', constraints);
        
        // Try modern API first, then fallback to legacy
        if (hasModernAPI) {
            navigator.mediaDevices.getUserMedia(constraints)
            .then(function(stream) {
                console.log('Camera permission granted (modern API)');
                handleCameraSuccess(stream);
            })
            .catch(function(error) {
                console.error('Camera permission error (modern API):', error);
                handleCameraError(error);
            });
        } else if (hasLegacyAPI) {
            // Use legacy API
            const legacyConstraints = {
                video: true,
                audio: false
            };
            
            const getUserMedia = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia || navigator.msGetUserMedia;
            
            getUserMedia.call(navigator, legacyConstraints, 
                function(stream) {
                    console.log('Camera permission granted (legacy API)');
                    handleCameraSuccess(stream);
                },
                function(error) {
                    console.error('Camera permission error (legacy API):', error);
                    handleCameraError(error);
                }
            );
        }
    }
    
    function handleCameraSuccess(stream) {
        // Permission granted
        cameraPermissionGranted = true;
        $('#cameraPermissionNotice').addClass('d-none');
        $('#httpsNotice').addClass('d-none');
        $('#requestCameraPermission').hide();
        $('#startScanner').show();
        
        // Stop the test stream
        if (stream.getTracks) {
            stream.getTracks().forEach(track => track.stop());
        } else if (stream.stop) {
            stream.stop();
        }
        
        showStatus('success', 'Camera access granted! Starting scanner...');
        
        // Auto-start scanner after permission granted
        setTimeout(function() {
            startBarcodeScanner();
        }, 1000);
    }

    function handleCameraError(error) {
        console.error('Camera error:', error);
        
        const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        let errorMessage = '';
        
        switch(error.name) {
            case 'NotAllowedError':
                if (isSafari) {
                    errorMessage = 'Camera access denied. Safari users: Please allow camera access in Safari Settings > Websites > Camera, or tap "Allow" when prompted.';
                } else {
                    errorMessage = 'Camera access denied. Please allow camera access in your browser settings and try again.';
                }
                break;
            case 'NotFoundError':
                errorMessage = 'No camera found on this device. Please check if your device has a camera.';
                break;
            case 'NotSupportedError':
                if (isSafari) {
                    errorMessage = 'Camera not supported. Please update Safari to version 11 or later.';
                } else {
                    errorMessage = 'Camera not supported on this device. Please use a device with a camera.';
                }
                break;
            case 'NotReadableError':
                errorMessage = 'Camera is being used by another application. Please close other camera apps and try again.';
                break;
            case 'OverconstrainedError':
                if (isSafari) {
                    errorMessage = 'Camera constraints cannot be satisfied. Safari may have limited camera support.';
                } else {
                    errorMessage = 'Camera constraints cannot be satisfied. Please try again.';
                }
                break;
            default:
                if (isSafari) {
                    errorMessage = 'Safari camera error. Please check Safari settings and try again.';
                } else {
                    errorMessage = 'Camera error: ' + (error.message || 'Unknown error occurred. Please try again.');
                }
        }
        
        showStatus('error', errorMessage);
        $('#startScanner').show(); // Keep the start button visible
        $('#requestCameraPermission').hide();
        $('#cameraPermissionNotice').removeClass('d-none');
    }

    function startBarcodeScanner() {
        if (scannerActive) return;

        $('#startScanner').hide();
        $('#stopScanner').show();
        $('#scannerContainer').html(`
            <div id="scanner" class="scanner-box">
                <div id="scanner-viewport"></div>
                <!-- Scanning Target Overlay -->
                <div class="scanning-overlay active">
                    <div class="scan-target">
                        <div class="scan-corners">
                            <div class="corner top-left"></div>
                            <div class="corner top-right"></div>
                            <div class="corner bottom-left"></div>
                            <div class="corner bottom-right"></div>
                        </div>
                        <div class="scan-line"></div>
                    </div>
                </div>
            </div>
        `);

        // Check for Safari specifically
        const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        
        // Safari-compatible Quagga configuration
        const quaggaConfig = {
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector('#scanner-viewport'),
                constraints: {
                    width: { min: 320, ideal: 640, max: 1280 },
                    height: { min: 240, ideal: 480, max: 720 },
                    aspectRatio: { ideal: 4/3 }
                }
            },
            decoder: {
                readers: [
                    "code_128_reader",
                    "ean_reader",
                    "ean_8_reader",
                    "code_39_reader",
                    "code_39_vin_reader",
                    "codabar_reader",
                    "upc_reader",
                    "upc_e_reader",
                    "i2of5_reader"
                ]
            },
            locate: true,
            locator: {
                patchSize: "medium",
                halfSample: true
            }
        };
        
        // Add facingMode for non-Safari browsers only
        if (!isSafari) {
            quaggaConfig.inputStream.constraints.facingMode = "environment";
        }
        
        Quagga.init(quaggaConfig, function(err) {
            if (err) {
                console.error('Quagga initialization error:', err);
                
                // Handle specific camera errors
                if (err.name === 'NotAllowedError') {
                    showStatus('error', 'Camera access denied. Please allow camera permission and try again.');
                    cameraPermissionGranted = false;
                    $('#startScanner').show(); // Show start button again
                    $('#requestCameraPermission').hide();
                    $('#cameraPermissionNotice').removeClass('d-none');
                } else if (err.name === 'NotFoundError') {
                    showStatus('error', 'No camera found on this device. Please check if your device has a camera.');
                    $('#startScanner').show(); // Show start button again
                } else if (err.name === 'NotReadableError') {
                    showStatus('error', 'Camera is being used by another application. Please close other camera apps and try again.');
                    $('#startScanner').show(); // Show start button again
                } else {
                    showStatus('error', 'Failed to initialize camera scanner: ' + (err.message || 'Unknown error'));
                    $('#startScanner').show(); // Show start button again
                }
                
                stopBarcodeScanner();
                return;
            }
            
            console.log("Quagga initialization finished. Ready to start");
            Quagga.start();
            scannerActive = true;
            showStatus('success', 'Scanner started successfully! Position barcode within the red frame.');
        });

        Quagga.onDetected(function(data) {
            const barcode = data.codeResult.code;
            console.log('Barcode detected:', barcode);
            stopBarcodeScanner();
            processBarcode(barcode);
        });
    }

    function stopBarcodeScanner() {
        if (scannerActive) {
            Quagga.stop();
            scannerActive = false;
        }
        $('#startScanner').show();
        $('#stopScanner').hide();
        $('#scannerContainer').html(`
            <div id="scanner" class="scanner-box">
                <div class="scanner-placeholder">
                    <h5 class="text-muted mt-3">Camera Scanner</h5>
                    <p class="text-muted">Position the barcode within the frame</p>
                </div>
            </div>
        `);
    }

    function processBarcode(barcode, confirmed = false) {
        // Clean up any lingering modals first
        $('#confirmActionModal').remove();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', '');
        
        // Normalize barcode: trim whitespace and handle common issues
        barcode = barcode.trim();
        
        // Remove any non-alphanumeric characters that might be added by scanner
        barcode = barcode.replace(/[^a-zA-Z0-9]/g, '');
        
        console.log('Original barcode:', arguments[0]);
        console.log('Normalized barcode:', barcode);
        console.log('Confirmed:', confirmed);
        
        showStatus('info', 'Processing barcode: ' + barcode);

        $.ajax({
            url: '<?= base_url('/scan/process') ?>',
            type: 'POST',
            data: { 
                barcode: barcode,
                confirmed: confirmed 
            },
            dataType: 'json',
            success: function(response) {
                console.log('Scan response:', response);
                console.log('needs_approval:', response.needs_approval);
                console.log('needs_confirmation:', response.needs_confirmation);
                
                // PRIORITY 1: Check if approval is needed (2nd scan)
                if (response.needs_approval === true) {
                    console.log('Approval needed - showing approval dialog');
                    console.log('Response data:', response.data);
                    showApprovalDialog(response, barcode);
                    return;
                }
                
                // PRIORITY 2: Check if confirmation is needed
                if (response.needs_confirmation && !confirmed) {
                    console.log('Confirmation needed - showing confirmation dialog');
                    showConfirmationDialog(response, barcode);
                    return;
                }
                
                // PRIORITY 3: Display regular success/error messages
                if (response.success) {
                    // Display action result with details
                    const action = response.data.action || 'processed';
                    const actionIcon = getActionIcon(action);
                    const actionColor = getActionColor(action);
                    
                    let detailsHtml = `
                        <div class="alert alert-${actionColor} alert-dismissible fade show" role="alert">
                            <h5 class="alert-heading mb-3">
                                ${response.message}
                            </h5>
                            <hr>
                            <div class="mb-2">
                                <strong>Barcode:</strong> ${response.data.barcode}
                    `;
                    
                    // Add information field if available
                    if (response.data.information) {
                        detailsHtml += `<br><strong>Information:</strong> ${response.data.information}`;
                    }
                    
                    detailsHtml += `<br><strong>Current Office:</strong> ${response.data.current_office}`;
                    
                    detailsHtml += `
                            </div>
                    `;
                    
                    // Add next action hint
                    if (response.data.next_action) {
                        detailsHtml += `
                            <div class="mt-3 p-2 bg-white bg-opacity-50 rounded">
                                <strong>Next:</strong> ${response.data.next_action}
                            </div>
                        `;
                    }
                    
                    // Add from/to info for forward action
                    if (action === 'forwarded' && response.data.from_office && response.data.to_office) {
                        detailsHtml += `
                            <div class="mt-2">
                                <strong>Route:</strong> ${response.data.from_office} → ${response.data.to_office}
                            </div>
                        `;
                    }
                    
                    detailsHtml += `
                            <div class="mt-3">
                                <button class="btn btn-sm btn-light" onclick="$('#scanStatus').empty(); $('#manualBarcode').val(''); $('#manualBarcode').focus();">
                                    Dismiss
                                </button>
                            </div>
                        </div>
                    `;
                    
                    $('#scanStatus').html(detailsHtml);
                    
                    // Auto-restart scanner after successful scan (if it was running)
                    if (scannerActive) {
                        setTimeout(function() {
                            console.log('Auto-restarting scanner for next barcode...');
                            startBarcodeScanner();
                        }, 3000);
                    }
                    
                    // Clear manual input
                    $('#manualBarcode').val('');
                } else {
                    showStatus('error', response.message);
                    
                    // Auto-restart scanner after error (if it was running)
                    if (!scannerActive) {
                        setTimeout(function() {
                            $('#startScanner').show();
                        }, 2000);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
                console.error('Response Text:', xhr.responseText);
                
                let errorMessage = 'An error occurred while processing the barcode';
                
                if (xhr.status === 404) {
                    errorMessage = 'Scan endpoint not found. Please check the URL configuration.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error occurred. Please check the server logs.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Network error. Please check your internet connection.';
                } else if (xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        errorMessage = 'Server returned: ' + xhr.responseText.substring(0, 100);
                    }
                }
                
                showStatus('error', errorMessage);
            }
        });
    }
    
    function showConfirmationDialog(response, barcode) {
        const action = response.data.action || 'process';
        const actionLabel = response.data.action_label || 'Process';
        const documentTitle = response.data.document_title || 'Untitled Document';
        
        let confirmMessage = '';
        let confirmTitle = '';
        let confirmBtnClass = 'btn-primary';
        let confirmIcon = 'bi-check-circle';
        
        if (action === 'receive') {
            confirmTitle = 'Confirm Receive';
            confirmMessage = `Are you sure you want to <strong>RECEIVE</strong> this document?`;
            confirmBtnClass = 'btn-success';
            confirmIcon = 'bi-inbox-fill';
        } else if (action === 'forward') {
            confirmTitle = 'Confirm Forward';
            const toOffice = response.data.to_office || 'next office';
            confirmMessage = `Are you sure you want to <strong>FORWARD</strong> this document to <strong>${toOffice}</strong>?`;
            confirmBtnClass = 'btn-success';
            confirmIcon = 'bi-send-fill';
        } else if (action === 'complete') {
            confirmTitle = 'Confirm Complete';
            confirmMessage = `Are you sure you want to <strong>COMPLETE</strong> this document workflow?`;
            confirmBtnClass = 'btn-success';
            confirmIcon = 'bi-check-circle-fill';
        } else {
            confirmTitle = 'Confirm Action';
            confirmMessage = `Are you sure you want to ${actionLabel.toLowerCase()} this document?`;
            confirmBtnClass = 'btn-success';
        }
        
        // Add document information
        let infoHtml = `<div class="mt-3 mb-3 p-3 bg-light rounded text-center">
            <h5 class="mb-0 text-dark">${documentTitle}</h5>`;
        
        if (response.data.from_office) {
            infoHtml += `<div class="mt-2 text-muted"><small><strong>From:</strong> ${response.data.from_office}</small></div>`;
        }
        
        if (response.data.to_office) {
            infoHtml += `<div class="mt-1 text-muted"><small><strong>To:</strong> ${response.data.to_office}</small></div>`;
        }
        
        infoHtml += `</div>`;
        
        const dialogHtml = `
            <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title w-100 text-center" id="confirmActionModalLabel">
                                ${confirmTitle}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" id="closeModalBtn" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-2 text-center">${confirmMessage}</p>
                            ${infoHtml}
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" id="cancelActionBtn">
                                Cancel
                            </button>
                            <button type="button" class="btn ${confirmBtnClass}" id="confirmActionBtn">
                                Yes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        $('#confirmActionModal').remove();
        
        // Add modal to body
        $('body').append(dialogHtml);
        
        // Show modal
        const modalEl = document.getElementById('confirmActionModal');
        const modal = new bootstrap.Modal(modalEl, {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
        
        // Use native event listeners for better mobile support
        const closeBtn = document.getElementById('closeModalBtn');
        const cancelBtn = document.getElementById('cancelActionBtn');
        const confirmBtn = document.getElementById('confirmActionBtn');
        
        // Ultra-aggressive cleanup function for mobile Safari
        const cleanupModal = function() {
            try {
                console.log('Starting modal cleanup...');
                
                // Use jQuery to hide modal immediately (no animation)
                $('#confirmActionModal').modal('hide');
                
                // Force immediate removal without waiting for animation
                $('#confirmActionModal').removeClass('show fade in');
                $('#confirmActionModal').css('display', 'none');
                $('#confirmActionModal').attr('aria-hidden', 'true');
                $('#confirmActionModal').removeAttr('aria-modal role');
                
                // Remove all backdrops using jQuery
                $('.modal-backdrop').remove();
                
                // Reset body using jQuery
                $('body').removeClass('modal-open');
                $('body').css({
                    'overflow': '',
                    'padding-right': ''
                });
                
                // Dispose Bootstrap modal instance
                try {
                    const bsModal = bootstrap.Modal.getInstance(modalEl);
                    if (bsModal) {
                        bsModal.dispose();
                    }
                } catch (e) {
                    console.log('Modal instance not found or already disposed');
                }
                
                // Remove modal from DOM using jQuery
                $('#confirmActionModal').remove();
                
                // Triple-check cleanup with vanilla JS as backup
                setTimeout(function() {
                    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                    document.querySelectorAll('#confirmActionModal').forEach(m => m.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    console.log('Modal cleanup complete');
                }, 10);
                
            } catch (error) {
                console.error('Error cleaning up modal:', error);
                // Emergency cleanup
                $('#confirmActionModal').remove();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', '');
            }
        };
        
        // Handle close button (X)
        const handleClose = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
            }
            
            console.log('Close button clicked');
            cleanupModal();
            return false;
        };
        
        if (closeBtn) {
            closeBtn.addEventListener('click', handleClose, { passive: false, capture: true });
            closeBtn.addEventListener('touchend', handleClose, { passive: false, capture: true });
        }
        
        // Handle cancel button
        const handleCancel = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
            }
            
            console.log('Cancel button clicked');
            cleanupModal();
            return false;
        };
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', handleCancel, { passive: false, capture: true });
            cancelBtn.addEventListener('touchend', handleCancel, { passive: false, capture: true });
        }
        
        // Handle confirm button
        const handleConfirm = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
            }
            
            console.log('Confirm button clicked');
            
            // Disable button immediately
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.style.opacity = '0.6';
            }
            
            // Cleanup modal immediately
            cleanupModal();
            
            // Process barcode after cleanup
            setTimeout(function() {
                processBarcode(barcode, true);
            }, 100);
            
            return false;
        };
        
        if (confirmBtn) {
            confirmBtn.addEventListener('click', handleConfirm, { passive: false, capture: true });
            confirmBtn.addEventListener('touchend', handleConfirm, { passive: false, capture: true });
        }
        
        // Fallback cleanup on modal hidden event
        $('#confirmActionModal').on('hidden.bs.modal', function() {
            console.log('Modal hidden event fired');
            cleanupModal();
        });
    }
    
    // Flag to prevent multiple approval modals
    let approvalModalShown = false;
    
    function showApprovalDialog(response, barcode) {
        // Prevent multiple modals
        if (approvalModalShown) {
            console.log('Approval modal already shown, ignoring duplicate request');
            return;
        }
        
        approvalModalShown = true;
        const documentTitle = response.data.document_title || 'Untitled Document';
        
        const dialogHtml = `
            <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title w-100 text-center" id="approvalModalLabel">
                                Approve or Reject Document
                            </h5>
                            <button type="button" class="close text-white" id="closeApprovalModalBtn" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; opacity: 1;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-2 text-center">Please choose an action for this document:</p>
                            <div class="mt-3 mb-3 p-3 bg-light rounded text-center">
                                <h5 class="mb-0 text-dark">${documentTitle}</h5>
                                ${response.data.information ? '<div class="mt-2 text-muted"><small>' + response.data.information + '</small></div>' : ''}
                            </div>
                            <div class="mb-3">
                                <label for="approvalComments" class="form-label"><strong>Comments:</strong></label>
                                <textarea class="form-control" id="approvalComments" rows="3" placeholder="Enter your comments here (optional)"></textarea>
                            </div>
                            <div class="alert alert-warning mb-0">
                                <strong>Note:</strong> If you reject this document, the entire signatories will be cancelled.
                            </div>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-danger" id="rejectDocumentBtn">
                                Reject
                            </button>
                            <button type="button" class="btn btn-success" id="approveDocumentBtn">
                                Approve
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        $('#approvalModal').remove();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', '');
        
        // Add modal to body
        $('body').append(dialogHtml);
        
        // Show modal
        const modalEl = document.getElementById('approvalModal');
        const modal = new bootstrap.Modal(modalEl, {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
        
        // Cleanup function
        const cleanupModal = function() {
            try {
                $('#approvalModal').modal('hide');
                $('#approvalModal').remove();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', '');
                approvalModalShown = false; // Reset the flag
            } catch (error) {
                console.error('Error cleaning up approval modal:', error);
            }
        };
        
        // Handle close button
        $('#closeApprovalModalBtn').on('click', function(e) {
            e.preventDefault();
            cleanupModal();
        });
        
        // Handle reject button
        $('#rejectDocumentBtn').on('click', function(e) {
            e.preventDefault();
            $(this).prop('disabled', true);
            
            // Get comments from textarea
            const comments = $('#approvalComments').val().trim();
            
            cleanupModal();
            
            // Process rejection
            setTimeout(function() {
                $.ajax({
                    url: '<?= base_url('/scan/process') ?>',
                    type: 'POST',
                    data: { 
                        barcode: barcode,
                        confirmed: true,
                        approval_action: 'reject',
                        comments: comments
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const action = response.data.action || 'rejected';
                            const actionIcon = getActionIcon(action);
                            const actionColor = getActionColor(action);
                            
                            let detailsHtml = `
                                <div class="alert alert-${actionColor} alert-dismissible fade show" role="alert">
                                    <h5 class="alert-heading mb-3">
                                        ${response.message}
                                    </h5>
                                    <hr>
                                    <div class="mb-2">
                                        <strong>Barcode:</strong> ${response.data.barcode}
                                        <br><strong>Current Office:</strong> ${response.data.current_office}
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-light" onclick="$('#scanStatus').empty(); $('#manualBarcode').val(''); $('#manualBarcode').focus();">
                                            Dismiss
                                        </button>
                                    </div>
                                </div>
                            `;
                            
                            $('#scanStatus').html(detailsHtml);
                            $('#manualBarcode').val('');
                        } else {
                            showStatus('error', response.message);
                        }
                    },
                    error: function() {
                        showStatus('error', 'An error occurred while rejecting the document');
                    }
                });
            }, 100);
        });
        
        // Handle approve button
        $('#approveDocumentBtn').on('click', function(e) {
            e.preventDefault();
            $(this).prop('disabled', true);
            
            // Get comments from textarea
            const comments = $('#approvalComments').val().trim();
            
            cleanupModal();
            
            // Process approval
            setTimeout(function() {
                $.ajax({
                    url: '<?= base_url('/scan/process') ?>',
                    type: 'POST',
                    data: { 
                        barcode: barcode,
                        confirmed: true,
                        approval_action: 'approve',
                        comments: comments
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Approval response:', response);
                        if (response.success) {
                            const action = response.data.action || 'approved';
                            const actionIcon = getActionIcon(action);
                            const actionColor = getActionColor(action);
                            
                            let detailsHtml = `
                                <div class="alert alert-${actionColor} alert-dismissible fade show" role="alert">
                                    <h5 class="alert-heading mb-3">
                                        ${response.message}
                                    </h5>
                                    <hr>
                                    <div class="mb-2">
                                        <strong>Barcode:</strong> ${response.data.barcode}
                                        <br><strong>Current Office:</strong> ${response.data.current_office}
                                    </div>
                                    ${response.data.next_action ? '<div class="mt-3 p-2 bg-white bg-opacity-50 rounded"><strong>Next:</strong> ' + response.data.next_action + '</div>' : ''}
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-light" onclick="$('#scanStatus').empty(); $('#manualBarcode').val(''); $('#manualBarcode').focus();">
                                            Dismiss
                                        </button>
                                    </div>
                                </div>
                            `;
                            
                            $('#scanStatus').html(detailsHtml);
                            $('#manualBarcode').val('');
                            // Clear the last scanned after final action
                            try { localStorage.removeItem('lastScannedBarcode'); } catch(e) {}
                        } else {
                            showStatus('error', response.message);
                        }
                    },
                    error: function() {
                        showStatus('error', 'An error occurred while approving the document');
                    }
                });
            }, 100);
        });
    }
    
    function getActionIcon(action) {
        const icons = {
            'received': 'inbox-fill',
            'forwarded': 'send-fill',
            'completed': 'check-circle-fill',
            'approved': 'check-circle-fill',
            'rejected': 'x-circle-fill',
            'none': 'info-circle'
        };
        return icons[action] || 'check-circle';
    }
    
    function getActionColor(action) {
        const colors = {
            'received': 'success',
            'forwarded': 'primary',
            'completed': 'info',
            'approved': 'success',
            'rejected': 'danger',
            'none': 'warning'
        };
        return colors[action] || 'success';
    }

    function addToRecentScans(barcode, documentId) {
        const scan = {
            barcode: barcode,
            documentId: documentId,
            timestamp: new Date().toISOString(),
            date: new Date().toLocaleString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric', 
                hour: 'numeric', 
                minute: '2-digit',
                hour12: true 
            })
        };
        
        recentScans.unshift(scan);
        recentScans = recentScans.slice(0, 5); // Keep only last 5 scans
        localStorage.setItem('recentScans', JSON.stringify(recentScans));
        displayRecentScans();
    }

    function displayRecentScans() {
        if (recentScans.length === 0) {
            $('#recentScans').html(`
                <div class="text-center text-muted">
                    <p class="mt-2">No recent scans</p>
                </div>
            `);
            return;
        }

        let html = '<div class="list-group">';
        recentScans.forEach(function(scan) {
            html += `
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong class="text-dark">${scan.barcode}</strong>
                        <br>
                        <small class="text-muted">${scan.date}</small>
                    </div>
                    <a href="<?= base_url('/document-status/barcode') ?>/${scan.barcode}" class="btn btn-sm btn-outline-primary">
                        View
                    </a>
                </div>
            `;
        });
        html += '</div>';
        $('#recentScans').html(html);
    }

    function showStatus(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 'alert-info';
        
        const icon = type === 'success' ? 'check-circle' : 
                    type === 'error' ? 'exclamation-triangle' : 'info-circle';

        $('#scanStatus').html(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
            </div>
        `);
    }
});
</script>

<!-- All CSS moved to consolidated.css - DOCUMENT SCANNER PAGE STYLES section -->

<?= $this->endSection() ?>
