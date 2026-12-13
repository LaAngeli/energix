<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

beforeEach(fn () => $this->withoutVite());

/**
 * Regresie: `data_get($seo, "pages.legal.terms")` sparge cheia la punct si cauta
 * o structura imbricata inexistenta. Cele trei pagini legale serveau titlul si
 * descrierea homepage-ului. Acum se face acces direct pe cheia literala.
 */
it('serveste titlul propriu pe fiecare pagina', function (string $path, string $expected): void {
    $this->get($path)
        ->assertOk()
        ->assertSee("<title>{$expected}</title>", escape: false);
})->with([
    // română
    ['/', 'Instalații electrice Chișinău — montaj complet | Energix'],
    ['/servicii', 'Servicii instalații electrice în Chișinău | Energix'],
    ['/servicii/apartamente', 'Instalație electrică apartament Chișinău | Energix'],
    ['/servicii/case', 'Instalații electrice pentru case | Energix'],
    ['/servicii/industriale', 'Instalații electrice industriale Chișinău | Energix'],
    ['/galerie', 'Lucrări de instalații electrice | Energix'],
    ['/despre', 'Despre Energix — 10 ani de instalații electrice'],
    ['/contacte', 'Contact — cere ofertă instalații electrice | Energix'],
    ['/termeni-si-conditii', 'Termeni și condiții | Energix'],

    // русский
    ['/ru', 'Электромонтажные работы в Кишинёве | Energix'],
    ['/ru/uslugi', 'Услуги: электромонтаж под ключ в Кишинёве | Energix'],
    ['/ru/uslugi/kvartiry', 'Электромонтаж квартиры в Кишинёве | Energix'],
    ['/ru/uslugi/doma', 'Электромонтаж дома под ключ | Energix'],
    ['/ru/uslugi/promyshlennye', 'Промышленный электромонтаж в Кишинёве | Energix'],
    ['/ru/raboty', 'Работы по электромонтажу | Energix'],
    ['/ru/o-nas', 'О нас — 10 лет электромонтажа в Кишинёве | Energix'],
    ['/ru/kontakty', 'Контакты — заказать электромонтаж | Energix'],
    ['/ru/usloviya', 'Условия использования | Energix'],
]);

it('are titluri sub 60 de caractere si descrieri sub 158', function (string $locale): void {
    app()->setLocale($locale);

    foreach (trans('site.seo') as $page => $meta) {
        expect(mb_strlen($meta['title']))->toBeLessThanOrEqual(60, "Titlu prea lung: {$locale}/{$page}")
            ->and(mb_strlen($meta['description']))->toBeLessThanOrEqual(158, "Descriere prea lunga: {$locale}/{$page}");
    }
})->with(['ro', 'ru']);

it('are descrieri unice pe fiecare pagina, in fiecare limba', function (): void {
    $paths = [
        '/', '/servicii', '/servicii/apartamente', '/servicii/case', '/servicii/industriale',
        '/galerie', '/despre', '/contacte',
        '/ru', '/ru/uslugi', '/ru/uslugi/kvartiry', '/ru/uslugi/doma', '/ru/uslugi/promyshlennye',
        '/ru/raboty', '/ru/o-nas', '/ru/kontakty',
    ];

    $descriptions = [];

    foreach ($paths as $path) {
        preg_match(
            '/<meta name="description" content="([^"]+)"/',
            $this->get($path)->assertOk()->getContent(),
            $matches,
        );

        $descriptions[$path] = $matches[1] ?? '';
    }

    expect($descriptions)->not->toContain('')
        ->and(array_unique($descriptions))->toHaveCount(count($paths));
});

it('declara limba corecta in <html>', function (string $path, string $lang): void {
    $this->get($path)->assertOk()->assertSee('<html lang="'.$lang.'">', escape: false);
})->with([
    ['/', 'ro'],
    ['/servicii', 'ro'],
    ['/ru', 'ru'],
    ['/ru/uslugi', 'ru'],
]);

it('nu foloseste meta de homepage pe pagina 404', function (): void {
    $html = $this->get('/aceasta-pagina-nu-exista')->assertNotFound()->getContent();

    expect($html)->toContain('Pagina nu a fost găsită | Energix')
        ->and($html)->not->toContain('Instalații electrice Chișinău — montaj complet');
});

// Productie, 2026-08-27 si 2026-12-13: /storage/<fisier inexistent> nimerea ruta `storage.local`, iar
// comutatorul de limba incerca sa o reconstruiasca fara `path`. Pagina 404 crapa si iesea cea generica.
it('randeaza pagina 404 a site-ului pe /storage/', function (): void {
    $this->get('/storage/nu-exista.png')->assertNotFound()->assertSee('Pagina nu a fost găsită | Energix');
});

it('randeaza pagina 404 a site-ului cand o ruta fara pereche in rusa da 404', function (): void {
    Route::get('/doar-test/{slug}', fn () => abort(404))->name('doar-test');

    $this->get('/doar-test/ceva')
        ->assertNotFound()
        ->assertSee('Pagina nu a fost găsită | Energix')
        ->assertSee('href="'.route('ru.home').'"', escape: false);
});
