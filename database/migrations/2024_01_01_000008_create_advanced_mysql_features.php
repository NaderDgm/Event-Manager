<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    
    public function up(): void
    {
        
        DB::statement('DROP FUNCTION IF EXISTS `fn_get_event_average_rating`');
        DB::statement('DROP FUNCTION IF EXISTS `fn_is_event_full`');
        DB::statement('DROP FUNCTION IF EXISTS `fn_count_event_participants`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_log_cancellation_action`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_log_registration_action`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_update_event_status_on_full`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_evaluation_update_recalculate`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_evaluation_update_average`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_before_registration_check_capacity`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_cancellation_decrease_count`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_registration_update_count`');
        DB::statement('DROP PROCEDURE IF EXISTS `sp_get_event_details`');
        DB::statement('DROP PROCEDURE IF EXISTS `sp_cancel_registration`');
        DB::statement('DROP PROCEDURE IF EXISTS `sp_register_user_to_event`');

        
        DB::statement('CREATE FUNCTION `fn_get_event_average_rating`(p_evenement_id BIGINT UNSIGNED) 
        RETURNS DECIMAL(3, 2)
        DETERMINISTIC
        READS SQL DATA
        BEGIN
            DECLARE v_average DECIMAL(3, 2);
            SELECT COALESCE(AVG(note), 0) INTO v_average
            FROM evaluations
            WHERE evenement_id = p_evenement_id;
            RETURN v_average;
        END');

        DB::statement('CREATE FUNCTION `fn_is_event_full`(p_evenement_id BIGINT UNSIGNED) 
        RETURNS BOOLEAN
        DETERMINISTIC
        READS SQL DATA
        BEGIN
            DECLARE v_is_full BOOLEAN;
            DECLARE v_capacity INT;
            DECLARE v_participants INT;
            SELECT capacite_max, nombre_participants 
            INTO v_capacity, v_participants
            FROM evenements
            WHERE id = p_evenement_id;
            IF v_capacity <= v_participants THEN
                SET v_is_full = TRUE;
            ELSE
                SET v_is_full = FALSE;
            END IF;
            RETURN v_is_full;
        END');

        DB::statement('CREATE FUNCTION `fn_count_event_participants`(p_evenement_id BIGINT UNSIGNED) 
        RETURNS INT
        DETERMINISTIC
        READS SQL DATA
        BEGIN
            DECLARE v_count INT;
            SELECT COUNT(*) INTO v_count
            FROM participations
            WHERE evenement_id = p_evenement_id AND statut = "inscrit";
            RETURN COALESCE(v_count, 0);
        END');

        
        DB::statement('CREATE PROCEDURE `sp_register_user_to_event`(
            IN p_utilisateur_id BIGINT UNSIGNED,
            IN p_evenement_id BIGINT UNSIGNED,
            OUT p_success BOOLEAN,
            OUT p_message VARCHAR(255)
        )
        MODIFIES SQL DATA
        BEGIN
            DECLARE v_is_already_registered BOOLEAN DEFAULT FALSE;
            DECLARE v_is_full BOOLEAN DEFAULT FALSE;
            DECLARE v_exists_event BOOLEAN DEFAULT FALSE;
            DECLARE v_exists_user BOOLEAN DEFAULT FALSE;
            
            SELECT COUNT(*) > 0 INTO v_exists_user
            FROM utilisateurs
            WHERE id = p_utilisateur_id;
            
            IF NOT v_exists_user THEN
                SET p_success = FALSE;
                SET p_message = "User does not exist";
            ELSE
                SELECT COUNT(*) > 0 INTO v_exists_event
                FROM evenements
                WHERE id = p_evenement_id;
                
                IF NOT v_exists_event THEN
                    SET p_success = FALSE;
                    SET p_message = "Event does not exist";
                ELSE
                    SELECT COUNT(*) > 0 INTO v_is_already_registered
                    FROM participations
                    WHERE utilisateur_id = p_utilisateur_id 
                    AND evenement_id = p_evenement_id
                    AND statut = "inscrit";
                    
                    IF v_is_already_registered THEN
                        SET p_success = FALSE;
                        SET p_message = "User is already registered to this event";
                    ELSE
                        SET v_is_full = fn_is_event_full(p_evenement_id);
                        
                        IF v_is_full THEN
                            SET p_success = FALSE;
                            SET p_message = "Event is full";
                        ELSE
                            INSERT INTO participations (utilisateur_id, evenement_id, date_inscription, statut)
                            VALUES (p_utilisateur_id, p_evenement_id, NOW(), "inscrit");
                            
                            SET p_success = TRUE;
                            SET p_message = "Registration successful";
                        END IF;
                    END IF;
                END IF;
            END IF;
        END');

        DB::statement('CREATE PROCEDURE `sp_cancel_registration`(
            IN p_utilisateur_id BIGINT UNSIGNED,
            IN p_evenement_id BIGINT UNSIGNED,
            OUT p_success BOOLEAN,
            OUT p_message VARCHAR(255)
        )
        MODIFIES SQL DATA
        BEGIN
            DECLARE v_registration_exists BOOLEAN DEFAULT FALSE;
            
            SELECT COUNT(*) > 0 INTO v_registration_exists
            FROM participations
            WHERE utilisateur_id = p_utilisateur_id 
            AND evenement_id = p_evenement_id
            AND statut = "inscrit";
            
            IF NOT v_registration_exists THEN
                SET p_success = FALSE;
                SET p_message = "No active registration found";
            ELSE
                UPDATE participations
                SET statut = "annule"
                WHERE utilisateur_id = p_utilisateur_id 
                AND evenement_id = p_evenement_id;
                
                SET p_success = TRUE;
                SET p_message = "Registration cancelled successfully";
            END IF;
        END');

        DB::statement('CREATE PROCEDURE `sp_get_event_details`(
            IN p_evenement_id BIGINT UNSIGNED
        )
        READS SQL DATA
        BEGIN
            SELECT 
                e.id,
                e.titre,
                e.description,
                e.date_debut,
                e.date_fin,
                e.lieu,
                e.capacite_max,
                e.nombre_participants,
                e.etat,
                e.note_moyenne,
                u.nom AS createur_nom,
                u.prenom AS createur_prenom,
                fn_count_event_participants(e.id) AS participants_actuels
            FROM evenements e
            LEFT JOIN utilisateurs u ON e.createur_id = u.id
            WHERE e.id = p_evenement_id;
        END');

        
        DB::statement('CREATE TRIGGER `trg_after_registration_update_count`
        AFTER INSERT ON participations
        FOR EACH ROW
        BEGIN
            UPDATE evenements
            SET nombre_participants = nombre_participants + 1
            WHERE id = NEW.evenement_id;
        END');

        DB::statement('CREATE TRIGGER `trg_after_cancellation_decrease_count`
        AFTER UPDATE ON participations
        FOR EACH ROW
        BEGIN
            IF OLD.statut = "inscrit" AND NEW.statut = "annule" THEN
                UPDATE evenements
                SET nombre_participants = nombre_participants - 1
                WHERE id = NEW.evenement_id;
            END IF;
        END');

        DB::statement('CREATE TRIGGER `trg_before_registration_check_capacity`
        BEFORE INSERT ON participations
        FOR EACH ROW
        BEGIN
            DECLARE v_is_full BOOLEAN;
            SET v_is_full = fn_is_event_full(NEW.evenement_id);
            IF v_is_full THEN
                SIGNAL SQLSTATE "45000"
                SET MESSAGE_TEXT = "Cannot register: Event is at full capacity";
            END IF;
        END');

        DB::statement('CREATE TRIGGER `trg_after_evaluation_update_average`
        AFTER INSERT ON evaluations
        FOR EACH ROW
        BEGIN
            DECLARE v_new_average DECIMAL(3, 2);
            SET v_new_average = fn_get_event_average_rating(NEW.evenement_id);
            UPDATE evenements
            SET note_moyenne = v_new_average
            WHERE id = NEW.evenement_id;
        END');

        DB::statement('CREATE TRIGGER `trg_after_evaluation_update_recalculate`
        AFTER UPDATE ON evaluations
        FOR EACH ROW
        BEGIN
            DECLARE v_new_average DECIMAL(3, 2);
            SET v_new_average = fn_get_event_average_rating(NEW.evenement_id);
            UPDATE evenements
            SET note_moyenne = v_new_average
            WHERE id = NEW.evenement_id;
        END');

        DB::statement('CREATE TRIGGER `trg_update_event_status_on_full`
        AFTER UPDATE ON evenements
        FOR EACH ROW
        BEGIN
            IF NEW.nombre_participants >= NEW.capacite_max AND NEW.etat = "ouvert" THEN
                UPDATE evenements
                SET etat = "complet"
                WHERE id = NEW.id;
            END IF;
        END');

        DB::statement('CREATE TRIGGER `trg_log_registration_action`
        AFTER INSERT ON participations
        FOR EACH ROW
        BEGIN
            INSERT INTO logs_actions 
            (utilisateur_id, action, table_affectee, id_enregistrement, details, date_action)
            VALUES 
            (NEW.utilisateur_id, "INSCRIPTION", "participations", NEW.id, 
             CONCAT("User registered to event ID: ", NEW.evenement_id), NOW());
        END');

        DB::statement('CREATE TRIGGER `trg_log_cancellation_action`
        AFTER UPDATE ON participations
        FOR EACH ROW
        BEGIN
            IF OLD.statut = "inscrit" AND NEW.statut = "annule" THEN
                INSERT INTO logs_actions 
                (utilisateur_id, action, table_affectee, id_enregistrement, details, date_action)
                VALUES 
                (NEW.utilisateur_id, "ANNULATION", "participations", NEW.id, 
                 CONCAT("User cancelled registration for event ID: ", NEW.evenement_id), NOW());
            END IF;
        END');
    }

    
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS `trg_log_cancellation_action`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_log_registration_action`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_update_event_status_on_full`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_evaluation_update_recalculate`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_evaluation_update_average`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_before_registration_check_capacity`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_cancellation_decrease_count`');
        DB::statement('DROP TRIGGER IF EXISTS `trg_after_registration_update_count`');
        
        DB::statement('DROP PROCEDURE IF EXISTS `sp_get_event_details`');
        DB::statement('DROP PROCEDURE IF EXISTS `sp_cancel_registration`');
        DB::statement('DROP PROCEDURE IF EXISTS `sp_register_user_to_event`');
        
        DB::statement('DROP FUNCTION IF EXISTS `fn_count_event_participants`');
        DB::statement('DROP FUNCTION IF EXISTS `fn_is_event_full`');
        DB::statement('DROP FUNCTION IF EXISTS `fn_get_event_average_rating`');
    }
};
