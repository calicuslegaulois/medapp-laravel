-- ===== CRÉATION DES SPÉCIALISTES MÉDICAUX =====
-- Mot de passe pour tous les comptes : 'acteur123' (hashé avec bcrypt)

-- 1. CARDIOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Jean', 'Martin', 'cardiologue@medicare.com', '0123456789', '1980-01-01', 'M', 'specialist', 'cardiologue', '123 Rue du Cardiologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 2. PÉDIATRE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Marie', 'Dubois', 'pediatre@medicare.com', '0123456790', '1982-03-15', 'F', 'specialist', 'pediatre', '456 Rue du Pédiatre, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 3. DERMATOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Pierre', 'Leroy', 'dermatologue@medicare.com', '0123456791', '1978-07-22', 'M', 'specialist', 'dermatologue', '789 Rue du Dermatologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 4. GYNÉCOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Sophie', 'Moreau', 'gynecologue@medicare.com', '0123456792', '1985-11-08', 'F', 'specialist', 'gynecologue', '321 Rue du Gynécologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 5. OPHTALMOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Thomas', 'Garcia', 'ophtalmologue@medicare.com', '0123456793', '1981-04-12', 'M', 'specialist', 'ophtalmologue', '654 Rue de l\'Ophtalmologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 6. PSYCHIATRE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Claire', 'Roux', 'psychiatre@medicare.com', '0123456794', '1983-09-25', 'F', 'specialist', 'psychiatre', '987 Rue du Psychiatre, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 7. DENTISTE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Marc', 'Simon', 'dentiste@medicare.com', '0123456795', '1980-12-03', 'M', 'specialist', 'dentiste', '147 Rue du Dentiste, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 8. NEUROLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Anne', 'Michel', 'neurologue@medicare.com', '0123456796', '1979-06-18', 'F', 'specialist', 'neurologue', '258 Rue du Neurologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 9. ORTHOPÉDISTE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Paul', 'Lefevre', 'orthopediste@medicare.com', '0123456797', '1984-02-28', 'M', 'specialist', 'orthopediste', '369 Rue de l\'Orthopédiste, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 10. ENDOCRINOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Julie', 'Girard', 'endocrinologue@medicare.com', '0123456798', '1982-08-14', 'F', 'specialist', 'endocrinologue', '741 Rue de l\'Endocrinologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 11. UROLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Michel', 'Rousseau', 'urologue@medicare.com', '0123456799', '1981-05-30', 'M', 'specialist', 'urologue', '852 Rue de l\'Urologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 12. NÉPHROLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Isabelle', 'Blanc', 'nephrologue@medicare.com', '0123456800', '1983-10-07', 'F', 'specialist', 'nephrologue', '963 Rue du Néphrologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 13. HÉPATO-GASTRO-ENTÉROLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. François', 'Henry', 'hepato_gastro@medicare.com', '0123456801', '1980-03-20', 'M', 'specialist', 'hepato_gastro', '159 Rue de l\'Hépato-Gastro, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 14. RHUMATOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Véronique', 'Garnier', 'rhumatologue@medicare.com', '0123456802', '1982-12-05', 'F', 'specialist', 'rhumatologue', '357 Rue du Rhumatologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 15. OTO-RHINO-LARYNGOLOGISTE (ORL)
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Nicolas', 'Faure', 'orl@medicare.com', '0123456803', '1981-07-16', 'M', 'specialist', 'orl', '486 Rue de l\'ORL, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 16. ONCOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Caroline', 'Mercier', 'oncologue@medicare.com', '0123456804', '1984-01-11', 'F', 'specialist', 'oncologue', '753 Rue de l\'Oncologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 17. CHIRURGIEN
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Laurent', 'Boyer', 'chirurgien@medicare.com', '0123456805', '1979-11-23', 'M', 'specialist', 'chirurgien', '951 Rue du Chirurgien, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 18. ANESTHÉSISTE-RÉANIMATEUR
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Nathalie', 'Chevalier', 'anesthesiste@medicare.com', '0123456806', '1983-04-09', 'F', 'specialist', 'anesthesiste', '264 Rue de l\'Anesthésiste, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 19. ALLERGOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Philippe', 'Denis', 'allergologue@medicare.com', '0123456807', '1980-08-31', 'M', 'specialist', 'allergologue', '837 Rue de l\'Allergologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 20. INFECTIOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Céline', 'Lemaire', 'infectiologue@medicare.com', '0123456808', '1982-06-13', 'F', 'specialist', 'infectiologue', '528 Rue de l\'Infectiologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- 21. PNEUMOLOGUE
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) 
VALUES ('Dr. Emmanuel', 'Gautier', 'pneumologue@medicare.com', '0123456809', '1981-09-27', 'M', 'specialist', 'pneumologue', '639 Rue du Pneumologue, Ville', '$2y$12$KIule1296UWQA6bg9Z4iquBZ8ImNZui/AK4vCB/rHb6wSxz2Iel22', 1, NOW(), NOW());

-- ===== FIN DE LA CRÉATION DES SPÉCIALISTES =====
-- Tous les comptes utilisent le mot de passe : 'acteur123' 