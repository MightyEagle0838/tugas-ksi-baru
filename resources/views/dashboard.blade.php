<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center">
            <div class="me-3" style="width: 40px; height: 40px; background: #EFF6FF; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </div>
            <div>
                <h2 class="h5 fw-bold m-0">{{ __('Dashboard') }}</h2>
                <small class="text-muted">{{ __('Welcome back, :name', ['name' => Auth::user()->name]) }}</small>
            </div>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 h-100" style="background: linear-gradient(135deg, #2563EB 0%, #3B82F6 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 p-2" style="background: rgba(255,255,255,0.15); border-radius: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6.5a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V6.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <h5 class="mb-0 fw-semibold">{{ __('Total Notes') }}</h5>
                        </div>
                        <p class="display-6 fw-bold mb-0">{{ $notesCount ?? Auth::user()->notes()->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 h-100" style="background: linear-gradient(135deg, #7C3AED 0%, #A855F7 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 p-2" style="background: rgba(255,255,255,0.15); border-radius: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <h5 class="mb-0 fw-semibold">{{ __('Member Since') }}</h5>
                        </div>
                        <p class="h4 fw-bold mb-0">{{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 h-100" style="background: linear-gradient(135deg, #059669 0%, #22C55E 100%);">
                    <div class="card-body text-white">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 p-2" style="background: rgba(255,255,255,0.15); border-radius: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </div>
                            <h5 class="mb-0 fw-semibold">{{ __('Quick Action') }}</h5>
                        </div>
                        <a href="{{ route('notes.create') }}" class="btn text-white fw-semibold px-0" style="text-decoration: underline; text-underline-offset: 3px;">
                            {{ __('Create a Note') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <h5 class="fw-bold mb-0">{{ __("You're logged in!") }}</h5>
                </div>
                <p class="text-muted mb-0">{{ __('You are now securely logged in to the Security Notes App. Use the navigation above to manage your notes.') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
