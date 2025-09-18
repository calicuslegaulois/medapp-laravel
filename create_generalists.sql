-- ===== CRÉATION DE 3 MÉDECINS GÉNÉRALISTES SUPPLÉMENTAIRES =====
-- Mot de passe pour tous les comptes : 'acteur123' (hashé avec bcrypt)

-- 1. MÉDECIN GÉNÉRALISTE 2
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Marie', 'Leroy', 'medecin2@medicare.com', '0123456810', '1985-03-12', 'F', 'doctor', 'generaliste', '123 Rue du Médecin Généraliste 2, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 2. MÉDECIN GÉNÉRALISTE 3
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Pierre', 'Dubois', 'medecin3@medicare.com', '0123456811', '1982-07-25', 'M', 'doctor', 'generaliste', '456 Rue du Médecin Généraliste 3, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 3. MÉDECIN GÉNÉRALISTE 4
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Sophie', 'Martin', 'medecin4@medicare.com', '0123456812', '1988-11-08', 'F', 'doctor', 'generaliste', '789 Rue du Médecin Généraliste 4, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- ===== FIN DE LA CRÉATION DES MÉDECINS GÉNÉRALISTES =====
-- Tous les comptes utilisent le mot de passe : 'acteur123' 