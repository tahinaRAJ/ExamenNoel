CREATE TRIGGER IF NOT EXISTS refus_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
     SELECT 1 FROM reservation
     WHERE id_bungalow = NEW.id_bungalow
       AND statut = 'CONFIRMEE'
       AND arrivee < NEW.depart
       AND depart > NEW.arrivee
 )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (1, 'Rabe Hery', 'hery@exemple.mg', '2027-01-16', '2027-01-18', 2, 0, 'CONFIRMEE', 240000, 8000, 72000, '2026-12-18');

INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (1, 'Rabe Hery', 'hery@exemple.mg', '2027-01-13', '2027-01-15', 2, 0, 'CONFIRMEE', 240000, 8000, 72000, '2026-12-18');
