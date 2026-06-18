<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Content;
use App\Models\Subscriber;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $contentCount = Content::count();
        $subscriberCount = Subscriber::count();
        $contactCount = Contact::count();

        return [
            Stat::make(__('filament.dashboard.stats.content'), $contentCount)
                ->icon(Heroicon::OutlinedRectangleStack)
                ->url(route('filament.admin.resources.contents.index')),
            Stat::make(__('filament.dashboard.stats.subscribers'), $subscriberCount)
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(route('filament.admin.resources.subscribers.index')),
            Stat::make(__('filament.dashboard.stats.contacts'), $contactCount)
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->url(route('filament.admin.resources.contacts.index')),
        ];
    }
}
