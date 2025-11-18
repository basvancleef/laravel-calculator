<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator', [
            'result' => null,
            'calculations' => $this->getLastCalculations()
        ]);
    }

    public function calculate(Request $request)
    {
        // 1. Validatie
        $request->validate([
            'getal1' => 'required|numeric',
            'getal2' => 'required|numeric',
            'operator' => 'required'
        ]);

        // 2. Input ophalen
        $a = $request->get('getal1');
        $b = $request->get('getal2');
        $op = $request->get('operator');

        // 3. Berekening uitvoeren
        switch ($op) {
            case '+':
                $result = $a + $b;
                break;
            case '-':
                $result = $a - $b;
                break;
            case '*':
                $result = $a * $b;
                break;
            case '/':
                $result = ($b == 0)
                    ? 'Fout: delen door nul niet mogelijk'
                    : $a / $b;
                break;
            default:
                $result = 'Onbekende operator';
        }

        // 4. Opslaan in database
        Calculation::create([
            'a' => $a,
            'b' => $b,
            'operator' => $op,
            'result' => $result,
        ]);

        // 6. Resultaat tonen
        return view('calculator', [
            'a' => $a,
            'b' => $b,
            'op' => $op,
            'result' => $result,
            'calculations' => $this->getLastCalculations()
        ]);
    }

    private function getLastCalculations()
    {
        return Calculation::latest()->take(10)->get();
    }
}
