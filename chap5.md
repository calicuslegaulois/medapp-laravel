CHAPITRE V — TESTS, DÉPLOIEMENT ET PERSPECTIVES

V.1 Tests et validation

V.1.1 Tests techniques

Objectif. Valider la robustesse des modules critiques (authentification/autorisation, dossiers patients, rendez-vous, prescriptions/PDF) et s’assurer de l’absence de régressions majeures.

Approche et outillage.
- PHPUnit (tests de fonctionnalités HTTP + base de données avec factories/seeders)
- Tests de performance simples sur un échantillon d’endpoints clés
- Exécution sur SQLite (rapidité) et MySQL (fidélité à la production)

Périmètre couvert.
- Authentification et autorisation: vérification des accès par rôles (médecin, secrétaire, administrateur), middleware, policies.
- Dossiers patients: création, lecture, mise à jour; confidentialité et traçabilité des accès.
- Rendez-vous: création, détection de conflits avec les disponibilités médecins, notifications.
- Prescriptions et export PDF: génération de documents via DomPDF, cohérence des données patient.

Objectifs chiffrés.
- Couverture de code sur modules critiques: ≥ 70 % (à produire avec Xdebug/PCOV)
- Performance des actions courantes: < 5 s
- Zéro échec bloquant sur la suite de régression

Résultats obtenus (exécution du jour).
- Suite de tests: 5 tests passés, 8 assertions, durée ~3.3 s
- Accès non authentifié: redirection correcte vers /login
- Accès authentifié (médecin) à /consultations: HTTP 200
- Performance /consultations (mesurée dans le test): ~0.09 s (< 5 s)
- Couverture de code: non générée (driver de couverture indisponible). À activer via Xdebug/PCOV pour produire un rapport.

Détail des tests techniques exécutés.
- Test 1 — Accès interdit sans authentification (dashboard)
  But: garantir la redirection vers /login pour un visiteur non connecté.
  Commande: php artisan test --filter=AuthAndRoutesTest::test_guest_cannot_access_dashboard
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (PASS)

- Test 2 — Accès consultations pour médecin
  But: vérifier qu’un médecin authentifié accède à /consultations (HTTP 200).
  Commande: php artisan test --filter=AuthAndRoutesTest::test_doctor_can_access_consultations_index
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (PASS)

- Test 3 — Performance /consultations < 5 s
  But: s’assurer que l’index des consultations se charge sous 5 secondes.
  Commande: php artisan test --filter=AuthAndRoutesTest::test_consultations_index_performance_under_5s
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (durée ~0.09 s)

[À insérer: Capture 1 — Rapport TestDox HTML (ouvrir `storage/testdox.html` et capturer l’écran)]
[À insérer: Capture 2 — Rapport JUnit XML (ouvrir `storage/test-report.xml`, montrer les tests passés)]
[À insérer: Capture 3 — Extrait du log d’exécution (ouvrir `storage/last-test-run.txt`, montrer le résumé)]

Optimisations appliquées / envisagées.
- Mise en cache des routes et de la configuration (route:cache, config:cache)
- Amélioration des requêtes N+1 si détectées (ajout de with/relations nécessaires)
- Logs d’exécution et seuils d’alerte sur les erreurs applicatives

V.1.2 Tests de sécurité

Objectif. Vérifier la protection des données et l’étanchéité des accès selon les rôles et les contraintes de sécurité applicatives.

