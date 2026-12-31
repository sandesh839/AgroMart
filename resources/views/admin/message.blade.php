{{-- Global Error Validation Errors --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-start border-danger border-4 rounded-3 auto-hide-alert py-3 mb-3" role="alert" style="position: relative; overflow: hidden; transition: all 0.4s ease;">
        <div class="d-flex align-items-center">
            <div class="me-3 fs-4 lh-1 text-danger">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold mb-1 small text-uppercase tracking-wider">Error</h5>
                <p class="mb-0 text-muted small">{{ $errors->first() }}</p>
            </div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-progress bg-danger" style="position: absolute; bottom: 0; left: 0; height: 3px; width: 100%; transition: width 4s linear;"></div>
    </div>
@endif

{{-- Session Error Message Flash --}}
@if(session()->has('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-start border-danger border-4 rounded-3 auto-hide-alert py-3 mb-3" role="alert" style="position: relative; overflow: hidden; transition: all 0.4s ease;">
        <div class="d-flex align-items-center">
            <div class="me-3 fs-4 lh-1 text-danger">
                <i class="fas fa-ban"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold mb-1 small text-uppercase tracking-wider">Action Failed</h5>
                <p class="mb-0 text-muted small">{{ session('error') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-progress bg-danger" style="position: absolute; bottom: 0; left: 0; height: 3px; width: 100%; transition: width 4s linear;"></div>
    </div>
@endif

{{-- Session Success Message Flash --}}
@if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-start border-success border-4 rounded-3 auto-hide-alert py-3 mb-3" role="alert" style="position: relative; overflow: hidden; transition: all 0.4s ease;">
        <div class="d-flex align-items-center">
            <div class="me-3 fs-4 lh-1 text-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold mb-1 small text-uppercase tracking-wider">Success</h5>
                <p class="mb-0 text-muted small">{!! session('success') !!}</p>
            </div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-progress bg-success" style="position: absolute; bottom: 0; left: 0; height: 3px; width: 100%; transition: width 4s linear;"></div>
    </div>
@endif

{{-- Native Browser Engine Closer --}}
<script>
    // Run as soon as the DOM layout structure is fully ready
    document.addEventListener("DOMContentLoaded", function() {

        // 1. Handle the progress bar shrinking animation using native CSS transitions
        const progressBars = document.querySelectorAll('.auto-hide-alert .alert-progress');
        setTimeout(function() {
            progressBars.forEach(function(bar) {
                bar.style.width = '0%';
            });
        }, 50); // Small delay to allow the browser to register the change

        // 2. Hide and delete the alert components after exactly 4 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.auto-hide-alert');
            alerts.forEach(function(alert) {
                // Apply a smooth fade out layout style look
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';

                // After the CSS fade finishes, completely pull it out of the DOM layout
                setTimeout(function() {
                    alert.remove();
                }, 400);
            });
        }, 4000); // 4000ms = 4 Seconds
    });
</script>
