<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DigitalMenu;
use App\Models\DigitalMenuCategory;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;
use App\Models\DigitalMenuProductRecommendation;
use App\Services\CustomerLanguageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DigitalMenuSeeder extends Seeder
{
    private bool $translationsOnly = false;

    public function run(): void
    {
        DB::transaction(function (): void {
            $ingredients = $this->seedIngredients();
            $products = $this->seedProducts($ingredients);
            $this->seedRecommendations($products);
            $this->seedMenus($products);
        });
    }

    public function syncConfiguredTranslations(): void
    {
        $this->translationsOnly = true;
        $this->run();
    }

    /** @return array<string, DigitalMenuIngredient> */
    private function seedIngredients(): array
    {
        $definitions = [
            'coffee' => [['it' => 'Caffè', 'en' => 'Coffee', 'de' => 'Kaffee', 'gr' => 'Καφές'], 'kg', 8, 2, 0, 0],
            'milk' => [['it' => 'Latte', 'en' => 'Milk', 'de' => 'Milch', 'gr' => 'Γάλα'], 'l', 24, 5, .50, 0],
            'orange' => [['it' => 'Arancia', 'en' => 'Orange', 'de' => 'Orange', 'gr' => 'Πορτοκάλι'], 'kg', 18, 4, 0, 0],
            'aperol' => [['it' => 'Aperol', 'en' => 'Aperol', 'de' => 'Aperol', 'gr' => 'Aperol'], 'l', 8, 2, 0, 0],
            'prosecco' => [['it' => 'Prosecco', 'en' => 'Prosecco', 'de' => 'Prosecco', 'gr' => 'Prosecco'], 'l', 15, 3, 0, 0],
            'gin' => [['it' => 'Gin', 'en' => 'Gin', 'de' => 'Gin', 'gr' => 'Τζιν'], 'l', 7, 2, 1.50, 0],
            'tonic' => [['it' => 'Acqua tonica', 'en' => 'Tonic water', 'de' => 'Tonic Water', 'gr' => 'Τόνικ'], 'pz', 48, 12, 0, 0],
            'tomato' => [['it' => 'Pomodoro', 'en' => 'Tomato', 'de' => 'Tomate', 'gr' => 'Ντομάτα'], 'kg', 20, 5, 1, 0],
            'burrata' => [['it' => 'Burrata pugliese', 'en' => 'Apulian burrata', 'de' => 'Burrata aus Apulien', 'gr' => 'Μπουράτα Απουλίας'], 'pz', 24, 6, 3, 0],
            'bread' => [['it' => 'Pane e focaccia', 'en' => 'Bread and focaccia', 'de' => 'Brot und Focaccia', 'gr' => 'Ψωμί και φοκάτσια'], 'kg', 12, 3, 1, 0],
            'olive_oil' => [['it' => 'Olio extravergine di oliva', 'en' => 'Extra virgin olive oil', 'de' => 'Natives Olivenöl extra', 'gr' => 'Εξαιρετικό παρθένο ελαιόλαδο'], 'l', 18, 4, 0, 0],
            'orecchiette' => [['it' => 'Orecchiette fresche', 'en' => 'Fresh orecchiette', 'de' => 'Frische Orecchiette', 'gr' => 'Φρέσκα ορεκιέτε'], 'kg', 14, 3, 2, 0],
            'turnip_greens' => [['it' => 'Cime di rapa', 'en' => 'Turnip greens', 'de' => 'Stängelkohl', 'gr' => 'Φύλλα γογγυλιού'], 'kg', 10, 2, 0, 0],
            'mussels' => [['it' => 'Cozze', 'en' => 'Mussels', 'de' => 'Miesmuscheln', 'gr' => 'Μύδια'], 'kg', 22, 5, 3, 0],
            'clams' => [['it' => 'Vongole', 'en' => 'Clams', 'de' => 'Venusmuscheln', 'gr' => 'Αχιβάδες'], 'kg', 12, 3, 4, 0],
            'octopus' => [['it' => 'Polpo', 'en' => 'Octopus', 'de' => 'Oktopus', 'gr' => 'Χταπόδι'], 'kg', 15, 4, 5, 0],
            'catch' => [['it' => 'Pescato locale', 'en' => 'Local catch', 'de' => 'Lokaler Fang', 'gr' => 'Τοπικό ψάρι'], 'kg', 20, 5, 6, 0],
            'squid' => [['it' => 'Calamari', 'en' => 'Squid', 'de' => 'Tintenfisch', 'gr' => 'Καλαμάρι'], 'kg', 14, 4, 4, 0],
            'shrimp' => [['it' => 'Gamberi', 'en' => 'Prawns', 'de' => 'Garnelen', 'gr' => 'Γαρίδες'], 'kg', 12, 3, 5, 0],
            'mozzarella' => [['it' => 'Mozzarella', 'en' => 'Mozzarella', 'de' => 'Mozzarella', 'gr' => 'Μοτσαρέλα'], 'kg', 15, 4, 2, 0],
            'pizza_dough' => [['it' => 'Impasto pizza', 'en' => 'Pizza dough', 'de' => 'Pizzateig', 'gr' => 'Ζύμη πίτσας'], 'pz', 80, 20, 2, 0],
            'capocollo' => [['it' => 'Capocollo di Martina Franca', 'en' => 'Martina Franca capocollo', 'de' => 'Capocollo aus Martina Franca', 'gr' => 'Καποκόλο Martina Franca'], 'kg', 8, 2, 3, 0],
            'potato' => [['it' => 'Patate', 'en' => 'Potatoes', 'de' => 'Kartoffeln', 'gr' => 'Πατάτες'], 'kg', 25, 6, 0, 0],
            'mascarpone' => [['it' => 'Mascarpone', 'en' => 'Mascarpone', 'de' => 'Mascarpone', 'gr' => 'Μασκαρπόνε'], 'kg', 8, 2, 0, 0],
            'eggs' => [['it' => 'Uova', 'en' => 'Eggs', 'de' => 'Eier', 'gr' => 'Αυγά'], 'pz', 60, 15, 0, 0],
            'almond' => [['it' => 'Mandorle pugliesi', 'en' => 'Apulian almonds', 'de' => 'Apulische Mandeln', 'gr' => 'Αμύγδαλα Απουλίας'], 'kg', 5, 1, 1, 0],
        ];

        $records = [];
        foreach ($definitions as $key => [$name, $unit, $stock, $minimum, $addPrice, $removePrice]) {
            $ingredient = DigitalMenuIngredient::query()->where('name->it', $name['it'])->first() ?? new DigitalMenuIngredient;
            if ($this->translationsOnly && $ingredient->exists) {
                $ingredient->update(['name' => array_replace($ingredient->name ?? [], $name)]);
                $records[$key] = $ingredient;

                continue;
            }
            $ingredient->fill(['name' => $name, 'unit' => $unit, 'stock_quantity' => $stock, 'minimum_quantity' => $minimum, 'add_price' => $addPrice, 'remove_price' => $removePrice, 'tracked' => true, 'is_frozen' => false])->save();
            $records[$key] = $ingredient;
        }

        return $records;
    }

    /** @param array<string, DigitalMenuIngredient> $ingredients
     * @return array<string, DigitalMenuProduct>
     */
    private function seedProducts(array $ingredients): array
    {
        $departments = Department::query()->get()->keyBy(fn (Department $department) => mb_strtolower($department->name));
        $definitions = [
            'espresso' => [['it' => 'Caffè espresso', 'en' => 'Espresso', 'de' => 'Espresso', 'gr' => 'Εσπρέσο'], ['it' => 'Miscela italiana servita al momento.', 'en' => 'Freshly brewed Italian coffee blend.', 'de' => 'Frisch gebrühte italienische Kaffeemischung.', 'gr' => 'Ιταλικό χαρμάνι καφέ, φρεσκοπαρασκευασμένο.'], 1.50, 'bar', [], ['coffee' => .008]],
            'cappuccino' => [['it' => 'Cappuccino', 'en' => 'Cappuccino', 'de' => 'Cappuccino', 'gr' => 'Καπουτσίνο'], ['it' => 'Espresso con latte fresco montato.', 'en' => 'Espresso with freshly steamed milk.', 'de' => 'Espresso mit frisch aufgeschäumter Milch.', 'gr' => 'Εσπρέσο με φρέσκο αφρόγαλα.'], 2.50, 'bar', ['latte'], ['coffee' => .008, 'milk' => .15]],
            'orange_juice' => [['it' => "Spremuta d'arancia", 'en' => 'Fresh orange juice', 'de' => 'Frisch gepresster Orangensaft', 'gr' => 'Φρεσκοστυμμένος χυμός πορτοκάλι'], ['it' => 'Arance fresche spremute al momento.', 'en' => 'Fresh oranges squeezed to order.', 'de' => 'Frisch gepresste Orangen.', 'gr' => 'Φρέσκα πορτοκάλια, στυμμένα κατά παραγγελία.'], 5, 'bar', [], ['orange' => .4]],
            'spritz' => [['it' => 'Spritz vista mare', 'en' => 'Seaview Spritz', 'de' => 'Spritz mit Meerblick', 'gr' => 'Spritz με θέα στη θάλασσα'], ['it' => 'Aperol, prosecco, soda e arancia.', 'en' => 'Aperol, prosecco, soda and orange.', 'de' => 'Aperol, Prosecco, Soda und Orange.', 'gr' => 'Aperol, prosecco, σόδα και πορτοκάλι.'], 8, 'bar', ['solfiti'], ['aperol' => .06, 'prosecco' => .09, 'orange' => .03]],
            'gin_tonic' => [['it' => 'Gin tonic mediterraneo', 'en' => 'Mediterranean gin and tonic', 'de' => 'Mediterraner Gin Tonic', 'gr' => 'Μεσογειακό τζιν τόνικ'], ['it' => 'Gin, tonica e botaniche mediterranee.', 'en' => 'Gin, tonic and Mediterranean botanicals.', 'de' => 'Gin, Tonic und mediterrane Botanicals.', 'gr' => 'Τζιν, τόνικ και μεσογειακά βότανα.'], 10, 'bar', [], ['gin' => .05, 'tonic' => 1]],
            'beer' => [['it' => 'Birra artigianale pugliese', 'en' => 'Apulian craft beer', 'de' => 'Apulisches Craft-Bier', 'gr' => 'Χειροποίητη μπύρα Απουλίας'], ['it' => 'Bionda fresca prodotta in Puglia.', 'en' => 'Fresh lager brewed in Apulia.', 'de' => 'Frisches, in Apulien gebrautes Lager.', 'gr' => 'Φρέσκια ξανθιά μπύρα από την Απουλία.'], 6, 'bar', ['glutine'], []],
            'verdeca' => [['it' => 'Calice di Verdeca', 'en' => 'Glass of Verdeca', 'de' => 'Glas Verdeca', 'gr' => 'Ποτήρι Verdeca'], ['it' => 'Vino bianco pugliese fresco e minerale.', 'en' => 'Fresh, mineral Apulian white wine.', 'de' => 'Frischer, mineralischer apulischer Weißwein.', 'gr' => 'Φρέσκο λευκό κρασί Απουλίας με ορυκτό χαρακτήρα.'], 7, 'bar', ['solfiti'], []],
            'focaccia' => [['it' => 'Focaccia barese', 'en' => 'Bari-style focaccia', 'de' => 'Focaccia nach Bari-Art', 'gr' => 'Φοκάτσια Μπάρι'], ['it' => 'Pomodorini, olive e olio EVO.', 'en' => 'Cherry tomatoes, olives and extra virgin olive oil.', 'de' => 'Kirschtomaten, Oliven und natives Olivenöl.', 'gr' => 'Ντοματίνια, ελιές και εξαιρετικό παρθένο ελαιόλαδο.'], 6, 'pizzeria', ['glutine'], ['bread' => .18, 'tomato' => .08, 'olive_oil' => .015]],
            'frisella' => [['it' => 'Frisella pugliese', 'en' => 'Apulian frisella', 'de' => 'Apulische Frisella', 'gr' => 'Φριζέλα Απουλίας'], ['it' => 'Pomodoro, origano, olive e olio EVO.', 'en' => 'Tomato, oregano, olives and extra virgin olive oil.', 'de' => 'Tomate, Oregano, Oliven und natives Olivenöl.', 'gr' => 'Ντομάτα, ρίγανη, ελιές και εξαιρετικό παρθένο ελαιόλαδο.'], 9, 'cucina', ['glutine'], ['bread' => .12, 'tomato' => .15, 'olive_oil' => .015]],
            'burrata' => [['it' => 'Burrata e pomodori', 'en' => 'Burrata and tomatoes', 'de' => 'Burrata und Tomaten', 'gr' => 'Μπουράτα με ντομάτες'], ['it' => 'Burrata di Andria, pomodori e basilico.', 'en' => 'Andria burrata, tomatoes and basil.', 'de' => 'Burrata aus Andria, Tomaten und Basilikum.', 'gr' => 'Μπουράτα από την Άντρια, ντομάτες και βασιλικός.'], 13, 'cucina', ['latte'], ['burrata' => 1, 'tomato' => .18, 'olive_oil' => .01]],
            'mussels' => [['it' => 'Cozze alla marinara', 'en' => 'Marinara mussels', 'de' => 'Miesmuscheln nach Marinara-Art', 'gr' => 'Μύδια μαρινάρα'], ['it' => 'Cozze, pomodoro, aglio e prezzemolo.', 'en' => 'Mussels, tomato, garlic and parsley.', 'de' => 'Miesmuscheln, Tomate, Knoblauch und Petersilie.', 'gr' => 'Μύδια, ντομάτα, σκόρδο και μαϊντανός.'], 14, 'cucina', ['molluschi'], ['mussels' => .5, 'tomato' => .1, 'olive_oil' => .01]],
            'orecchiette' => [['it' => 'Orecchiette alle cime di rapa', 'en' => 'Orecchiette with turnip greens', 'de' => 'Orecchiette mit Stängelkohl', 'gr' => 'Ορεκιέτε με φύλλα γογγυλιού'], ['it' => 'Pasta fresca, cime di rapa, acciughe e mollica.', 'en' => 'Fresh pasta, turnip greens, anchovies and breadcrumbs.', 'de' => 'Frische Pasta, Stängelkohl, Sardellen und Brotkrumen.', 'gr' => 'Φρέσκα ζυμαρικά, φύλλα γογγυλιού, αντσούγιες και ψίχουλα.'], 14, 'cucina', ['glutine', 'pesce'], ['orecchiette' => .12, 'turnip_greens' => .15, 'bread' => .02]],
            'seafood_pasta' => [['it' => 'Spaghetti ai frutti di mare', 'en' => 'Seafood spaghetti', 'de' => 'Spaghetti mit Meeresfrüchten', 'gr' => 'Σπαγγέτι με θαλασσινά'], ['it' => 'Cozze, vongole, gamberi e pomodorini.', 'en' => 'Mussels, clams, prawns and cherry tomatoes.', 'de' => 'Miesmuscheln, Venusmuscheln, Garnelen und Tomaten.', 'gr' => 'Μύδια, αχιβάδες, γαρίδες και ντοματίνια.'], 19, 'cucina', ['glutine', 'crostacei', 'molluschi'], ['mussels' => .15, 'clams' => .15, 'shrimp' => .1, 'tomato' => .1]],
            'clams_pasta' => [['it' => 'Linguine alle vongole', 'en' => 'Linguine with clams', 'de' => 'Linguine mit Venusmuscheln', 'gr' => 'Λινγκουίνι με αχιβάδες'], ['it' => 'Vongole dell’Adriatico, aglio e prezzemolo.', 'en' => 'Adriatic clams, garlic and parsley.', 'de' => 'Adriatische Venusmuscheln, Knoblauch und Petersilie.', 'gr' => 'Αχιβάδες Αδριατικής, σκόρδο και μαϊντανός.'], 18, 'cucina', ['glutine', 'molluschi'], ['clams' => .3, 'olive_oil' => .015]],
            'octopus' => [['it' => 'Polpo alla brace', 'en' => 'Grilled octopus', 'de' => 'Gegrillter Oktopus', 'gr' => 'Χταπόδι στη σχάρα'], ['it' => 'Polpo, crema di patate e olio al prezzemolo.', 'en' => 'Octopus, potato cream and parsley oil.', 'de' => 'Oktopus, Kartoffelcreme und Petersilienöl.', 'gr' => 'Χταπόδι, κρέμα πατάτας και λάδι μαϊντανού.'], 20, 'cucina', ['molluschi'], ['octopus' => .25, 'potato' => .18, 'olive_oil' => .015]],
            'catch' => [['it' => 'Pescato del giorno alla griglia', 'en' => 'Grilled catch of the day', 'de' => 'Gegrillter Fang des Tages', 'gr' => 'Ψάρι ημέρας στη σχάρα'], ['it' => 'Pesce locale secondo disponibilità, verdure e limone.', 'en' => 'Local fish according to availability, vegetables and lemon.', 'de' => 'Lokaler Fisch nach Verfügbarkeit, Gemüse und Zitrone.', 'gr' => 'Τοπικό ψάρι ανάλογα με τη διαθεσιμότητα, λαχανικά και λεμόνι.'], 24, 'cucina', ['pesce'], ['catch' => .35, 'olive_oil' => .015]],
            'fritto' => [['it' => 'Fritto misto dell’Adriatico', 'en' => 'Adriatic mixed fry', 'de' => 'Gemischter Fischteller aus der Adria', 'gr' => 'Ανάμεικτα τηγανητά Αδριατικής'], ['it' => 'Calamari, gamberi e pescato minuto.', 'en' => 'Squid, prawns and small local fish.', 'de' => 'Tintenfisch, Garnelen und kleine lokale Fische.', 'gr' => 'Καλαμάρι, γαρίδες και μικρά τοπικά ψάρια.'], 19, 'cucina', ['glutine', 'crostacei', 'molluschi', 'pesce'], ['squid' => .18, 'shrimp' => .12, 'catch' => .1]],
            'margherita' => [['it' => 'Pizza Margherita', 'en' => 'Margherita pizza', 'de' => 'Pizza Margherita', 'gr' => 'Πίτσα Μαργαρίτα'], ['it' => 'Pomodoro, mozzarella, basilico e olio EVO.', 'en' => 'Tomato, mozzarella, basil and extra virgin olive oil.', 'de' => 'Tomate, Mozzarella, Basilikum und Olivenöl.', 'gr' => 'Ντομάτα, μοτσαρέλα, βασιλικός και εξαιρετικό παρθένο ελαιόλαδο.'], 9, 'pizzeria', ['glutine', 'latte'], ['pizza_dough' => 1, 'tomato' => .1, 'mozzarella' => .1]],
            'pugliese_pizza' => [['it' => 'Pizza Pugliese', 'en' => 'Apulian pizza', 'de' => 'Apulische Pizza', 'gr' => 'Πίτσα Απουλίας'], ['it' => 'Pomodoro, mozzarella, burrata e capocollo.', 'en' => 'Tomato, mozzarella, burrata and capocollo.', 'de' => 'Tomate, Mozzarella, Burrata und Capocollo.', 'gr' => 'Ντομάτα, μοτσαρέλα, μπουράτα και καποκόλο.'], 15, 'pizzeria', ['glutine', 'latte'], ['pizza_dough' => 1, 'tomato' => .1, 'mozzarella' => .08, 'burrata' => 1, 'capocollo' => .05]],
            'salad' => [['it' => 'Insalata mediterranea', 'en' => 'Mediterranean salad', 'de' => 'Mediterraner Salat', 'gr' => 'Μεσογειακή σαλάτα'], ['it' => 'Verdure fresche, pomodoro, olive e mandorle.', 'en' => 'Fresh vegetables, tomato, olives and almonds.', 'de' => 'Frisches Gemüse, Tomate, Oliven und Mandeln.', 'gr' => 'Φρέσκα λαχανικά, ντομάτα, ελιές και αμύγδαλα.'], 10, 'cucina', ['frutta a guscio'], ['tomato' => .12, 'almond' => .02, 'olive_oil' => .01]],
            'tiramisu' => [['it' => 'Tiramisù della casa', 'en' => 'House tiramisu', 'de' => 'Hausgemachtes Tiramisu', 'gr' => 'Σπιτικό τιραμισού'], ['it' => 'Mascarpone, caffè e cacao.', 'en' => 'Mascarpone, coffee and cocoa.', 'de' => 'Mascarpone, Kaffee und Kakao.', 'gr' => 'Μασκαρπόνε, καφές και κακάο.'], 7, 'cucina', ['glutine', 'latte', 'uova'], ['mascarpone' => .08, 'coffee' => .01, 'eggs' => 1]],
            'pasticciotto' => [['it' => 'Pasticciotto leccese', 'en' => 'Lecce pasticciotto', 'de' => 'Pasticciotto aus Lecce', 'gr' => 'Παστιτσότο Λέτσε'], ['it' => 'Frolla fragrante ripiena di crema.', 'en' => 'Fragrant pastry filled with custard.', 'de' => 'Duftendes Gebäck mit Vanillecreme.', 'gr' => 'Αρωματική ζύμη γεμισμένη με κρέμα.'], 5, 'bar', ['glutine', 'latte', 'uova'], ['eggs' => 1, 'milk' => .05]],
            'gelato' => [['it' => 'Coppa gelato artigianale', 'en' => 'Artisan gelato cup', 'de' => 'Becher hausgemachtes Eis', 'gr' => 'Κύπελλο χειροποίητου παγωτού'], ['it' => 'Tre gusti a scelta.', 'en' => 'Three flavours of your choice.', 'de' => 'Drei Sorten nach Wahl.', 'gr' => 'Τρεις γεύσεις της επιλογής σας.'], 7, 'bar', ['latte'], ['milk' => .18]],
        ];

        $records = [];
        foreach ($definitions as $key => [$name, $description, $price, $department, $allergens, $recipe]) {
            $product = DigitalMenuProduct::query()->where('name->it', $name['it'])->first() ?? new DigitalMenuProduct;
            if ($this->translationsOnly && $product->exists) {
                $product->update([
                    'name' => array_replace($product->name ?? [], $name),
                    'description' => array_replace($product->description ?? [], $description),
                ]);
                $records[$key] = $product;

                continue;
            }
            $product->fill(['name' => $name, 'description' => $description, 'price' => $price, 'vat' => 10, 'department_id' => $departments->get($department)?->id, 'allergens' => $allergens, 'is_active' => true, 'disallow_takeaway' => false])->save();
            $product->ingredients()->sync(collect($recipe)->mapWithKeys(fn (float|int $quantity, string $ingredientKey) => [$ingredients[$ingredientKey]->id => ['quantity' => $quantity]])->all());
            $records[$key] = $product;
        }

        return $records;
    }

    /** @param array<string, DigitalMenuProduct> $products */
    private function seedRecommendations(array $products): void
    {
        $recommendations = [
            ['espresso', 'pasticciotto', DigitalMenuProductRecommendation::CROSS_SELL, 'checkout'],
            ['spritz', 'focaccia', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['beer', 'focaccia', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['frisella', 'burrata', DigitalMenuProductRecommendation::UPSELL, 'product'],
            ['orecchiette', 'verdeca', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['seafood_pasta', 'verdeca', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['margherita', 'pugliese_pizza', DigitalMenuProductRecommendation::UPSELL, 'product'],
            ['octopus', 'verdeca', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['catch', 'verdeca', DigitalMenuProductRecommendation::CROSS_SELL, 'cart'],
            ['tiramisu', 'espresso', DigitalMenuProductRecommendation::CROSS_SELL, 'checkout'],
        ];

        foreach ($recommendations as $position => [$source, $target, $type, $placement]) {
            $message = ['it' => $type === 'upsell' ? 'Rendilo ancora più speciale' : 'Completa la tua esperienza', 'en' => $type === 'upsell' ? 'Make it even more special' : 'Complete your experience', 'de' => $type === 'upsell' ? 'Mach es noch besonderer' : 'Vervollständige dein Erlebnis', 'gr' => $type === 'upsell' ? 'Κάντε το ακόμα πιο ξεχωριστό' : 'Ολοκληρώστε την εμπειρία σας'];
            if ($this->translationsOnly) {
                $recommendation = DigitalMenuProductRecommendation::query()
                    ->where('product_id', $products[$source]->id)
                    ->where('recommended_product_id', $products[$target]->id)
                    ->where('type', $type)
                    ->first();
                if ($recommendation) {
                    $recommendation->update(['message' => array_replace($recommendation->message ?? [], $message)]);
                }

                continue;
            }
            DigitalMenuProductRecommendation::updateOrCreate(
                ['product_id' => $products[$source]->id, 'recommended_product_id' => $products[$target]->id, 'type' => $type],
                ['message' => $message, 'placement' => $placement, 'position' => $position, 'is_active' => true],
            );
        }
    }

    /** @param array<string, DigitalMenuProduct> $products */
    private function seedMenus(array $products): void
    {
        $menus = [
            ['slug' => 'menu-bar', 'name' => ['it' => 'Menu Bar', 'en' => 'Beach Bar Menu', 'de' => 'Strandbar-Menü', 'gr' => 'Μενού Beach Bar'], 'description' => ['it' => 'Caffetteria, aperitivi e sapori pugliesi da gustare in riva al mare.', 'en' => 'Coffee, aperitifs and Apulian flavours to enjoy by the sea.', 'de' => 'Kaffee, Aperitifs und apulische Aromen direkt am Meer.', 'gr' => 'Καφές, απεριτίφ και γεύσεις της Απουλίας δίπλα στη θάλασσα.'], 'position' => 1, 'service_charge' => 0, 'theme' => ['primary' => '#0e7490', 'style' => 'coastal'], 'categories' => [
                [['it' => 'Caffetteria', 'en' => 'Coffee', 'de' => 'Kaffee', 'gr' => 'Καφέδες'], ['espresso', 'cappuccino', 'orange_juice']],
                [['it' => 'Aperitivi e cocktail', 'en' => 'Aperitifs and cocktails', 'de' => 'Aperitifs und Cocktails', 'gr' => 'Απεριτίφ και κοκτέιλ'], ['spritz', 'gin_tonic']],
                [['it' => 'Birre e vini', 'en' => 'Beer and wine', 'de' => 'Bier und Wein', 'gr' => 'Μπύρες και κρασιά'], ['beer', 'verdeca']],
                [['it' => 'Snack e dolci', 'en' => 'Snacks and sweets', 'de' => 'Snacks und Süßes', 'gr' => 'Σνακ και γλυκά'], ['focaccia', 'frisella', 'pasticciotto', 'gelato']],
            ]],
            ['slug' => 'menu-ristorante-pizzeria', 'name' => ['it' => 'Menu Ristorante Pizzeria', 'en' => 'Restaurant and Pizzeria Menu', 'de' => 'Restaurant- und Pizzeria-Menü', 'gr' => 'Μενού Εστιατορίου και Πιτσαρίας'], 'description' => ['it' => 'Cucina mediterranea, pescato locale e pizza con ingredienti di Puglia.', 'en' => 'Mediterranean cuisine, local catch and pizza with Apulian ingredients.', 'de' => 'Mediterrane Küche, lokaler Fang und Pizza mit Zutaten aus Apulien.', 'gr' => 'Μεσογειακή κουζίνα, τοπικά ψάρια και πίτσα με υλικά από την Απουλία.'], 'position' => 2, 'service_charge' => 2.50, 'theme' => ['primary' => '#0f766e', 'style' => 'editorial'], 'categories' => [
                [['it' => 'Antipasti', 'en' => 'Starters', 'de' => 'Vorspeisen', 'gr' => 'Ορεκτικά'], ['frisella', 'burrata', 'mussels', 'focaccia']],
                [['it' => 'Primi piatti', 'en' => 'First courses', 'de' => 'Erste Gänge', 'gr' => 'Πρώτα πιάτα'], ['orecchiette', 'seafood_pasta', 'clams_pasta']],
                [['it' => 'Secondi di mare', 'en' => 'Seafood mains', 'de' => 'Hauptgerichte aus dem Meer', 'gr' => 'Κυρίως πιάτα θαλασσινών'], ['octopus', 'catch', 'fritto']],
                [['it' => 'Pizze', 'en' => 'Pizzas', 'de' => 'Pizzen', 'gr' => 'Πίτσες'], ['margherita', 'pugliese_pizza']],
                [['it' => 'Contorni', 'en' => 'Sides', 'de' => 'Beilagen', 'gr' => 'Συνοδευτικά'], ['salad']],
                [['it' => 'Dolci', 'en' => 'Desserts', 'de' => 'Desserts', 'gr' => 'Επιδόρπια'], ['tiramisu', 'pasticciotto', 'gelato']],
                [['it' => 'Da bere', 'en' => 'Drinks', 'de' => 'Getränke', 'gr' => 'Ποτά'], ['verdeca', 'beer', 'spritz']],
            ]],
            ['slug' => 'menu-piatti-del-giorno', 'name' => ['it' => 'Menu Piatti del Giorno', 'en' => 'Daily Specials', 'de' => 'Tagesgerichte', 'gr' => 'Πιάτα Ημέρας'], 'description' => ['it' => 'Le proposte dello chef secondo il pescato e i prodotti freschi del mercato.', 'en' => "The chef's daily selection based on the local catch and fresh market produce.", 'de' => 'Die tägliche Auswahl des Küchenchefs nach Fang und frischen Marktprodukten.', 'gr' => 'Οι καθημερινές προτάσεις του σεφ με βάση τα τοπικά ψάρια και τα φρέσκα προϊόντα της αγοράς.'], 'position' => 3, 'service_charge' => 2.50, 'theme' => ['primary' => '#0369a1', 'style' => 'daily'], 'categories' => [
                [['it' => 'Per iniziare', 'en' => 'To start', 'de' => 'Zum Start', 'gr' => 'Για αρχή'], ['burrata', 'mussels']],
                [['it' => 'Primo del giorno', 'en' => 'Daily pasta', 'de' => 'Tagespasta', 'gr' => 'Ζυμαρικά ημέρας'], ['clams_pasta', 'orecchiette']],
                [['it' => 'Dal mare oggi', 'en' => "Today's catch", 'de' => 'Fang des Tages', 'gr' => 'Σημερινό ψάρι'], ['catch', 'octopus', 'fritto']],
                [['it' => 'Il dolce di oggi', 'en' => "Today's dessert", 'de' => 'Dessert des Tages', 'gr' => 'Το σημερινό επιδόρπιο'], ['tiramisu', 'pasticciotto']],
            ]],
        ];

        $enabledLanguages = array_values(array_intersect(
            array_keys(app(CustomerLanguageService::class)->enabled()),
            ['it', 'en', 'de', 'gr'],
        ));

        foreach ($menus as $menuData) {
            $categoryDefinitions = $menuData['categories'];
            unset($menuData['categories']);
            if ($this->translationsOnly) {
                $menu = DigitalMenu::query()
                    ->where('slug', $menuData['slug'])
                    ->orWhere('name->it', $menuData['name']['it'])
                    ->first();
                if (! $menu) {
                    continue;
                }
                $menu->update([
                    'name' => array_replace($menu->name ?? [], $menuData['name']),
                    'description' => array_replace($menu->description ?? [], $menuData['description']),
                    'disclaimer' => array_replace($menu->disclaimer ?? [], ['it' => 'Per allergie o intolleranze rivolgiti al personale.', 'en' => 'Please inform our staff about allergies or intolerances.', 'de' => 'Bitte informieren Sie unser Personal über Allergien oder Unverträglichkeiten.', 'gr' => 'Για αλλεργίες ή δυσανεξίες, ενημερώστε το προσωπικό μας.']),
                    'enabled_languages' => $enabledLanguages,
                ]);
                foreach ($categoryDefinitions as [$name, $productKeys]) {
                    $category = $menu->categories()->where('name->it', $name['it'])->first();
                    if (! $category) {
                        continue;
                    }
                    $category->update(['name' => array_replace($category->name ?? [], $name)]);
                    $firstProduct = $products[$productKeys[0]];
                    if ($category->products()->whereKey($firstProduct->id)->exists()) {
                        $badge = $category->products()->whereKey($firstProduct->id)->first()->pivot->badge;
                        $badge = is_array($badge) ? $badge : json_decode($badge ?? '[]', true);
                        $category->products()->updateExistingPivot($firstProduct->id, ['badge' => json_encode(array_replace($badge ?: [], ['it' => 'Consigliato', 'en' => 'Recommended', 'de' => 'Empfohlen', 'gr' => 'Προτεινόμενο']))]);
                    }
                }

                continue;
            }
            $menu = DigitalMenu::query()
                ->where('slug', $menuData['slug'])
                ->orWhere('name->it', $menuData['name']['it'])
                ->first() ?? new DigitalMenu;
            $menu->fill($menuData + ['disclaimer' => ['it' => 'Per allergie o intolleranze rivolgiti al personale.', 'en' => 'Please inform our staff about allergies or intolerances.', 'de' => 'Bitte informieren Sie unser Personal über Allergien oder Unverträglichkeiten.', 'gr' => 'Για αλλεργίες ή δυσανεξίες, ενημερώστε το προσωπικό μας.'], 'enabled_languages' => $enabledLanguages, 'is_published' => true, 'is_visible' => true])->save();

            foreach ($categoryDefinitions as $position => [$name, $productKeys]) {
                $category = DigitalMenuCategory::updateOrCreate(
                    ['digital_menu_id' => $menu->id, 'position' => $position],
                    ['name' => $name, 'description' => null, 'is_enabled' => true],
                );
                $category->products()->sync(collect($productKeys)->mapWithKeys(fn (string $key, int $productPosition) => [$products[$key]->id => ['menu_price' => null, 'badge' => $productPosition === 0 ? json_encode(['it' => 'Consigliato', 'en' => 'Recommended', 'de' => 'Empfohlen', 'gr' => 'Προτεινόμενο']) : null, 'position' => $productPosition, 'is_visible' => true]])->all());
            }
        }
    }
}
