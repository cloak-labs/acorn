<?php

use Illuminate\Foundation\Bus\PendingChain;
use Laravel\SerializableClosure\SerializableClosure;

it('preserves captured values in a queued failure callback', function () {
    $prefix = 'Import failed';
    $chain = new PendingChain('import', []);
    $chain->catch(static fn ($error) => $prefix.': '.$error->getMessage());

    [$callback] = $chain->catchCallbacks();

    expect($callback)->toBeInstanceOf(SerializableClosure::class);
    $restored = unserialize(serialize($callback));
    expect($restored(new RuntimeException('missing file')))->toBe('Import failed: missing file');
});
