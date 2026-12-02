<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Allinea al sito di anteprima approvato dal cliente due contenuti
 * caricati dal seed nel database:
 *
 * 1. Chi siamo › Direttivo: il testo torna con le tre foto di gruppo
 *    (outdoor-2, -3, -4) tra gli anni.
 * 2. Atlante Nidificanti 2024-2026: niente PDF in fondo alla pagina.
 * 3. IWC: il file «IWC totali al 2025» torna visibile nella pagina (il seed
 *    perdeva l'interruttore «Mostra nella pagina del progetto»).
 * 4. News di esempio: la foto del pettirosso, come nell'anteprima.
 *
 * Tocca i dati solo se sono ancora quelli del seed: se un amministratore li
 * ha già modificati dal pannello, li lascia come sono.
 */
return new class extends Migration
{
    private const BOARD_OLD = '<p class="last-paragraph"> Dal <strong>2025</strong> il direttivo è così composto. </p> <ul> <li>Presidente: Milo Manica</li> <li>Vice-presidenti: Daniela Casola e Fabio Saporetti</li> <li> Organo di amministrazione: Ilaria Cervellin, Silvio Cova, Nicola Larroux, Jacopo Sacchet </li> <li>Tesoriera e segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph">Negli anni passati:</p> <br /> <p class="last-paragraph"><strong>2022 - 2023 -2024</strong></p> <ul> <li>Presidente: Milo Manica</li> <li> Vice-presidenti: Luca Giussani fino al febbraio 2024, Walter Guenzani </li> <li> Organo di amministrazione: Daniela Casola, Luca Giussani sostituito da Giulia Belloni nel febbraio 2024, Rosita Pigni, Fabio Saporetti </li> <li>Tesoriera e segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2019 - 2020 -2021</strong></p> <ul> <li>Presidente: Walter Guenzani</li> <li>Vice-presidente: Milo Manica</li> <li> Organo di amministrazione: Roberto Aletti, Monica Carabella, Fabio Saporetti, Alessandra Stocchetti </li> <li>Tesoriere: Colin Douglas Parnell</li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2016 - 2017 -2018</strong></p> <ul> <li>Presidente: Monica Carabella</li> <li>Vice-presidente: Fabio Saporetti</li> <li> Consiglio direttivo: Roberto Aletti, Lorenzo Colombo, Walter Guenzani, Alessandro Madella sostituito da Michele Viganò nel febbraio 2018 </li> <li> Tesoriere: Alessandro Madella sostituito da Colin Douglas Parnell </li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2013 - 2014 -2015</strong></p> <ul> <li>Presidente: Monica Carabella</li> <li>Vice-presidente: Fabio Saporetti</li> <li> Consiglio direttivo: Roberto Aletti, Walter Guenzani, Alessandro Madella, Andrea Vidolini </li> <li>Tesoriere: Alessandro Madella</li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2010 - 2011 -2012</strong></p> <p class="last-paragraph">Primo consiglio Direttivo:</p> <ul> <li>Presidente: Fabio Saporetti</li> <li>Vice-presidente: Monica Carabella</li> <li> Consiglio direttivo: Paolo Casali sostituito da Andrea Vidolini nel 2012, Silvio Colaone, Walter Guenzani </li> <li> Non esisteva la carica ufficiale di tesoriere e di segretario amministrativo </li> </ul>';

    private const BOARD_NEW = '<p><img src="/images/chi-siamo/outdoor-2.webp" alt="Un gruppo di soci del G.I.O."></p> <p class="last-paragraph"> Dal <strong>2025</strong> il direttivo è così composto. </p> <ul> <li>Presidente: Milo Manica</li> <li>Vice-presidenti: Daniela Casola e Fabio Saporetti</li> <li> Organo di amministrazione: Ilaria Cervellin, Silvio Cova, Nicola Larroux, Jacopo Sacchet </li> <li>Tesoriera e segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph">Negli anni passati:</p> <br /> <p class="last-paragraph"><strong>2022 - 2023 -2024</strong></p> <ul> <li>Presidente: Milo Manica</li> <li> Vice-presidenti: Luca Giussani fino al febbraio 2024, Walter Guenzani </li> <li> Organo di amministrazione: Daniela Casola, Luca Giussani sostituito da Giulia Belloni nel febbraio 2024, Rosita Pigni, Fabio Saporetti </li> <li>Tesoriera e segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p><img src="/images/chi-siamo/outdoor-3.webp" alt="Un gruppo di soci del G.I.O."></p> <p class="last-paragraph"><strong>2019 - 2020 -2021</strong></p> <ul> <li>Presidente: Walter Guenzani</li> <li>Vice-presidente: Milo Manica</li> <li> Organo di amministrazione: Roberto Aletti, Monica Carabella, Fabio Saporetti, Alessandra Stocchetti </li> <li>Tesoriere: Colin Douglas Parnell</li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2016 - 2017 -2018</strong></p> <ul> <li>Presidente: Monica Carabella</li> <li>Vice-presidente: Fabio Saporetti</li> <li> Consiglio direttivo: Roberto Aletti, Lorenzo Colombo, Walter Guenzani, Alessandro Madella sostituito da Michele Viganò nel febbraio 2018 </li> <li> Tesoriere: Alessandro Madella sostituito da Colin Douglas Parnell </li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p><img src="/images/chi-siamo/outdoor-4.webp" alt="Un gruppo di soci del G.I.O."></p> <p class="last-paragraph"><strong>2013 - 2014 -2015</strong></p> <ul> <li>Presidente: Monica Carabella</li> <li>Vice-presidente: Fabio Saporetti</li> <li> Consiglio direttivo: Roberto Aletti, Walter Guenzani, Alessandro Madella, Andrea Vidolini </li> <li>Tesoriere: Alessandro Madella</li> <li>Segretaria amministrativa: Rosita Pigni</li> </ul> <br /> <p class="last-paragraph"><strong>2010 - 2011 -2012</strong></p> <p class="last-paragraph">Primo consiglio Direttivo:</p> <ul> <li>Presidente: Fabio Saporetti</li> <li>Vice-presidente: Monica Carabella</li> <li> Consiglio direttivo: Paolo Casali sostituito da Andrea Vidolini nel 2012, Silvio Colaone, Walter Guenzani </li> <li> Non esisteva la carica ufficiale di tesoriere e di segretario amministrativo </li> </ul>';

    private const ATLANTE_SLUG = 'atlante-nidificanti-2024-2026';

    private const ATLANTE_SEED_PDFS = [
        '/documents/progetti/atlante/descrizione-atlante-uccelli-nidificanti-varese-2024-2026.pdf',
        '/documents/progetti/atlante/2024/rapporto-atlante-2024.pdf',
        '/documents/progetti/atlante/2024-2025/atlante-varese-2024-2025.pdf',
        '/documents/progetti/atlante/2025/atlante-varese-2025.pdf',
    ];

    private const IWC_FILE = '/documents/progetti/iwc/iwc-totali-al-2025.xls';

    /** Foto delle news di esempio caricate dal seed */
    private const NEWS_SEED_IMAGES = [
        '/images/carousel/bird-1.webp',
        '/images/carousel/bird-2.jpg',
        '/images/carousel/bird-3.jpg',
    ];

    private const NEWS_IMAGE = '/images/carousel/pettirosso.webp';

    public function up(): void
    {
        DB::table('page_contents')
            ->where('page', 'chi-siamo')
            ->where('key', 'board')
            ->where('value', self::BOARD_OLD)
            ->update(['value' => self::BOARD_NEW, 'updated_at' => now()]);

        $project = DB::table('projects')->where('slug', self::ATLANTE_SLUG)->first();
        if ($project) {
            $urls = collect(json_decode($project->blocks ?? '[]', true) ?: [])
                // i PDF caricati stanno in "file", i link esterni in "url"
                ->flatMap(fn ($block) => collect($block['links'] ?? [])
                    ->map(fn ($link) => $link['file'] ?? $link['url'] ?? null))
                ->sort()->values()->all();
            $seed = collect(self::ATLANTE_SEED_PDFS)->sort()->values()->all();

            if ($urls === $seed) {
                DB::table('projects')
                    ->where('id', $project->id)
                    ->update(['blocks' => json_encode([]), 'updated_at' => now()]);
            }
        }

        // 3. IWC: solo se il documento non ha ancora l'interruttore
        $iwc = DB::table('projects')->where('slug', 'iwc')->first();
        if ($iwc) {
            $blocks = json_decode($iwc->blocks ?? '[]', true) ?: [];
            $changed = false;
            foreach ($blocks as &$block) {
                foreach ($block['links'] ?? [] as $i => $link) {
                    if (($link['file'] ?? null) === self::IWC_FILE && ! array_key_exists('show_on_page', $link)) {
                        $block['links'][$i]['show_on_page'] = true;
                        $changed = true;
                    }
                }
            }
            unset($block);
            if ($changed) {
                DB::table('projects')
                    ->where('id', $iwc->id)
                    ->update(['blocks' => json_encode($blocks), 'updated_at' => now()]);
            }
        }

        // 4. News di esempio: solo quelle con ancora la foto del seed
        DB::table('news')
            ->whereIn('image', self::NEWS_SEED_IMAGES)
            ->update(['image' => self::NEWS_IMAGE]);
    }

    public function down(): void
    {
        // Correzione di contenuti: non si torna indietro.
    }
};
