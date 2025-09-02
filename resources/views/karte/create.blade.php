@extends('app')
@section('title', 'Dodaj Novu Kartu')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Dodaj novu kartu</h3>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('karte.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="idPosetioca" class="form-label">Posetilac:</label>
                        <select name="idPosetioca" id="idPosetioca" class="form-select" required>
                            <option value="">Izaberi posetioca...</option>
                            @foreach($posetioci as $posetilac)
                                <option value="{{ $posetilac->idPosetioca }}" {{ old('idPosetioca') == $posetilac->idPosetioca ? 'selected' : '' }}>
                                    {{ $posetilac->ime }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="idFestivala" class="form-label">Festival:</label>
                        <select name="idFestivala" id="idFestivala" class="form-select" required>
                            <option value="">Izaberi festival...</option>
                            @foreach($festivali as $festival)
                                <option value="{{ $festival->idFestivala }}" {{ old('idFestivala') == $festival->idFestivala ? 'selected' : '' }}>
                                    {{ $festival->naziv }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="godina" class="form-label">Godina:</label>
                        <input type="number" name="godina" id="godina" class="form-control" required min="2000"
                               value="{{ old('godina', $selectedYear ?? date('Y')) }}">
                    </div>

                    <div class="mb-3">
                        <label for="dan" class="form-label">Dan:</label>
                        <input type="number" name="dan" id="dan" class="form-control" required min="1" value="{{ old('dan') }}">
                    </div>

                    <div class="mb-3">
                        <label for="cena" class="form-label">Cena (RSD):</label>
                        <input type="number" name="cena" id="cena" class="form-control" required step="0.01" min="0" value="{{ old('cena') }}">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Sačuvaj Kartu</button>
                        <a href="{{ route('app.index') }}" class="btn btn-secondary">Nazad na početnu</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection