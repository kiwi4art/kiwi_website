<?php

namespace App\Services;

use App\Models\Subscriber;

class SubscriberService
{
    public function getSubscribers()
    {
        return Subscriber::paginate(10);
    }
    public function createSubscriber($request)
    {
        return Subscriber::create([
            'email' => $request->email,
        ]);
    }
}
