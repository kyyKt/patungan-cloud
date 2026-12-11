<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::whereHas('members', function ($q) {
            $q->where('user_id', Auth::id());
        })->withCount('members')->get();

        return view('groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);

        DB::transaction(function () use ($request) {
            $group = Group::create([
                'name' => $request->name,
                'invite_code' => strtoupper(Str::random(6)),
                'created_by' => Auth::id(),
            ]);

            $group->members()->attach(Auth::id());
        });

        return redirect()->route('groups.index')->with('success', 'Grup berhasil dibuat!');
    }

    public function join(Request $request)
    {
        $request->validate(['invite_code' => 'required|string|size:6']);

        $group = Group::where('invite_code', strtoupper($request->invite_code))->first();

        if (!$group) {
            return back()->withErrors(['invite_code' => 'Kode grup tidak ditemukan.']);
        }

        $group->members()->syncWithoutDetaching([Auth::id()]);

        return redirect()->route('groups.show', $group)->with('success', 'Berhasil bergabung ke grup!');
    }

    public function show(Group $group)
    {
        abort_unless($group->members->contains(Auth::id()), 403);

        $group->load(['members', 'expenses.payer']);

        $totalExpense = $group->expenses->sum('amount');
        $memberCount = $group->members->count();
        $averageShare = $memberCount > 0 ? $totalExpense / $memberCount : 0;

        $balances = [];
        $debtors = [];
        $creditors = [];

        foreach ($group->members as $member) {
            $paid = $group->expenses->where('paid_by_user_id', $member->id)->sum('amount');
            $net = $paid - $averageShare;

            $balances[] = [
                'user' => $member,
                'paid' => $paid,
                'net' => $net,
            ];

            if ($net < -1) {
                $debtors[] = ['name' => $member->name, 'amount' => abs($net)];
            } elseif ($net > 1) {
                $creditors[] = ['name' => $member->name, 'amount' => $net];
            }
        }

        $settlements = [];
        $i = 0; $j = 0;
        while ($i < count($debtors) && $j < count($creditors)) {
            $amount = min($debtors[$i]['amount'], $creditors[$j]['amount']);

            $settlements[] = [
                'from' => $debtors[$i]['name'],
                'to' => $creditors[$j]['name'],
                'amount' => $amount,
            ];

            $debtors[$i]['amount'] -= $amount;
            $creditors[$j]['amount'] -= $amount;

            if ($debtors[$i]['amount'] < 1) $i++;
            if ($creditors[$j]['amount'] < 1) $j++;
        }

        return view('groups.show', compact('group', 'totalExpense', 'averageShare', 'balances', 'settlements'));
    }

    public function storeExpense(Request $request, Group $group)
    {
        abort_unless($group->members->contains(Auth::id()), 403);

        $request->validate([
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:100',
            'expense_date' => 'required|date',
            'receipt' => 'nullable|image|max:2048',
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $disk = config('filesystems.default');
            $receiptPath = $request->file('receipt')->store('receipts', $disk);
        }

        Expense::create([
            'group_id' => $group->id,
            'paid_by_user_id' => Auth::id(),
            'title' => $request->title,
            'amount' => $request->amount,
            'receipt_path' => $receiptPath,
            'expense_date' => $request->expense_date,
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }
}
