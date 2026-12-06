<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        $members = $query->orderBy('code')->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['nullable', 'email', 'max:150', 'unique:members,email'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'joined_at' => ['required', 'date'],
        ]);

        $next = (Member::max('id') ?? 0) + 1;
        $data['code'] = 'MEM-' . str_pad($next, 4, '0', STR_PAD_LEFT);

        $member = Member::create($data);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$member->name}\" added");
    }
}