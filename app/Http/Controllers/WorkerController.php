<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function updateRates(Request $request)
    {
        $rates = $request->input('rates', []);

        foreach ($rates as $id => $rate) {
            $worker = Worker::find($id);
            if ($worker) {
                $worker->update(['rate' => $rate]);
            }
        }

        return redirect()->back()->with('success', 'Worker rates updated successfully.');
    }
}
