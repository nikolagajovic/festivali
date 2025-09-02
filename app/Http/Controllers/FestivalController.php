<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LineupFestivala;
use App\Models\Posetilac;
use App\Models\Karta;
use App\Models\Festival;
use Illuminate\Database\QueryException; 

class FestivalController extends Controller
{
    public function index()
    {
        $years = LineupFestivala::select('godina')->distinct()->orderBy('godina', 'desc')->pluck('godina');

        $topSpender = Karta::select('idPosetioca', DB::raw('SUM(cena) as ukupno_potroseno'))
            ->groupBy('idPosetioca')
            ->orderBy('ukupno_potroseno', 'desc')
            ->first();

        $topSpenderName = 'Nema podataka';
        if ($topSpender) {
            $posetilac = Posetilac::find($topSpender->idPosetioca);
            if($posetilac) {
                $topSpenderName = $posetilac->ime . " (" . $topSpender->ukupno_potroseno . " RSD)";
            }
        }

        return view('home', [
            'years' => $years,
            'topSpenderName' => $topSpenderName
        ]);
    }

    public function getFestivalsByYear($year)
    {
        $festivals = LineupFestivala::where('godina', $year)
            ->join('bendovi', 'lineup_festivala.idBenda', '=', 'bendovi.idBenda')
            ->join('festivali', 'lineup_festivala.idFestivala', '=', 'festivali.idFestivala')
            ->select('festivali.idFestivala', 'festivali.naziv')
            ->distinct()
            ->get();
        return response()->json($festivals);
    }

    public function getDaysForFestival($festivalId, $year)
    {
        $days = LineupFestivala::where('godina', $year)
            ->where('idFestivala', $festivalId)
            ->select('dan')
            ->distinct()
            ->orderBy('dan', 'asc')
            ->pluck('dan');
        return response()->json($days);
    }

    public function getVisitors($festivalId, $year, $day)
    {
        $visitors = Karta::where('idFestivala', $festivalId)
            ->where('godina', $year)
            ->where('dan', $day)
            ->join('posetioci', 'karte.idPosetioca', '=', 'posetioci.idPosetioca')
            ->select('posetioci.idPosetioca', 'posetioci.ime')
            ->get();
        return response()->json($visitors);
    }

    public function getVisitorHistory($visitorId)
    {
        $history = Karta::where('idPosetioca', $visitorId)
            ->join('festivali', 'karte.idFestivala', '=', 'festivali.idFestivala')
            ->select('festivali.naziv', 'karte.godina', 'karte.dan', 'karte.cena')
            ->get();
        return response()->json($history);
    }

    public function createKarta($year = null)
    {
        
        return view('karte.create', [
            'festivali' => Festival::all(),
            'posetioci' => Posetilac::all(),
            'selectedYear' => $year
        ]);
    }

    public function storeKarta(Request $request)
    {
        $validatedData = $request->validate([
            'idFestivala' => 'required|exists:festivali,idFestivala',
            'godina' => 'required|integer|min:2000',
            'dan' => 'required|integer|min:1',
            'idPosetioca' => 'required|exists:posetioci,idPosetioca',
            'cena' => 'required|numeric|min:0'
        ]);

        try {
            Karta::create($validatedData);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()->withInput()->with('error', 'Ova karta već postoji u sistemu. Posetilac već ima kartu za taj dan festivala.');
            }
            throw $e;
        }

        return redirect()->route('app.index')->with('success', 'Karta je uspešno dodata!');
    }
}