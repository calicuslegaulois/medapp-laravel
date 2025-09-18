-- ===== CRÉATION DES COMPTES DU PERSONNEL MÉDICAL (Emails différents) =====
-- Mot de passe pour tous les comptes : 'acteur123' (hashé avec bcrypt)

-- 1. ADMINISTRATEUR
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) VALUES
('Admin', 'System', 'admin.system@medicare.com', '0123456789', '1990-01-01', 'M', 'admin', NULL, '123 Admin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW());

-- 2. MÉDECINS GÉNÉRALISTES
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) VALUES
('Dr. Jean', 'Dupont', 'dr.jean.dupont@medicare.com', '0123456790', '1985-05-15', 'M', 'doctor', 'generaliste', '456 Médecin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Sophie', 'Martin', 'dr.sophie.martin@medicare.com', '0123456791', '1988-03-20', 'F', 'doctor', 'generaliste', '789 Médecin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Pierre', 'Bernard', 'dr.pierre.bernard@medicare.com', '0123456792', '1982-07-10', 'M', 'doctor', 'generaliste', '321 Médecin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW());

-- 3. SPÉCIALISTES
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) VALUES
('Dr. Marie', 'Dubois', 'dr.marie.dubois@medicare.com', '0123456793', '1980-08-20', 'F', 'specialist', 'cardiologue', '654 Cardiologue Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Thomas', 'Leroy', 'dr.thomas.leroy@medicare.com', '0123456794', '1983-12-05', 'M', 'specialist', 'dermatologue', '987 Dermatologue Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Anne', 'Moreau', 'dr.anne.moreau@medicare.com', '0123456795', '1981-04-15', 'F', 'specialist', 'pediatre', '147 Pédiatre Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Michel', 'Petit', 'dr.michel.petit@medicare.com', '0123456796', '1979-09-30', 'M', 'specialist', 'ophtalmologue', '258 Ophtalmologue Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Catherine', 'Roux', 'dr.catherine.roux@medicare.com', '0123456797', '1984-06-25', 'F', 'specialist', 'gynecologue', '369 Gynécologue Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Laurent', 'Simon', 'dr.laurent.simon@medicare.com', '0123456798', '1980-11-12', 'M', 'specialist', 'neurologue', '741 Neurologue Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. Isabelle', 'Michel', 'dr.isabelle.michel@medicare.com', '0123456799', '1982-02-18', 'F', 'specialist', 'psychiatre', '852 Psychiatre Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Dr. François', 'Garcia', 'dr.francois.garcia@medicare.com', '0123456800', '1985-10-08', 'M', 'specialist', 'orthopediste', '963 Orthopédiste Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW());

-- 4. SECRÉTAIRES
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) VALUES
('Sophie', 'Leroy', 'secretaire.sophie.leroy@medicare.com', '0123456801', '1992-03-25', 'F', 'secretaire', NULL, '654 Secrétaire Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Marie', 'Durand', 'secretaire.marie.durand@medicare.com', '0123456802', '1990-07-14', 'F', 'secretaire', NULL, '789 Secrétaire Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Julie', 'Lefevre', 'secretaire.julie.lefevre@medicare.com', '0123456803', '1993-12-03', 'F', 'secretaire', NULL, '321 Secrétaire Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW());

-- 5. LABORANTINS
INSERT INTO users (first_name, last_name, email, phone, date_of_birth, gender, role, specialty, address, password, is_active, created_at, updated_at) VALUES
('Thomas', 'Moreau', 'labo.thomas.moreau@medicare.com', '0123456804', '1988-07-12', 'M', 'laborantin', NULL, '987 Laborantin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Nicolas', 'Girard', 'labo.nicolas.girard@medicare.com', '0123456805', '1989-05-22', 'M', 'laborantin', NULL, '147 Laborantin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW()),
('Caroline', 'Bonnet', 'labo.caroline.bonnet@medicare.com', '0123456806', '1991-01-30', 'F', 'laborantin', NULL, '258 Laborantin Street, Ville', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NOW(), NOW());

-- ===== RÉCAPITULATIF DES COMPTES CRÉÉS =====
-- Tous les comptes utilisent le mot de passe : acteur123

-- ADMINISTRATEUR :
-- admin.system@medicare.com / acteur123

-- MÉDECINS GÉNÉRALISTES :
-- dr.jean.dupont@medicare.com / acteur123
-- dr.sophie.martin@medicare.com / acteur123
-- dr.pierre.bernard@medicare.com / acteur123

-- SPÉCIALISTES :
-- dr.marie.dubois@medicare.com / acteur123 (Cardiologue)
-- dr.thomas.leroy@medicare.com / acteur123 (Dermatologue)
-- dr.anne.moreau@medicare.com / acteur123 (Pédiatre)
-- dr.michel.petit@medicare.com / acteur123 (Ophtalmologue)
-- dr.catherine.roux@medicare.com / acteur123 (Gynécologue)
-- dr.laurent.simon@medicare.com / acteur123 (Neurologue)
-- dr.isabelle.michel@medicare.com / acteur123 (Psychiatre)
-- dr.francois.garcia@medicare.com / acteur123 (Orthopédiste)

-- SECRÉTAIRES :
-- secretaire.sophie.leroy@medicare.com / acteur123
-- secretaire.marie.durand@medicare.com / acteur123
-- secretaire.julie.lefevre@medicare.com / acteur123

-- LABORANTINS :
-- labo.thomas.moreau@medicare.com / acteur123
-- labo.nicolas.girard@medicare.com / acteur123
-- labo.caroline.bonnet@medicare.com / acteur123 