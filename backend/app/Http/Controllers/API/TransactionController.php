<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Transaction::where('user_id', $user->id)
            ->with('category')
            ->orderBy('date', 'asc')
            ->orderBy('created_at', 'asc');

        // Фильтрация по дате
        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        // Фильтрация по категории
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Фильтрация по типу
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->get();

        // Расчет running balance
        $balance = 0;
        $transactionsWithBalance = $transactions->map(function ($transaction) use (&$balance) {
            if ($transaction->type === 'income') {
                $balance += $transaction->amount;
            } else {
                $balance -= $transaction->amount;
            }

            return [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'category' => $transaction->category->name,
                'date' => $transaction->date->format('d/m/Y'),
                'amount' => number_format($transaction->amount, 2, '.', ' '),
                'total' => number_format($balance, 2, '.', ' '),
                'comment' => $transaction->comment,
                'category_id' => $transaction->category_id,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
            ];
        });

        return response()->json($transactionsWithBalance);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $user = $request->user();
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'category_id' => $request->category_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'date' => $request->date,
            'comment' => $request->comment,
        ]);

        $transaction->load('category');

        return response()->json($transaction, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();
        $transaction = Transaction::where('user_id', $user->id)
            ->with('category')
            ->findOrFail($id);

        return response()->json($transaction);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, string $id)
    {
        $user = $request->user();
        $transaction = Transaction::where('user_id', $user->id)
            ->findOrFail($id);

        $transaction->update($request->validated());
        $transaction->load('category');

        return response()->json($transaction);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        $transaction = Transaction::where('user_id', $user->id)
            ->findOrFail($id);

        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}
