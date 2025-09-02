@extends('app')
@section('title', 'Početna Stranica - FestivaliApp')
@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3>Filteri</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="godina" class="form-label">Godina:</label>
                    <select id="godina" name="godina" class="form-select">
                        <option value="">Izaberi godinu</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="festival" class="form-label">Naziv festivala:</label>
                    <select id="festival" name="festival" class="form-select" disabled>
                        <option value="">Prvo izaberi godinu</option>
                    </select>
                </div>
                
                <div class="mb-3">
                     <label for="dan" class="form-label">Dan:</label>
                    <select id="dan" name="dan" class="form-select" disabled>
                        <option value="">Prvo izaberi festival</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3>Posetioci</h3>
            </div>
            <div class="card-body">
                 <input type="text" id="pretraga" class="form-control mb-3" placeholder="Pretraga posetioca...">
                 <ul id="listaPosetioca" class="list-group">
                   
                 </ul>
            </div>
        </div>
    </div>

  
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                 <h3>Svi festivali posećeni od strane izabranog posetioca</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Naziv Festivala</th>
                            <th>Godina</th>
                            <th>Dan</th>
                            <th>Cena Karte (RSD)</th>
                        </tr>
                    </thead>
                    <tbody id="istorijaPosetaBody">
                        <tr><td colspan="4" class="text-center text-muted">Izaberite posetioca sa liste levo.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection