<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Le news di esempio avevano allegati finti ("/documenti/…"): file mai
 * esistiti, link rotti sul sito e, nel pannello, campo File vuoto e
 * obbligatorio che impediva di salvare la news. Toglie solo quelli;
 * i link esterni e gli allegati veri restano.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('news')->whereNotNull('attachments')->get(['id', 'attachments'])
            ->each(function ($news) {
                $items = json_decode($news->attachments, true) ?: [];
                $kept = array_values(array_filter($items, fn ($a) => ! str_starts_with($a['file'] ?? '', '/documenti/')));

                if (count($kept) !== count($items)) {
                    DB::table('news')->where('id', $news->id)->update([
                        'attachments' => $kept ? json_encode($kept) : null,
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        // Correzione di contenuti: non si torna indietro.
    }
};
