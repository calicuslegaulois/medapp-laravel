# Fonctionnalité "Mes Patients" - MediCare

## Description

La fonctionnalité "Mes Patients" permet aux médecins généralistes et spécialistes de consulter la liste de tous leurs patients qui ont pris rendez-vous avec eux, ainsi que l'historique complet de chaque patient.

## Fonctionnalités

### 1. Liste des Patients (`/my-patients`)
- **Accès** : Médecins généralistes et spécialistes uniquement
- **Fonctionnalités** :
  - Affichage de tous les patients ayant pris rendez-vous avec le médecin
  - Statistiques par patient (nombre de rendez-vous, consultations)
  - Interface moderne avec cartes pour chaque patient
  - Navigation vers les détails de chaque patient

### 2. Détails d'un Patient (`/my-patients/{patientId}`)
- **Fonctionnalités** :
  - Informations complètes du patient
  - Statistiques détaillées (total rendez-vous, consultations, examens, prescriptions)
  - Historique chronologique de tous les rendez-vous
  - Pour chaque rendez-vous :
    - Date et heure
    - Type de rendez-vous
    - Statut
    - Consultation associée (si existante)
    - Examens prescrits
    - Prescriptions délivrées

### 3. Détails d'un Rendez-vous (`/my-patients/{patientId}/appointment/{appointmentId}`)
- **Fonctionnalités** :
  - Informations complètes du rendez-vous
  - Détails de la consultation (symptômes, diagnostic, traitement)
  - Liste des examens prescrits avec statuts
  - Liste des prescriptions avec médicaments détaillés

## Structure Technique

### Contrôleur
- **Fichier** : `app/Http/Controllers/MyPatientsController.php`
- **Méthodes** :
  - `index()` : Liste des patients
  - `show($patientId)` : Détails d'un patient
  - `appointmentDetails($patientId, $appointmentId)` : Détails d'un rendez-vous

### Vues
- **Fichier** : `resources/views/my-patients/`
  - `index.blade.php` : Liste des patients
  - `show.blade.php` : Détails d'un patient
  - `appointment-details.blade.php` : Détails d'un rendez-vous

### Routes
```php
Route::get('/my-patients', [MyPatientsController::class, 'index'])->name('my-patients.index');
Route::get('/my-patients/{patientId}', [MyPatientsController::class, 'show'])->name('my-patients.show');
Route::get('/my-patients/{patientId}/appointment/{appointmentId}', [MyPatientsController::class, 'appointmentDetails'])->name('my-patients.appointment-details');
```

## Sécurité

- **Accès restreint** : Seuls les médecins et spécialistes peuvent accéder
- **Vérification des permissions** : Chaque méthode vérifie que l'utilisateur est un professionnel médical
- **Isolation des données** : Chaque médecin ne voit que ses propres patients

## Interface Utilisateur

### Design
- Interface moderne et responsive
- Couleurs adaptées selon le rôle (vert pour généralistes, violet pour spécialistes)
- Cartes interactives avec effets de survol
- Navigation intuitive entre les pages

### Fonctionnalités UI
- Statistiques visuelles
- Statuts colorés pour les rendez-vous et examens
- Navigation breadcrumb
- Boutons d'action contextuels

## Utilisation

1. **Accès** : Depuis le dashboard du médecin/spécialiste, cliquer sur "Mes Patients"
2. **Navigation** : 
   - Liste des patients → Détails d'un patient → Détails d'un rendez-vous
   - Boutons de retour à chaque niveau
3. **Consultation** : Toutes les informations sont organisées chronologiquement

## Données Affichées

### Pour chaque patient :
- Nom et prénom
- Email et téléphone
- Date de naissance
- Statistiques globales

### Pour chaque rendez-vous :
- Date et heure
- Type (général, spécialiste, urgence)
- Statut (en attente, approuvé, terminé, annulé)
- Raison du rendez-vous
- Consultation associée

### Pour chaque consultation :
- Symptômes
- Diagnostic
- Plan de traitement
- Notes médicales
- Examens prescrits
- Prescriptions délivrées

### Pour chaque examen :
- Type d'examen
- Description
- Statut (en attente, en cours, terminé)
- Résultats (si terminé)
- Dates de prescription et réalisation

### Pour chaque prescription :
- Date de prescription
- Diagnostic
- Notes
- Liste des médicaments avec posologie

## Maintenance

- Les données sont automatiquement mises à jour
- Pas de cache spécifique à gérer
- Les relations Eloquent assurent la cohérence des données
- Interface responsive pour tous les appareils 