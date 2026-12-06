<?php
namespace Tests\Feature;

use App\Mail\ContactMail;
use App\Mail\ContactReceipt;
use App\Models\PortfolioCategory;
use App\Models\PortfolioClient;
use App\Models\PortfolioPack;
use App\Models\PortfolioProject;
use App\Models\User;
use App\Services\PortfolioImage;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KiwiLaunchTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_returns_sorted_approved_content_and_no_private_data(): void
    {
        Storage::fake('public');
        $category = PortfolioCategory::where('slug','labels')->firstOrFail();
        $img = 'portfolio/12345678-1234-1234-1234-123456789abc-1440.webp';
        Storage::disk('public')->put($img,'test fixture');
        $denied = PortfolioClient::create(['name'=>'Needs permission','published'=>true,'quote'=>'Unapproved']);
        $approved = PortfolioClient::create(['name'=>'Approved fixture','published'=>true,'quote'=>'Approved quote','consent_reference'=>'Internal never public','consented_at'=>now()]);
        $base = ['category_id'=>$category->id,'cover'=>$img,'published'=>true,'summary'=>'Fixture'];
        PortfolioProject::create($base+['slug'=>'second','title'=>'Second','position'=>20,'client_id'=>$denied->id]);
        PortfolioProject::create($base+['slug'=>'first','title'=>'First','position'=>10,'featured'=>true,'client_id'=>$approved->id]);
        PortfolioProject::create(['category_id'=>$category->id,'slug'=>'no-image','title'=>'No image','published'=>true]);
        PortfolioProject::create(['category_id'=>$category->id,'slug'=>'draft','title'=>'Draft','cover'=>$img]);
        PortfolioPack::create(['slug'=>'incomplete','name'=>'Incomplete','published'=>true]);
        PortfolioPack::create(['slug'=>'ready','name'=>'Ready','description'=>'Fixture','items'=>'Fixture','published'=>true]);
        $this->getJson('/api/portfolio')->assertOk()->assertJsonPath('featuredId','first')->assertJsonPath('projects.0.id','first')
            ->assertJsonPath('projects.1.id','second')->assertJsonPath('projects.1.client','')->assertJsonCount(2,'projects')
            ->assertJsonCount(1,'clients')->assertJsonCount(4,'packs')->assertJsonMissing(['quote'=>'Unapproved'])
            ->assertDontSee('Internal never public');
    }

    public function test_quote_persists_and_queues_both_emails_but_invalid_request_does_not(): void
    {
        Mail::fake();
        config(['kiwi.launch_frontend'=>true,'kiwi.admin_mail'=>'office@example.test']);
        $data = ['name'=>'Demo person','email'=>'customer@example.test','phone'=>'+971 52 123 4567','service'=>'packaging','quantity'=>3,'deadline'=>now()->addDay()->toDateString(),'variants'=>2,'notes'=>'Fixture only'];
        $this->getJson('/contact/token')->assertOk()->assertJsonStructure(['token']);
        $this->postJson('/contact',$data)->assertCreated()->assertJsonStructure(['reference']);
        $this->assertDatabaseHas('contacts',['email'=>'customer@example.test','phone_number'=>'+971521234567']);
        Mail::assertQueued(ContactMail::class,fn ($m) => $m->hasTo('office@example.test') && str_contains($m->render(),'Fixture only'));
        Mail::assertQueued(ContactReceipt::class,fn ($m) => $m->hasTo('customer@example.test') && str_contains($m->render(),'استلمنا طلبك'));
        $this->postJson('/contact',array_replace($data,['email'=>'bad','quantity'=>0]))->assertUnprocessable()->assertJsonValidationErrors(['email','quantity']);
        $this->assertDatabaseCount('contacts',1);
        Mail::assertQueuedCount(2);
    }

    public function test_filament_denies_regular_users_and_redirects_guests_to_login(): void
    {
        $panel = Filament::getPanel('admin');
        $this->get('/'.$panel->getPath())->assertRedirect('/'.$panel->getPath().'/login');
        $user = User::create(['email'=>'staff@example.test','username'=>'test-user','name'=>'Test','password'=>'password-long']);
        $this->assertFalse($user->canAccessPanel($panel));
        $user->forceFill(['is_admin'=>true])->save();
        $this->assertTrue($user->canAccessPanel($panel));
        $this->actingAs($user);
        foreach ([\App\Filament\Resources\PortfolioProjects\PortfolioProjectResource::class,\App\Filament\Resources\PortfolioClients\PortfolioClientResource::class,\App\Filament\Resources\PortfolioPacks\PortfolioPackResource::class,\App\Filament\Resources\PortfolioCategories\PortfolioCategoryResource::class] as $resource) {
            $this->get($resource::getUrl(panel:'admin'))->assertOk();
        }
    }

    public function test_filament_create_and_session_independent_readback(): void
    {
        $staff = User::create(['email'=>'staff2@example.test','username'=>'test-staff','name'=>'Test','password'=>'password-long']);
        $staff->forceFill(['is_admin'=>true])->save();
        $this->actingAs($staff);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        \Livewire\Livewire::test(\App\Filament\Resources\PortfolioCategories\Pages\ManagePortfolioCategories::class)
            ->callAction('create', data:['slug'=>'illustration','name'=>'Illustration fixture','position'=>10,'active'=>true])
            ->assertHasNoActionErrors();
        $this->assertDatabaseHas('portfolio_categories',['slug'=>'illustration','active'=>true]);
        auth()->logout();
        $this->getJson('/api/portfolio')->assertOk()->assertJsonFragment(['id'=>'illustration','name'=>'Illustration fixture']);
    }

    public function test_contact_normalization_is_scoped_and_defaults_to_dry_run(): void
    {
        $base = ['title'=>'Fixture','description'=>'Fixture','email'=>'office@example.test','address'=>'Fixture'];
        $first = \App\Models\Setting::create($base+['phone_number'=>'+971 56 226 9599']);
        $second = \App\Models\Setting::create($base+['phone_number'=>'+971 56 226 9599']);
        $this->artisan('kiwi:normalize-contact')->expectsOutputToContain('Dry run')->assertSuccessful();
        $this->assertSame('+971 56 226 9599',$first->fresh()->phone_number);
        $this->artisan('kiwi:normalize-contact --apply')->expectsOutputToContain('Updated 1')->assertSuccessful();
        $this->assertSame('+971 52 525 6140',$first->fresh()->phone_number);
        $this->assertSame('+971 56 226 9599',$second->fresh()->phone_number);
    }

    public function test_upload_creates_real_webp_files_without_upscaling(): void
    {
        Storage::fake('public');
        $img = imagecreatetruecolor(1200,600);
        ob_start(); imagepng($img); $bytes = ob_get_clean();
        $canonical = PortfolioImage::storeBytes($bytes,'cover');
        foreach ([480 => [480,240],960 => [960,480],1440 => [1200,600]] as $variant => $expected) {
            $path = str_replace('-1440.webp',"-{$variant}.webp",$canonical);
            $size = getimagesizefromstring(Storage::disk('public')->get($path));
            $this->assertSame([$expected[0],$expected[1],IMAGETYPE_WEBP], array_slice($size,0,3));
        }
    }
}