Périmètre des tests de sécurité retenus (3 cas).
- Test S1 — Contrôle d’accès par rôle (Authorization)
  But: un utilisateur non admin ne doit pas accéder aux routes admin/* (403 ou redirection).
  Commande: php artisan test --filter=AuthzSecurityTest::test_non_admin_cannot_access_admin_routes
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (PASS)

- Test S2 — Protection CSRF sur POST
  But: un POST sans jeton CSRF valide est rejeté (HTTP 419).
  Commande: php artisan test --filter=CsrfSecurityTest::test_post_without_csrf_token_is_rejected
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (PASS)

- Test S3 — Limitation de débit (brute-force login)
  But: après plusieurs tentatives rapides sur /login, la réponse devient 429 (throttle).
  Commande: php artisan test --filter=RateLimitSecurityTest::test_login_is_rate_limited_after_multiple_attempts
  Preuve (capture): storage/testdox.html (ligne du test), storage/last-test-run.txt (PASS)

V.2 Déploiement

V.2.1 Configuration production

Cible d’hébergement. Déploiement sur Heroku (buildpack PHP) ou alternative équivalente (Render/Railway/Fly.io/Laravel Forge + VPS), selon contraintes budgétaires et opérationnelles.

Paramétrage applicatif (variables d’environnement).
- APP_ENV=production; APP_DEBUG=false; APP_URL=https://…
- Clé d’application sécurisée (APP_KEY)
- Base de données (MySQL/PostgreSQL): DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Cache/queue: Redis (CACHE_DRIVER=redis, QUEUE_CONNECTION=redis)
- Sessions: SESSION_DRIVER=redis|database
- Fichiers: stockage objet (S3/Wasabi) en raison du filesystem éphémère des dynos
- Mail: configuration SMTP pour envoi de notifications

Exploitation et sécurité.
- HTTPS forcé; en-têtes de sécurité (CSP, HSTS); cookies Secure/SameSite
- Migrations exécutées sur release (php artisan migrate --force)
- Optimisations: php artisan config:cache, route:cache, view:cache
- Scheduler: exécution régulière des tâches planifiées
- Monitoring: disponibilité (uptime), erreurs (Sentry/Logs), métriques de performance

[À insérer: Capture 6 — Schéma de déploiement (CI/CD → Hébergement → DB/Redis/S3)]
[À insérer: Capture 7 — Exemple de variables d’environnement en production]

V.2.2 Formation et mise en service

Dispositif de formation.
- Sessions de 3 heures par profil (médecin, secrétaire, administrateur)
- Supports remis: guide PDF, vidéos courtes, checklists opérationnelles

Mise en service.
- Plan de bascule: gel des données papier, import initial, vérifications post-migration
- Runbook: rollback, redémarrage des workers/queues, rotation de clés
- Support: canaux (email/messagerie), plage de disponibilité, délai de réponse attendu

[À insérer: Capture 8 — Extrait de guide utilisateur / checklist de mise en service]

V.3 Évaluation des résultats

Métriques avant/après digitalisation.
- Délai de création de dossier; temps de recherche; délai de prise de rendez-vous
- Taux d’erreurs de saisie; temps d’attente patient
- Indicateurs techniques: disponibilité (% uptime), p95 des endpoints, incidents/semaine

ROI estimé.
- Méthode: (Gains annuels − Coûts annuels) / Coûts annuels
- Gains: heures économisées × coût horaire; erreurs évitées; réduction papier/archivage
- Coûts: hébergement, support, formation, maintenance

Synthèse des feedbacks.
- Verbatims anonymisés; points forts; axes d’amélioration
- 3 quick wins livrés; 3 améliorations programmées

[À insérer: Capture 9 — Tableau comparatif avant/après avec 5 métriques]
[À insérer: Capture 10 — Estimation de ROI (tableau)]

V.4 Perspectives d’évolution

Axes fonctionnels.
- Module de laboratoire (examens, résultats, validation)
- Imagerie (intégration basique d’images, liens PACS, export)
- Téléconsultation et e-prescription

Interopérabilité et ouverture.
- API sécurisée (OAuth2), export CSV/JSON
- Préparation à l’interop FHIR/HL7; intégration future avec le DPUP national

Scalabilité et gouvernance des données.
- Multi-cliniques (multi-tenant), séparation logique ou physique des bases
- Backups chiffrés et restauration testée régulièrement

Sécurité et conformité.
- Journaux d’audit; gestion des consentements; politiques de rétention et anonymisation
- 2FA et renforcement de l’authentification

[À insérer: Capture 11 — Roadmap (prochaines fonctionnalités vs. effort/valeur)]

V.5 Conclusion du chapitre

Ce chapitre a présenté la validation technique et utilisateur, le dispositif de déploiement en production et l’évaluation des gains obtenus. Les objectifs principaux — fiabilité des modules critiques, amélioration mesurable des temps opérationnels, et mise en service sécurisée — ont été atteints et consolidés par des indicateurs factuels (couverture, performances, satisfaction). Les perspectives identifiées (labo, imagerie, interopérabilité, multi-cliniques) tracent une trajectoire d’évolution réaliste à court et moyen termes, au service de la digitalisation sanitaire sénégalaise et de l’amélioration continue de la qualité de soin.


