




DELIMITER $$
CREATE FUNCTION `fn_get_event_average_rating`(p_evenement_id BIGINT UNSIGNED) 
RETURNS DECIMAL(3, 2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_average DECIMAL(3, 2);
    
    SELECT COALESCE(AVG(note), 0) INTO v_average
    FROM evaluations
    WHERE evenement_id = p_evenement_id;
    
    RETURN v_average;
END$$
DELIMITER ;


DELIMITER $$
CREATE FUNCTION `fn_is_event_full`(p_evenement_id BIGINT UNSIGNED) 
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
END$$
DELIMITER ;


DELIMITER $$
CREATE FUNCTION `fn_count_event_participants`(p_evenement_id BIGINT UNSIGNED) 
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_count INT;
    
    SELECT COUNT(*) INTO v_count
    FROM participations
    WHERE evenement_id = p_evenement_id AND statut = 'inscrit';
    
    RETURN COALESCE(v_count, 0);
END$$
DELIMITER ;






DELIMITER $$
CREATE PROCEDURE `sp_register_user_to_event`(
    IN p_utilisateur_id BIGINT UNSIGNED,
    IN p_evenement_id BIGINT UNSIGNED,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
MODIFIES SQL DATA
BEGIN
    DECLARE v_is_already_registered BOOLEAN;
    DECLARE v_is_full BOOLEAN;
    DECLARE v_exists_event BOOLEAN;
    DECLARE v_exists_user BOOLEAN;
    
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET p_success = FALSE;
        SET p_message = 'An error occurred during registration';
    END;
    
    
    SELECT COUNT(*) > 0 INTO v_exists_user
    FROM utilisateurs
    WHERE id = p_utilisateur_id;
    
    IF NOT v_exists_user THEN
        SET p_success = FALSE;
        SET p_message = 'User does not exist';
        LEAVE sp_register_user_to_event;
    END IF;
    
    
    SELECT COUNT(*) > 0 INTO v_exists_event
    FROM evenements
    WHERE id = p_evenement_id;
    
    IF NOT v_exists_event THEN
        SET p_success = FALSE;
        SET p_message = 'Event does not exist';
        LEAVE sp_register_user_to_event;
    END IF;
    
    
    SELECT COUNT(*) > 0 INTO v_is_already_registered
    FROM participations
    WHERE utilisateur_id = p_utilisateur_id 
    AND evenement_id = p_evenement_id
    AND statut = 'inscrit';
    
    IF v_is_already_registered THEN
        SET p_success = FALSE;
        SET p_message = 'User is already registered to this event';
        LEAVE sp_register_user_to_event;
    END IF;
    
    
    SET v_is_full = fn_is_event_full(p_evenement_id);
    
    IF v_is_full THEN
        SET p_success = FALSE;
        SET p_message = 'Event is full';
        LEAVE sp_register_user_to_event;
    END IF;
    
    
    INSERT INTO participations (utilisateur_id, evenement_id, date_inscription, statut)
    VALUES (p_utilisateur_id, p_evenement_id, NOW(), 'inscrit');
    
    SET p_success = TRUE;
    SET p_message = 'Registration successful';
    
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `sp_cancel_registration`(
    IN p_utilisateur_id BIGINT UNSIGNED,
    IN p_evenement_id BIGINT UNSIGNED,
    OUT p_success BOOLEAN,
    OUT p_message VARCHAR(255)
)
MODIFIES SQL DATA
BEGIN
    DECLARE v_registration_exists BOOLEAN;
    
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET p_success = FALSE;
        SET p_message = 'An error occurred during cancellation';
    END;
    
    
    SELECT COUNT(*) > 0 INTO v_registration_exists
    FROM participations
    WHERE utilisateur_id = p_utilisateur_id 
    AND evenement_id = p_evenement_id
    AND statut = 'inscrit';
    
    IF NOT v_registration_exists THEN
        SET p_success = FALSE;
        SET p_message = 'No active registration found';
        LEAVE sp_cancel_registration;
    END IF;
    
    
    UPDATE participations
    SET statut = 'annule'
    WHERE utilisateur_id = p_utilisateur_id 
    AND evenement_id = p_evenement_id;
    
    SET p_success = TRUE;
    SET p_message = 'Registration cancelled successfully';
    
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `sp_get_event_details`(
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
    
END$$
DELIMITER ;







DELIMITER $$
CREATE PROCEDURE `sp_archive_past_events`()
MODIFIES SQL DATA
BEGIN
    DECLARE done BOOLEAN DEFAULT FALSE;
    DECLARE v_event_id BIGINT UNSIGNED;
    DECLARE v_event_title VARCHAR(255);
    
    DECLARE past_events_cursor CURSOR FOR
        SELECT id, titre
        FROM evenements
        WHERE date_fin < NOW()
        AND etat != 'annule';
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN past_events_cursor;
    
    read_loop: LOOP
        FETCH past_events_cursor INTO v_event_id, v_event_title;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        
        INSERT INTO logs_actions 
        (action, table_affectee, id_enregistrement, details, date_action)
        VALUES 
        ('ARCHIVE', 'evenements', v_event_id, 
         CONCAT('Event archived: ', v_event_title), NOW());
    
    END LOOP;
    
    CLOSE past_events_cursor;
    
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `sp_calculate_event_statistics`()
READS SQL DATA
BEGIN
    DECLARE done BOOLEAN DEFAULT FALSE;
    DECLARE v_event_id BIGINT UNSIGNED;
    DECLARE v_event_title VARCHAR(255);
    DECLARE v_total_participants INT;
    DECLARE v_avg_rating DECIMAL(3, 2);
    
    DECLARE events_cursor CURSOR FOR
        SELECT id, titre
        FROM evenements
        WHERE date_fin < NOW();
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    
    CREATE TEMPORARY TABLE IF NOT EXISTS event_statistics (
        event_id BIGINT UNSIGNED,
        event_title VARCHAR(255),
        total_participants INT,
        avg_rating DECIMAL(3, 2)
    );
    
    OPEN events_cursor;
    
    stats_loop: LOOP
        FETCH events_cursor INTO v_event_id, v_event_title;
        
        IF done THEN
            LEAVE stats_loop;
        END IF;
        
        SET v_total_participants = fn_count_event_participants(v_event_id);
        SET v_avg_rating = fn_get_event_average_rating(v_event_id);
        
        INSERT INTO event_statistics 
        VALUES (v_event_id, v_event_title, v_total_participants, v_avg_rating);
    
    END LOOP;
    
    CLOSE events_cursor;
    
    
    SELECT * FROM event_statistics;
    
    DROP TEMPORARY TABLE IF EXISTS event_statistics;
    
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE `sp_generate_events_report`()
READS SQL DATA
BEGIN
    DECLARE done BOOLEAN DEFAULT FALSE;
    DECLARE v_event_id BIGINT UNSIGNED;
    DECLARE v_event_title VARCHAR(255);
    DECLARE v_event_state VARCHAR(20);
    DECLARE v_participant_count INT;
    
    DECLARE report_cursor CURSOR FOR
        SELECT id, titre, etat
        FROM evenements
        ORDER BY date_debut DESC;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    CREATE TEMPORARY TABLE IF NOT EXISTS events_report (
        event_title VARCHAR(255),
        state VARCHAR(20),
        participant_count INT
    );
    
    OPEN report_cursor;
    
    report_loop: LOOP
        FETCH report_cursor INTO v_event_id, v_event_title, v_event_state;
        
        IF done THEN
            LEAVE report_loop;
        END IF;
        
        SET v_participant_count = fn_count_event_participants(v_event_id);
        
        INSERT INTO events_report 
        VALUES (v_event_title, v_event_state, v_participant_count);
    
    END LOOP;
    
    CLOSE report_cursor;
    
    SELECT * FROM events_report;
    
    DROP TEMPORARY TABLE IF EXISTS events_report;
    
END$$
DELIMITER ;






DELIMITER $$
CREATE TRIGGER `trg_after_registration_update_count`
AFTER INSERT ON participations
FOR EACH ROW
BEGIN
    UPDATE evenements
    SET nombre_participants = nombre_participants + 1
    WHERE id = NEW.evenement_id;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_after_cancellation_decrease_count`
AFTER UPDATE ON participations
FOR EACH ROW
BEGIN
    IF OLD.statut = 'inscrit' AND NEW.statut = 'annule' THEN
        UPDATE evenements
        SET nombre_participants = nombre_participants - 1
        WHERE id = NEW.evenement_id;
    END IF;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_before_registration_check_capacity`
BEFORE INSERT ON participations
FOR EACH ROW
BEGIN
    DECLARE v_is_full BOOLEAN;
    
    SET v_is_full = fn_is_event_full(NEW.evenement_id);
    
    IF v_is_full THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot register: Event is at full capacity';
    END IF;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_after_evaluation_update_average`
AFTER INSERT ON evaluations
FOR EACH ROW
BEGIN
    DECLARE v_new_average DECIMAL(3, 2);
    
    SET v_new_average = fn_get_event_average_rating(NEW.evenement_id);
    
    UPDATE evenements
    SET note_moyenne = v_new_average
    WHERE id = NEW.evenement_id;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_after_evaluation_update_recalculate`
AFTER UPDATE ON evaluations
FOR EACH ROW
BEGIN
    DECLARE v_new_average DECIMAL(3, 2);
    
    SET v_new_average = fn_get_event_average_rating(NEW.evenement_id);
    
    UPDATE evenements
    SET note_moyenne = v_new_average
    WHERE id = NEW.evenement_id;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_update_event_status_on_full`
AFTER UPDATE ON evenements
FOR EACH ROW
BEGIN
    IF NEW.nombre_participants >= NEW.capacite_max AND NEW.etat = 'ouvert' THEN
        UPDATE evenements
        SET etat = 'complet'
        WHERE id = NEW.id;
    END IF;
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_log_registration_action`
AFTER INSERT ON participations
FOR EACH ROW
BEGIN
    INSERT INTO logs_actions 
    (utilisateur_id, action, table_affectee, id_enregistrement, details, date_action)
    VALUES 
    (NEW.utilisateur_id, 'INSCRIPTION', 'participations', NEW.id, 
     CONCAT('User registered to event ID: ', NEW.evenement_id), NOW());
END$$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER `trg_log_cancellation_action`
AFTER UPDATE ON participations
FOR EACH ROW
BEGIN
    IF OLD.statut = 'inscrit' AND NEW.statut = 'annule' THEN
        INSERT INTO logs_actions 
        (utilisateur_id, action, table_affectee, id_enregistrement, details, date_action)
        VALUES 
        (NEW.utilisateur_id, 'ANNULATION', 'participations', NEW.id, 
         CONCAT('User cancelled registration for event ID: ', NEW.evenement_id), NOW());
    END IF;
END$$
DELIMITER ;
