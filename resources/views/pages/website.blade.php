@extends('layouts.app')

@push('styles')
    <style>
        .badge-up {
            background-color: #28a745;
            color: #fff;
            padding: 0.35em 0.7em;
            border-radius: 0.25rem;
            font-weight: 600;
        }

        .badge-down {
            background-color: #dc3545;
            color: #fff;
            padding: 0.35em 0.7em;
            border-radius: 0.25rem;
            font-weight: 600;
        }

        .table-monitor {
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
        }

        .status-icon {
            font-size: 1.5rem;
        }
    </style>
@endpush

@section('content')
    <main class="container-ppid py-4">
        <div class="judul mb-4">
            <h1 class="text-center">📡 Dashboard Monitoring Website</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <div class="table-responsive table-monitor">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nama Website</th>
                                <th scope="col">URL</th>
                                <th scope="col" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($statuses as $index => $site)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $site['name'] }}</td>
                                    <td><a href="{{ $site['url'] }}" target="_blank">{{ $site['url'] }}</a></td>
                                    <td class="text-center">
                                        @if ($site['status'] === 'up')
                                            <span class="status-icon">🟢</span>
                                            <span class="badge-up">Aktif</span>
                                        @else
                                            <span class="status-icon">🔴</span>
                                            <span class="badge-down">Down</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection
