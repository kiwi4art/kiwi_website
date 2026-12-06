<?php
namespace App\Filament\Resources\PortfolioPacks\Pages;

use App\Filament\Resources\PortfolioPacks\PortfolioPackResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePortfolioPacks extends ManageRecords
{
    protected static string $resource = PortfolioPackResource::class;

    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
