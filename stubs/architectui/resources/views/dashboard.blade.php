<x-app-layout title="Dashboard">
    @push('style')
        <!-- CSS Libraries -->
    @endpush

    <x-slot name="content">
        <div class="app-page-title">
            <div class="page-title-wrapper">
                <div class="page-title-heading">
                    <div class="page-title-icon">
                        <i class="pe-7s-rocket icon-gradient bg-mean-fruit"></i>
                    </div>
                    <div>
                        Dashboard
                        <div class="page-title-subheading">
                            Welcome back to your application dashboard.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('login_success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> You have successfully logged in.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="main-card mb-3 card">
                    <div class="card-header">Welcome</div>
                    <div class="card-body">
                        <p class="mb-0">You are logged in!</p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts')
        <!-- JS Libraries -->
    @endpush
</x-app-layout>
