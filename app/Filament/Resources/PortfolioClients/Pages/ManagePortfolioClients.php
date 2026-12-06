<?php
namespace App\Filament\Resources\PortfolioClients\Pages;

use App\Filament\Resources\PortfolioClients\PortfolioClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePortfolioClients extends ManageRecords
{
    protected static string $resource = PortfolioClientResource::class;

    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
