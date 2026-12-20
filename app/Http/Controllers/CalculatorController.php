<?php

namespace App\Http\Controllers;

use App\Models\CalculationHistory;
use App\Services\GroupCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CalculatorController extends Controller
{
    public function index(): View
    {
        $recent = CalculationHistory::latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'recent' => $recent,
            'totalRecords' => 1000,
        ]);
    }

    public function calculator(): View
    {
        return view('calculator');
    }

    public function calculate(
        Request $request,
        GroupCalculator $calculator
    ): View|RedirectResponse {

        $validated = $request->validate([
            'total_students' => [
                'required',
                'integer',
                'min:1',
                'max:1000'
            ],

            'total_groups' => [
                'required',
                'integer',
                'min:1'
            ],

            'method' => [
                'required',
                'in:iterative,recursive,both'
            ],
        ], [
            'total_students.required' =>
                'Jumlah peserta wajib diisi.',

            'total_students.integer' =>
                'Jumlah peserta harus berupa bilangan bulat.',

            'total_students.min' =>
                'Jumlah peserta minimal 1.',

            'total_students.max' =>
                'Jumlah peserta maksimal 1.000.',

            'total_groups.required' =>
                'Jumlah kelompok wajib diisi.',

            'total_groups.integer' =>
                'Jumlah kelompok harus berupa bilangan bulat.',

            'total_groups.min' =>
                'Jumlah kelompok minimal 1.',

            'method.required' =>
                'Silakan pilih metode algoritma.',

            'method.in' =>
                'Metode algoritma tidak valid.',
        ]);

        try {

            $result = $calculator->calculate(
                (int) $validated['total_students'],
                (int) $validated['total_groups'],
                $validated['method']
            );

        } catch (InvalidArgumentException $exception) {

            return back()
                ->withInput()
                ->withErrors([
                    'calculation' => $exception->getMessage()
                ]);
        }

        if ($validated['method'] === 'recursive') {
            $calculationResult = $result['recursive']['result'];
        } else {
            $calculationResult = $result['iterative']['result'];
        }

        CalculationHistory::create([
            'total_students' => $result['total_students'],
            'total_groups' => $result['total_groups'],
            'members_per_group' => $result['members_per_group'],
            'result' => $calculationResult,
        ]);

        return view('result', [
            'result' => $result,
            'method' => $validated['method'],
        ]);
    }

    public function history(): View
    {
        return view('history', [
            'histories' => CalculationHistory::latest()
                ->paginate(10),
        ]);
    }

    public function destroy(
        CalculationHistory $calculationHistory
    ): RedirectResponse {

        $calculationHistory->delete();

        return redirect()
            ->route('history')
            ->with('success', 'Riwayat berhasil dihapus.');
    }
}