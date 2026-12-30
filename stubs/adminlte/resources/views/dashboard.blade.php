<x-app-layout title="Dashboard">
    @push('style')
        <!-- CSS Libraries -->
    @endpush

    <x-slot name="content">
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Dashboard</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Welcome</h3>
                        </div>
                        <div class="card-body">
                            You are logged in!
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </x-slot>

    @push('scripts')
        <script>
            @if (session('login_success'))
                Swal.fire({
                    title: 'Success',
                    text: 'You have successfully logged in',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            @endif
        </script>
    @endpush
</x-app-layout>
