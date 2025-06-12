@extends('layouts.app')

@section('content')
    <main class="container-ppid">
        <div class="judul">
            <h1>{{ __('wakil_bupati_pemkab.title') }}</h1>
        </div>

        <div class="container-section">
            <section class="isi-section">
                <h2>{{ __('wakil_bupati_pemkab.heading') }}</h2>
                <img src="{{ asset('img/pemkab/wakil-bupati.jpeg') }}" style="max-width: 20%" alt="{{ __('wakil_bupati_pemkab.alt') }}" class="wabup-img">

                <div class="riwayat-hidup">
                    <h3>{{ __('wakil_bupati_pemkab.bio_title') }}</h3>
                    <table>
                        @foreach(__('wakil_bupati_pemkab.bio') as $label => $value)
                            <tr>
                                <td class="label">{{ $label }}</td>
                                <td class="value">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <div class="riwayat-pendidikan">
                    <h3>{{ __('wakil_bupati_pemkab.education_title') }}</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>{{ __('wakil_bupati_pemkab.education_headers.level') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.education_headers.school') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.education_headers.year') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(__('wakil_bupati_pemkab.education') as $edu)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $edu['level'] }}</td>
                                    <td>{{ $edu['school'] }}</td>
                                    <td>{{ $edu['year'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-kerja">
                    <h3>{{ __('wakil_bupati_pemkab.work_title') }}</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>{{ __('wakil_bupati_pemkab.work_headers.org') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.work_headers.position') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.work_headers.period') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(__('wakil_bupati_pemkab.work') as $job)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $job['org'] }}</td>
                                    <td>{{ $job['position'] }}</td>
                                    <td>{{ $job['period'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="riwayat-organisasi">
                    <h3>{{ __('wakil_bupati_pemkab.org_title') }}</h3>
                    <table class="datatable-profil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>{{ __('wakil_bupati_pemkab.org_headers.org') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.org_headers.position') }}</th>
                                <th>{{ __('wakil_bupati_pemkab.org_headers.year') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(__('wakil_bupati_pemkab.organization') as $org)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $org['org'] }}</td>
                                    <td>{{ $org['position'] }}</td>
                                    <td>{{ $org['year'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Sidebar Berita -->
            <aside class="sidebar-kanan">
                <h2>{{ __('wakil_bupati_pemkab.news_title') }}</h2>
                @include('components.berita-slider-ppid', ['beritaPPID' => $beritaPPID])
            </aside>
        </div>
    </main>
@endsection
