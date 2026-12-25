<?php

namespace Bfsgradar\Widerrufsbutton\Tests;

use Bfsgradar\Widerrufsbutton\Widerruf;
use Bfsgradar\Widerrufsbutton\WiderrufEingegangen;
use Bfsgradar\Widerrufsbutton\WiderrufServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase;

class WiderrufTest extends TestCase
{
    use RefreshDatabase;

    private array $ok = ['name' => 'Erika <b>Öz</b>', 'vertrag' => 'gibt-es-nicht & 7', 'email' => 'erika@example.org'];

    protected function getPackageProviders($app): array
    {
        return [WiderrufServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set(['app.key' => 'base64:'.base64_encode(str_repeat('k', 32)), 'database.default' => 'testing', 'widerruf.shop' => 'Test & Co', 'mail.from.address' => 'shop@example.org', 'mail.default' => 'array']);
    }

    private function mails(): array
    {
        return app('mailer')->getSymfonyTransport()->messages()->map(fn ($m) => $m->getOriginalMessage())->all();
    }

    public function test_formular_und_link(): void
    {
        $this->get('/widerruf?vertrag=10023')->assertOk()->assertSee('<title>Vertrag widerrufen – Test &amp; Co</title>', false)
            ->assertSee('Widerruf bestätigen')->assertSee('value="10023"', false);
        $this->assertStringContainsString('>Vertrag widerrufen</a>', Blade::render('<x-widerruf::link />'));
        $this->assertStringNotContainsString('style=', Blade::render('<x-widerruf::link class="btn" />'));
    }

    public function test_speichert_und_bestaetigt_mit_deutscher_zeit(): void
    {
        $this->travelTo(new \DateTimeImmutable('2026-12-25 20:30:00 UTC'));
        Event::fake([WiderrufEingegangen::class]);
        $this->post('/widerruf', $this->ok + ['umfang' => "Zeile 1\r\nZeile 2"])->assertOk()->assertSee('25.12.2026 um 21:30 Uhr')->assertSee('unterwegs an erika@example.org');
        $w = Widerruf::sole();
        $this->assertNotNull($w->bestaetigt_at);
        $this->assertSame("Zeile 1\nZeile 2", $w->umfang);
        [$kunde, $intern] = $this->mails();
        $this->assertSame('erika@example.org', $kunde->getTo()[0]->getAddress());
        foreach (['Erika <b>Öz</b>', 'gibt-es-nicht & 7', '25.12.2026 um 21:30 Uhr', 'Zeile 2', 'Test & Co'] as $s) {
            $this->assertStringContainsString($s, $kunde->getTextBody());
        }
        $this->assertNull($kunde->getHtmlBody());
        $this->assertSame('shop@example.org', $intern->getTo()[0]->getAddress());
        $this->assertStringNotContainsString('NICHT', $intern->getTextBody());
        Event::assertDispatched(WiderrufEingegangen::class);
    }

    public function test_fehler_stehen_am_feld_und_eingaben_bleiben(): void
    {
        $this->post('/widerruf', ['name' => 'Erika', 'email' => 'kaputt', 'vertrag' => ['x']])->assertStatus(422)
            ->assertSee('Fehler: Vertrag widerrufen')->assertSee('value="Erika"', false)
            ->assertSee('id="widerruf-email-fehler"', false)->assertSee('id="widerruf-vertrag-fehler"', false)->assertDontSee('id="widerruf-name-fehler"', false);
        $this->assertSame(0, Widerruf::count());
    }

    public function test_mailausfall_verliert_nichts_und_verspricht_nichts(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp' => ['transport' => 'smtp', 'host' => '127.0.0.1', 'port' => 1]]);
        $this->post('/widerruf', $this->ok)->assertOk()->assertSee('gesondert')->assertDontSee('unterwegs');
        $this->assertNull(Widerruf::sole()->bestaetigt_at);
        $this->artisan('widerruf:liste --offen')->assertExitCode(1);
        $this->artisan('widerruf:liste --bestaetigen=1')->assertExitCode(1);
        config(['mail.default' => 'array']);
        $this->artisan('widerruf:liste --bestaetigen=1')->assertExitCode(0);
        $this->artisan('widerruf:liste --offen')->assertExitCode(0);
    }

    public function test_speicherfehler_ergibt_keine_bestaetigung(): void
    {
        Mail::fake();
        Schema::drop('widerrufe');
        $this->post('/widerruf', $this->ok)->assertStatus(500)->assertSee('nicht gespeichert')->assertSee('value="erika@example.org"', false);
        Mail::assertNothingSent();
    }

    public function test_spamverdacht_wird_gespeichert_aber_nicht_automatisch_bestaetigt(): void
    {
        config(['widerruf.limit' => 2]);
        $this->post('/widerruf', $this->ok + ['website' => 'x'])->assertOk()->assertSee('gesondert');
        $this->post('/widerruf', $this->ok)->assertSee('unterwegs');
        $this->post('/widerruf', $this->ok)->assertSee('gesondert');
        $this->assertSame([true, false, true], Widerruf::orderBy('id')->pluck('verdacht')->all());
        $this->assertCount(4, $this->mails());
        $this->assertStringContainsString('NICHT', $this->mails()[0]->getTextBody());
    }

    public function test_fehler_im_listener_aendert_die_antwort_nicht(): void
    {
        Event::listen(WiderrufEingegangen::class, fn () => throw new \RuntimeException('kaputt'));
        $this->post('/widerruf', $this->ok)->assertOk()->assertSee('unterwegs');
    }

    public function test_englisch_und_unbekannte_sprache(): void
    {
        config(['widerruf.locale' => null]);
        app()->setLocale('en');
        $this->get('/widerruf')->assertSee('Confirm withdrawal')->assertSee('lang="en"', false);
        app()->setLocale('fr');
        $this->get('/widerruf')->assertSee('Widerruf bestätigen');
        $this->assertSame(array_keys(require __DIR__.'/../lang/de/texte.php'), array_keys(require __DIR__.'/../lang/en/texte.php'));
    }
}
