<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $members = Member::query()
            ->withCount('activeLoans')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('members.create', [
            'member' => new Member(['joined_at' => today()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $member = Member::create($this->validatedMember($request));

        return redirect()
            ->route('members.show', $member)
            ->with('success', 'Member registered.');
    }

    public function show(Member $member): View
    {
        $member->load([
            'loans' => fn ($query) => $query->with('book')->latest('issued_at')->latest(),
            'reservations' => fn ($query) => $query->with('book')->latest('reserved_at')->latest(),
        ]);

        return view('members.show', [
            'member' => $member,
        ]);
    }

    public function edit(Member $member): View
    {
        return view('members.edit', [
            'member' => $member,
        ]);
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $member->update($this->validatedMember($request, $member));

        return redirect()
            ->route('members.show', $member)
            ->with('success', 'Member details updated.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->activeLoans()->exists()) {
            return redirect()
                ->route('members.show', $member)
                ->with('error', 'Return all active loans before deleting this member.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member removed.');
    }

    private function validatedMember(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('members', 'email')->ignore($member),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'joined_at' => ['nullable', 'date'],
        ]);
    }
}
