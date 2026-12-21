<?php

use function Pest\Laravel\get;

function packageVersion(): string {
    return json_decode(file_get_contents(base_path('package.json')), true, flags: JSON_THROW_ON_ERROR)['version'];
}

test('the app version comes from package.json', function () {
    expect(config('app.version'))->toBe(packageVersion());
});

test('the footer shows the app version and the deployed commit', function () {
    config(['app.commit' => 'abc1234']);

    get('/')->assertOk()->assertSee('version <b>' . packageVersion() . '</b> (abc1234)</p>', false);
});

test('the footer shows no commit when it is unknown', function () {
    config(['app.commit' => null]);

    get('/')->assertOk()->assertSee('version <b>' . packageVersion() . '</b></p>', false);
});
