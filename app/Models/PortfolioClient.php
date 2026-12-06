<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioClient extends Model
{
    protected $table = 'portfolio_clients';
    protected $fillable = ['name', 'logo', 'portrait', 'person', 'quote', 'consent_reference', 'consented_at', 'published'];
    protected $casts = ['published'=>'boolean','consented_at'=>'datetime'];
    public function hasWrittenConsent(): bool { return filled($this->consent_reference) && $this->consented_at !== null && $this->consented_at->lte(now()); }
}
