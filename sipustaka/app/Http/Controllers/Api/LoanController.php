<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->loans()->with('book')->get()
        );
    }

    public function store(StoreLoanRequest $request)
    {
        $loan = $request->user()->loans()->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Peminjaman berhasil ditambahkan',
            'data' => $loan
        ], 201);
    }

    public function show(Request $request, Loan $loan)
    {
        abort_unless(
            $loan->user_id === $request->user()->id,
            403
        );

        return response()->json($loan->load('book'));
    }

    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        abort_unless(
            $loan->user_id === $request->user()->id,
            403
        );

        $loan->update($request->validated());

        return response()->json([
            'message' => 'Peminjaman berhasil diperbarui',
            'data' => $loan
        ]);
    }

    public function destroy(Request $request, Loan $loan)
    {
        abort_unless(
            $loan->user_id === $request->user()->id,
            403
        );

        $loan->delete();

        return response()->json([
            'message' => 'Peminjaman berhasil dihapus'
        ]);
    }
}