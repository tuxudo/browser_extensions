<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Browser_extensions_model::class, function (Faker\Generator $faker, array $attributes = []) {
    static $pools = [];

    $exts = [
        [
            'name' => 'uBlock Origin',
            'id' => 'cjpalhdlnbpafiamejdnhcphjbkeiagm',
            'browser' => 'Google Chrome',
            'developer' => 'Raymond Hill',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/cjpalhdlnbpafiamejdnhcphjbkeiagm',
            'desc' => 'Finally, an efficient blocker. Easy on CPU and memory.',
        ],
        [
            'name' => 'Bitwarden',
            'id' => 'nngceckbapebfimnlniiiahkandclblb',
            'browser' => 'Google Chrome',
            'developer' => 'Bitwarden Inc.',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/nngceckbapebfimnlniiiahkandclblb',
            'desc' => 'A secure and free password manager for all of your devices.',
        ],
        [
            'name' => '1Password',
            'id' => 'aeblfdkhhhdcdjpifhhbdiojplfjncoa',
            'browser' => 'Google Chrome',
            'developer' => 'AgileBits',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/aeblfdkhhhdcdjpifhhbdiojplfjncoa',
            'desc' => 'The best way to manage your passwords.',
        ],
        [
            'name' => 'AdGuard AdBlocker',
            'id' => 'adguardadblocker@adguard.com',
            'browser' => 'Firefox',
            'developer' => 'Adguard Software Ltd',
            'path' => '/Users/demo/Library/Application Support/Firefox/Profiles/demo.default/extensions/adguardadblocker@adguard.com',
            'desc' => 'Unmatched adblock extension against advertising.',
        ],
        [
            'name' => 'Grammarly',
            'id' => 'kbfnbcaeplbcioakkpcpgfkobkghlhen',
            'browser' => 'Microsoft Edge',
            'developer' => 'Grammarly',
            'path' => '/Users/demo/Library/Application Support/Microsoft Edge/Default/Extensions/kbfnbcaeplbcioakkpcpgfkobkghlhen',
            'desc' => 'Grammarly for Chrome.',
        ],
        [
            'name' => 'Save to Pocket',
            'id' => 'com.apple.SafariExtension.SaveToPocket',
            'browser' => 'Safari',
            'developer' => 'Read It Later, Inc.',
            'path' => '/Applications/Safari.app/Contents/PlugIns/SaveToPocket.appex',
            'desc' => 'Save articles, videos, and more.',
        ],
        [
            'name' => 'Honey',
            'id' => 'bmnlcjabgnpnenekpadlanbbkooimhnj',
            'browser' => 'Google Chrome',
            'developer' => 'Honey Science LLC',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/bmnlcjabgnpnenekpadlanbbkooimhnj',
            'desc' => 'Automatically find and apply coupon codes.',
        ],
        [
            'name' => 'LastPass',
            'id' => 'hdokiejnpimakedhajhdlcegeplioahd',
            'browser' => 'Google Chrome',
            'developer' => 'LastPass',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/hdokiejnpimakedhajhdlcegeplioahd',
            'desc' => 'Password manager and secure digital vault.',
        ],
        [
            'name' => 'Dark Reader',
            'id' => 'eimadpbcbfnmbkopoojfekhnkhdbieeh',
            'browser' => 'Google Chrome',
            'developer' => 'Dark Reader Ltd',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/eimadpbcbfnmbkopoojfekhnkhdbieeh',
            'desc' => 'Dark mode for every website.',
        ],
        [
            'name' => 'React Developer Tools',
            'id' => 'fmkadmapgofadopljbjfkapdkoienihi',
            'browser' => 'Google Chrome',
            'developer' => 'Meta',
            'path' => '/Users/demo/Library/Application Support/Google/Chrome/Default/Extensions/fmkadmapgofadopljbjfkapdkoienihi',
            'desc' => 'Adds React debugging tools to Chrome DevTools.',
        ],
        [
            'name' => 'Privacy Badger',
            'id' => 'jid1-MnnxcxisBPnSXQ@jetpack',
            'browser' => 'Firefox',
            'developer' => 'Electronic Frontier Foundation',
            'path' => '/Users/demo/Library/Application Support/Firefox/Profiles/demo.default/extensions/jid1-MnnxcxisBPnSXQ@jetpack',
            'desc' => 'Automatically learns to block invisible trackers.',
        ],
        [
            'name' => 'Microsoft Editor',
            'id' => 'gpdjojdkbbmdfjfahjcgiggecgookclo',
            'browser' => 'Microsoft Edge',
            'developer' => 'Microsoft Corporation',
            'path' => '/Users/demo/Library/Application Support/Microsoft Edge/Default/Extensions/gpdjojdkbbmdfjfahjcgiggecgookclo',
            'desc' => 'Grammar and spell checker from Microsoft.',
        ],
    ];

    $serial = $attributes['serial_number'] ?? '_default';
    if (! isset($pools[$serial]) || $pools[$serial] === []) {
        $pools[$serial] = $exts;
        shuffle($pools[$serial]);
    }
    $e = array_shift($pools[$serial]);

    return [
        'name' => $e['name'],
        'extension_id' => $e['id'],
        'browser' => $e['browser'],
        'date_installed' => $faker->dateTimeBetween('-6 months', 'now')->format('U'),
        'version' => $faker->numerify('##.#.#'),
        'enabled' => $faker->boolean(85) ? 1 : 0,
        'description' => $e['desc'],
        'developer' => $e['developer'],
        'user' => 'demo',
        'profile' => $faker->randomElement(['Default', 'Profile 1']),
        'extension_path' => $e['path'],
    ];
});
