@props([
    'name',
    'show' => false,
    'maxWidth' => 'lg'
])

<div class="modal fade" id="{{ $name }}" tabindex="-1" aria-hidden="true" @if($show) data-bs-backdrop="static"@endif>
    <div class="modal-dialog modal-{{ $maxWidth }} modal-dialog-centered">
        <div class="modal-content" style="border-radius: 0.75rem; border: none; box-shadow: 0 16px 48px rgba(0,0,0,0.12);">
            {{ $slot }}
        </div>
    </div>
</div>

@if($show)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var modal = new bootstrap.Modal(document.getElementById('{{ $name }}'));
                modal.show();
            });
        </script>
    @endpush
@endif
