<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Admins should not access user subscriptions, redirect to admin panel
        if ($user->role === 'admin') {
            return redirect()->route('admin.subscriptions');
        }
        
        $subscriptions = Subscription::where('user_id', $user->id)->paginate(15);

        return view('subscriptions.index', ['subscriptions' => $subscriptions]);
    }

    public function create()
    {
        return view('subscriptions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'renewal_date' => 'required|date',
            'renewal_period' => 'required|in:weekly,monthly,quarterly,yearly',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:active,paused,cancelled',
        ]);

        $validated['user_id'] = Auth::id();

        Subscription::create($validated);

        return redirect()->route('subscription.index')->with('success', 'Subscription created successfully');
    }

    public function show(Subscription $subscription)
    {
        $this->authorize($subscription);
        return view('subscriptions.show', ['subscription' => $subscription]);
    }

    public function edit(Subscription $subscription)
    {
        $this->authorize($subscription);
        return view('subscriptions.edit', ['subscription' => $subscription]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $this->authorize($subscription);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'renewal_date' => 'required|date',
            'renewal_period' => 'required|in:weekly,monthly,quarterly,yearly',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:active,paused,cancelled',
        ]);

        $subscription->update($validated);

        return redirect()->route('subscription.show', $subscription->id)->with('success', 'Subscription updated successfully');
    }

    public function destroy(Subscription $subscription)
    {
        $this->authorize($subscription);
        $subscription->delete();
        return redirect()->route('subscription.index')->with('success', 'Subscription deleted successfully');
    }

    private function authorize(Subscription $subscription)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $subscription->user_id !== $user->id) {
            abort(403);
        }
    }
}
