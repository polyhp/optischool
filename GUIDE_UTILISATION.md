# 📖 GUIDE D'UTILISATION - NOUVELLES FONCTIONNALITÉS

## 1. BULLETINS AMÉLIORÉS 📄

### Accès:
- Menu principal → **Administration** → **Bulletin**

### Fonctionnalités:
1. **Sélectionner la classe** pour générer les bulletins
2. **Consulter le palmarès** avec classement des élèves
3. **QR Code**: chaque bulletin contient un QR code scanner en haut à droite
4. **Télécharger PDF**: bouton pour télécharger le bulletin
5. **Envoyer par email**: envoie le bulletin aux parents (si paiement à jour)

### Points clés:
- 🎓 Logo de l'école affiché avec l'icône
- 📊 Rang et moyenne générale visibles
- 🔒 QR Code sécurisé pour accès direct
- ✅ Style professionnel imprimable

---

## 2. GESTION DES EMPLOYÉS & SALAIRES 💼

### Accès Employés:
- Menu principal → **Administration** → **Employés**

### Fonctionnalités:
1. **Créer un nouvel employé**:
   - Nom et Prénom
   - Type/Rôle (Enseignant, Admin, etc.)
   - Email pour l'invitation

2. **Voir la liste**:
   - Affichage du salaire mensuels en badge
   - Statut de l'utilisateur (Actif/Invité)
   - Contact et rôle

### Accès Salaires:
- Menu principal → **Administration** → **Salaire**

### Fonctionnalités:
1. **Définir un salaire**:
   - Sélectionner l'employé
   - Entrer le montant mensuel (FCFA)
   - Enregistrer

2. **Marquer un paiement**:
   - Sélectionner l'employé
   - Sélectionner mois/année
   - Cocher "Payé" ou "Impayé"
   - Enregistrer

3. **Historique**:
   - Tableau de tous les paiements
   - Statut (vert=Payé, rouge=Impayé)
   - Responsable et date enregistrées

### Exemple:
```
Janvier 2026 - Jean ANAGO (Enseignant)
Salaire: 150 000 F
Statut: ✅ Payé

Février 2026 - Jean ANAGO
Salaire: 150 000 F
Statut: ❌ Impayé
```

---

## 3. GESTION DES STOCKS 📦

### Accès:
- Menu principal → **STOCK** → **Matériel**

### PARTIE 1: AJOUTER UN MATÉRIEL

1. **Formulaire "Ajouter un Matériel"** (à gauche):
   - **Désignation**: Ex: "Ordinateur portable DELL"
   - **Catégorie**: Ex: "Informatique"
   - **Quantité**: Nombre d'unités
   - **Localisation**: Ex: "Salle informatique A"
   - **État**: En service ✓ ou Défectueux ✗
   - Cliquer **"Ajouter"**

### PARTIE 2: ENREGISTRER UN MOUVEMENT

1. **Formulaire "Enregistrer un Mouvement"** (à gauche):
   - **Matériel**: Sélectionner dans la liste
   - **Type de mouvement**:
     - 📥 **Entrée en stock**: Ajouter des matériels
     - ↔️ **Matériel déplacé**: Transférer à un autre endroit/personne
     - ⚠️ **Défectueux**: Signaler comme non fonctionnel
   - **Quantité**: Nombre d'unités (pour transfert/entrée)
   - **Responsable**: Nom de la personne (pré-rempli)
   - **Destinataire**: Qui reçoit le matériel (Ex: "Salle 102", "Enseignant B")
   - **Commentaire**: Notes optionnelles
   - Cliquer **"Enregistrer"**

### PARTIE 3: CONSULTER L'INVENTAIRE

**Tableau "Inventaire du Stock"** (à droite):
- Voir tous les matériels
- Vérifier quantités en stock
- Vérifier l'état (En service/Défectueux)
- Localisation actuelle

### PARTIE 4: HISTORIQUE DES MOUVEMENTS

**Tableau "Derniers Mouvements"** (en bas à droite):
- Liste des 30 derniers mouvements
- Traçabilité complète:
  - Quel matériel?
  - Quel type de mouvement?
  - Quantité?
  - Qui a effectué le mouvement?
  - Qui l'a reçu?
  - Quand?

### Exemples d'utilisation:

#### ✅ Entrée en stock:
```
Matériel: Chaises de classe
Type: Entrée en stock
Quantité: 20
Responsable: Directeur
Commentaire: Achat neuf pour la salle 203
```

#### ✅ Transfert/Déplacement:
```
Matériel: Ordinateur portable
Type: Matériel déplacé
Quantité: 1
Responsable: Responsable Informatique
Destinataire: Enseignant Jean ANAGO
Commentaire: Assigné pour TP informatique
```

#### ✅ Signaler défectueux:
```
Matériel: Projecteur
Type: Défectueux
Responsable: Enseignant
Destinataire: Magasin réparation
Commentaire: Ne s'allume plus, à faire réparer
```

---

## 4. TRAÇABILITÉ COMPLÈTE 🔍

### Qui peut consulter quoi?

**Liste des matériels**:
- ✅ Superviseur de stock
- ✅ Directeur
- ✅ Admin

**Historique des mouvements**:
- Voir QUI a pris le matériel
- Voir QUAND
- Voir POUR QUI/POUR QUOI
- Voir les COMMENTAIRES

### Audit trail (Piste d'audit):
Chaque action est enregistrée avec:
- 👤 Responsable (Nom de l'utilisateur)
- 📅 Date et heure
- 📝 Type de mouvement
- 🔢 Quantité

---

## 5. CONSEILS & BONNES PRATIQUES ✨

### Pour les bulletins:
- 📲 Encouragez les parents à scanner le QR code
- 🖨️ Vérifiez l'aperçu avant impression
- ✅ Vérifiez que la scolarité est payée avant le téléchargement

### Pour les salaires:
- 📊 Mettez à jour le statut de paiement chaque mois
- 👥 Vérifiez l'historique avant paiement
- 📧 Gardez trace du responsable du paiement

### Pour le stock:
- 📝 Soyez précis dans les descriptions
- 🏢 Notez bien les localisations
- 👤 Mentionnez toujours le destinataire
- 💬 Ajoutez des commentaires utiles
- 🔄 Mettez à jour l'état du matériel régulièrement

---

## 6. DÉPANNAGE 🛠️

### Le bulletin ne s'affiche pas?
- ✅ Vérifier que la classe est sélectionnée
- ✅ Vérifier qu'il y a des notes entrées
- ✅ Vérifier que les évaluations sont définies

### Le QR code ne fonctionne pas?
- ✅ Utiliser une bonne application QR code
- ✅ S'assurer que le bulletin est téléchargeable
- ✅ Vérifier la connexion internet

### Le matériel ne se transfère pas?
- ✅ Vérifier que la quantité ≤ quantité en stock
- ✅ Vérifier que le matériel existe
- ✅ Vérifier les droits d'accès

---

## 📞 SUPPORT

Pour toute question ou problème:
- Contactez l'administrateur système
- Vérifiez les logs de l'application
- Consultez la documentation de l'API

---

**Bonne utilisation!** 🚀
