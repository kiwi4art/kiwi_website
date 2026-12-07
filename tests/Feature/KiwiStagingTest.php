<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Mail\ContactMail;
use App\Mail\ContactReceipt;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** Pre-launch staging checks, run against the launch frontend routes. */
class KiwiStagingTest extends TestCase
{
    use RefreshDatabase;

    private const ENV = ['KIWI_LAUNCH_FRONTEND', 'KIWI_LAUNCH_INDEXABLE', 'KIWI_STAGING_NOINDEX', 'KIWI_PUBLIC_URL'];

    private array $env = ['KIWI_LAUNCH_FRONTEND' => 'true', 'KIWI_LAUNCH_INDEXABLE' => 'false', 'KIWI_STAGING_NOINDEX' => 'true', 'KIWI_PUBLIC_URL' => 'https://stagging.kiwi4art.com'];

    public function createApplication()
    {
        $app = require \Illuminate\Foundation\Application::inferBasePath().'/bootstrap/app.php';
        // Applied after .env is read, so these values win over the local .env.
        $app->afterLoadingEnvironment(fn () => $this->setEnv($this->env));
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        return $app;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        foreach (self::ENV as $key) {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);
        }
    }

    private function setEnv(array $values): void
    {
        foreach ($values as $key => $value) {
            putenv("$key=$value");
            $_ENV[$key] = $_SERVER[$key] = $value;
        }
    }

    private function publishProject(string $slug = 'neom-gardens'): PortfolioProject
    {
        $cover = 'portfolio/12345678-1234-1234-1234-123456789abc-1440.webp';
        Storage::disk('public')->put($cover, 'fixture');

        return PortfolioProject::create([
            'category_id' => PortfolioCategory::where('slug', 'labels')->firstOrFail()->id,
            'slug' => $slug, 'title' => 'Neom Gardens', 'cover' => $cover, 'published' => true, 'summary' => 'Fixture',
        ]);
    }

    public function test_staging_robots_blocks_all_crawlers(): void
    {
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertSame("User-agent: *\nDisallow: /\n", $this->get('/robots.txt')->getContent());
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_production_robots_allows_crawlers_without_code_changes(): void
    {
        $this->env = array_replace($this->env, ['KIWI_LAUNCH_INDEXABLE' => 'true', 'KIWI_STAGING_NOINDEX' => 'false', 'KIWI_PUBLIC_URL' => 'https://kiwi4art.com']);
        $this->refreshApplication();

        $this->assertSame("User-agent: *\nAllow: /\nSitemap: https://kiwi4art.com/sitemap.xml\n", $this->get('/robots.txt')->getContent());
    }

    public function test_staging_noindex_wins_even_if_indexable_is_set(): void
    {
        $this->env['KIWI_LAUNCH_INDEXABLE'] = 'true';
        $this->refreshApplication();

        $this->assertSame("User-agent: *\nDisallow: /\n", $this->get('/robots.txt')->getContent());
    }

    public function test_sitemap_always_lists_static_pages(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $this->assertStringContainsString('<loc>https://stagging.kiwi4art.com/</loc>', $xml);
        $this->assertStringContainsString('<loc>https://stagging.kiwi4art.com/contact/</loc>', $xml);
        $this->assertStringNotContainsString('/work/', $xml);
    }

    public function test_sitemap_adds_work_and_published_case_studies(): void
    {
        Storage::fake('public');
        $this->publishProject();
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>https://stagging.kiwi4art.com/work/</loc>', $xml);
        $this->assertStringContainsString('<loc>https://stagging.kiwi4art.com/work/neom-gardens/</loc>', $xml);
    }

    public function test_empty_portfolio_hides_work_links_and_shows_empty_state(): void
    {
        $home = $this->get('/')->assertOk();
        $home->assertDontSee('href="/work/">أعمالنا</a>', false)->assertDontSee('استكشف أعمالنا');
        $home->assertSee('<a class="btn primary" href="/#services">شوف خدماتنا</a>', false);
        $this->get('/contact')->assertDontSee('href="/work/">أعمالنا</a>', false);

        $work = $this->get('/work')->assertOk();
        $work->assertSee('عم نجهّز الأعمال المنشورة. احكِ معنا لنشاركك أمثلة مناسبة لمشروعك.');
        $work->assertSee('ابدأ مشروعك')->assertSee('واتساب')->assertSee('https://wa.me/971525256140', false);
        $work->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $work->assertDontSee('href="/work/">أعمالنا</a>', false);
    }

    public function test_one_published_project_restores_work_links_automatically(): void
    {
        Storage::fake('public');
        $this->publishProject();

        $this->get('/')->assertSee('href="/work/">أعمالنا</a>', false)->assertSee('<a class="btn primary" href="/work/">استكشف أعمالنا</a>', false)->assertDontSee('شوف خدماتنا');
        $this->get('/work')->assertDontSee('عم نجهّز الأعمال المنشورة')->assertDontSee('<meta name="robots"', false);
    }

    public function test_old_login_and_dashboard_go_to_arabic_filament_login(): void
    {
        $login = Filament::getPanel('admin')->getLoginUrl();
        $this->get('/login')->assertRedirect($login);
        $this->get('/dashboard')->assertRedirect($login);
        $this->post('/login', ['username' => 'x', 'password' => 'y'])->assertStatus(405);

        $page = $this->get($login)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $page->assertSee('دخول الإدارة')->assertSee('<meta name="robots" content="noindex, nofollow">', false)->assertSee('lang="ar"', false);
        $page->assertDontSee('Welcome Back');
    }

    public function test_login_is_throttled_after_five_attempts_per_minute(): void
    {
        $user = User::create(['email' => 'admin@example.test', 'username' => 'admin-user', 'name' => 'Admin', 'password' => 'correct-password']);
        $user->forceFill(['is_admin' => true])->save();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)->set('data.username', 'admin-user')->set('data.password', 'wrong')->call('authenticate')->assertHasErrors();
        }
        Livewire::test(Login::class)->set('data.username', 'admin-user')->set('data.password', 'correct-password')->call('authenticate');
        $this->assertGuest();
    }

    public function test_contact_form_sends_two_emails_only_to_admin_and_customer(): void
    {
        Mail::fake();
        config(['kiwi.admin_mail' => 'owner@example.test']);
        $data = ['name' => 'Demo', 'email' => 'customer@example.test', 'phone' => '+971521234567', 'service' => 'packaging', 'quantity' => 1, 'deadline' => now()->addDay()->toDateString()];

        $this->postJson('/contact', $data)->assertCreated();
        Mail::assertQueuedCount(2);
        Mail::assertQueued(ContactMail::class, fn ($m) => $m->to === [['name' => null, 'address' => 'owner@example.test']] && $m->cc === [] && $m->bcc === []);
        Mail::assertQueued(ContactReceipt::class, fn ($m) => $m->to === [['name' => null, 'address' => 'customer@example.test']] && $m->cc === [] && $m->bcc === []);

        $this->postJson('/contact', ['name' => 'Demo'])->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone', 'service', 'quantity', 'deadline']);
        Mail::assertQueuedCount(2);
    }
}
