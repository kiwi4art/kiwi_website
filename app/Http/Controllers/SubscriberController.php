<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Services\SubscriberService;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    protected $subscriberService;
    public function __construct(SubscriberService $subscriberService)
    {
        $this->subscriberService = $subscriberService;
    }
    public function index()
    {
        $subscribers = $this->subscriberService->getSubscribers();
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:subscribers,email'],
        ]);

        $this->subscriberService->createSubscriber($request);
        return redirect()->to(env('APP_URL') . '/#newsletter')->with('success_subscriber', 'Thank you for subscribing to our newsletter! Stay tuned for the latest updates and exclusive offers.');
    }
    public function show(Subscriber $subscriber)
    {
        //
    }

    public function edit(Subscriber $subscriber)
    {
        //
    }

    public function update(Request $request, Subscriber $subscriber)
    {
        //
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
    }
}
