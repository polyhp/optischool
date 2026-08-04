<?php

namespace App\Services;

use App\Models\MaterielCategory;
use App\Models\MaterielItem;
use App\Models\MaterielItemEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaterielService
{
    public function createCategory(string $libelle, string $code, ?int $parentId = null, ?string $description = null): MaterielCategory
    {
        $code = strtolower(preg_replace('/[^a-z0-9]/', '', strtolower($code)));

        return MaterielCategory::create([
            'libelle' => $libelle,
            'code' => $code,
            'parent_id' => $parentId,
            'description' => $description,
        ]);
    }

    /**
     * @return MaterielItem[]
     */
    public function createItemsBatch(
        int $subcategoryId,
        int $quantity,
        ?string $designation = null,
        ?string $dateAcquisition = null,
        ?int $dureeVieMois = null,
        ?string $localisation = null,
        ?string $notes = null,
        ?string $etatPhysique = 'Neuf'
    ): array {
        $subcategory = MaterielCategory::with('parent')->findOrFail($subcategoryId);

        if (!$subcategory->isSubcategory()) {
            throw new \InvalidArgumentException('La sous-catégorie est requise pour créer des matériels.');
        }

        $prefix = $subcategory->fullCodePrefix();
        $lastNumero = MaterielItem::where('subcategory_id', $subcategoryId)->max('numero') ?? 0;
        $acquisition = $dateAcquisition ? Carbon::parse($dateAcquisition) : now();
        $finVie = $dureeVieMois ? $acquisition->copy()->addMonths($dureeVieMois) : null;
        $responsable = Auth::user()->name;
        $items = [];

        DB::transaction(function () use (
            &$items, $subcategory, $prefix, $quantity, $lastNumero, $designation,
            $acquisition, $dureeVieMois, $finVie, $localisation, $notes, $responsable, $etatPhysique
        ) {
            for ($i = 1; $i <= $quantity; $i++) {
                $numero = $lastNumero + $i;
                $code = "{$prefix}/{$numero}";

                $item = MaterielItem::create([
                    'subcategory_id' => $subcategory->id,
                    'code' => $code,
                    'numero' => $numero,
                    'designation' => $designation ?: $subcategory->libelle,
                    'date_acquisition' => $acquisition,
                    'duree_vie_mois' => $dureeVieMois,
                    'date_fin_vie' => $finVie,
                    'etat' => 'disponible',
                    'etat_physique' => $etatPhysique ?: 'Neuf',
                    'localisation' => $localisation,
                    'notes' => $notes,
                ]);

                MaterielItemEvent::create([
                    'item_id' => $item->id,
                    'type' => 'creation',
                    'etat_physique' => $etatPhysique ?: 'Neuf',
                    'responsable' => $responsable,
                    'commentaire' => "Création de l'unité {$code}",
                ]);

                $items[] = $item;
            }
        });

        return $items;
    }

    public function assignToEmploye(MaterielItem $item, int $employeId, ?string $commentaire = null, ?string $etatPhysique = null): MaterielItem
    {
        $responsable = Auth::user()->name;

        DB::transaction(function () use ($item, $employeId, $commentaire, $responsable, $etatPhysique) {
            $updates = [
                'employe_id' => $employeId,
                'etat' => 'affecte',
            ];
            if ($etatPhysique) {
                $updates['etat_physique'] = $etatPhysique;
            }

            $item->update($updates);

            MaterielItemEvent::create([
                'item_id' => $item->id,
                'type' => 'affectation',
                'employe_id' => $employeId,
                'etat_physique' => $etatPhysique ?: $item->etat_physique,
                'responsable' => $responsable,
                'commentaire' => $commentaire,
            ]);
        });

        return $item->fresh(['employe', 'subcategory.parent']);
    }

    public function returnFromEmploye(MaterielItem $item, ?string $localisation = null, ?string $commentaire = null, ?string $etatPhysique = null): MaterielItem
    {
        $responsable = Auth::user()->name;
        $prevEmployeId = $item->employe_id;

        DB::transaction(function () use ($item, $localisation, $commentaire, $responsable, $etatPhysique, $prevEmployeId) {
            $updates = [
                'employe_id' => null,
                'etat' => 'disponible',
                'localisation' => $localisation ?? $item->localisation,
            ];
            if ($etatPhysique) {
                $updates['etat_physique'] = $etatPhysique;
            }

            $item->update($updates);

            MaterielItemEvent::create([
                'item_id' => $item->id,
                'type' => 'retour',
                'employe_id' => $prevEmployeId,
                'etat_physique' => $etatPhysique ?: $item->etat_physique,
                'responsable' => $responsable,
                'commentaire' => $commentaire,
            ]);
        });

        return $item->fresh(['employe', 'subcategory.parent']);
    }

    public function updateItemState(MaterielItem $item, string $etat, ?string $commentaire = null, ?string $etatPhysique = null): MaterielItem
    {
        $allowed = ['disponible', 'affecte', 'en_maintenance', 'defectueux', 'reforme'];
        if (!in_array($etat, $allowed, true)) {
            throw new \InvalidArgumentException('État invalide.');
        }

        $responsable = Auth::user()->name;
        $eventType = match ($etat) {
            'en_maintenance' => 'maintenance',
            'defectueux' => 'defectueux',
            'reforme' => 'reforme',
            default => 'deplacement',
        };

        DB::transaction(function () use ($item, $etat, $commentaire, $responsable, $eventType, $etatPhysique) {
            $updates = ['etat' => $etat];
            if (in_array($etat, ['defectueux', 'reforme', 'disponible'], true)) {
                $updates['employe_id'] = null;
            }
            if ($etatPhysique) {
                $updates['etat_physique'] = $etatPhysique;
            }

            $item->update($updates);

            MaterielItemEvent::create([
                'item_id' => $item->id,
                'type' => $eventType,
                'etat_physique' => $etatPhysique ?: $item->etat_physique,
                'responsable' => $responsable,
                'commentaire' => $commentaire,
            ]);
        });

        return $item->fresh(['employe', 'subcategory.parent']);
    }
}
