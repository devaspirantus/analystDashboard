<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\CsvDataset;

class AnalystController extends Controller
{
    public function index(Request $request)
    {
        $state = null;

        if($ds = $this->dateset($request)){
            $state = $this->state($request,$ds,[]);
        }
        return view('analyst', ['state' => $state]);
    }

    private function dateset(Request $request): ?CsvDataset
    {
        $id = $request->session()->get('csv_id');
        if (!is_string($id) || !Str::isUuid($id) || !Storage::exists("csv/{$id}.csv")) {
            return null;
        }
        try {
            return CsvDataset::load(Storage::path("csv/{$id}.csv"));
        } catch (\RuntimeException $e) {
            return null;
        }
    }

    private function state(Request $request, CsvDataset $ds, array $suggestions):array{
        return [
            'name' => $request->session()->get('csv_name','dataset.csv'),
            'rows' => count($ds->rows),
            'columns' => $ds->profile(),
            'suggestions' => $suggestions ?: [
                'how many rows are in this dataset',
            ],
        ];
    }

    // TODO: Stop here in forget methods for clearing session or dataset if needed
}


