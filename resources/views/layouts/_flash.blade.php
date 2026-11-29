<!-- Toast Notification Component -->
<x-toast />

<!-- Flash Messages to Toast -->
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.dispatchEvent(new CustomEvent('showToast', {
            detail: { message: @json(session('success')), type: 'success' }
        }));
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.dispatchEvent(new CustomEvent('showToast', {
            detail: { message: @json(session('error')), type: 'error' }
        }));
    });
</script>
@endif
