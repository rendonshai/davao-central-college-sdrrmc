<?php
/**
 * Calendar API Functions
 * Google Calendar integration for SDRRMC Coordinator
 */

/**
 * Ensure calendar_events table exists
 */
function ensureCalendarEventsTableExists() {
    global $conn;

    $conn->exec(
        "CREATE TABLE IF NOT EXISTS calendar_events (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description LONGTEXT,
            event_date DATE NOT NULL,
            start_time TIME,
            end_time TIME,
            location VARCHAR(255),
            event_type ENUM('meeting', 'training', 'drill', 'inspection', 'coordination', 'other') DEFAULT 'meeting',
            priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
            status ENUM('scheduled', 'completed', 'cancelled', 'postponed') DEFAULT 'scheduled',
            attendees TEXT,
            google_event_id VARCHAR(255),
            reminder_minutes INT DEFAULT 15,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_event_date (event_date),
            INDEX idx_event_type (event_type),
            INDEX idx_status (status)
        )"
    );
}

/**
 * Get calendar events for a user
 */
function getCalendarEvents($user_id, $start_date = null, $end_date = null, $status = null) {
    global $conn;

    ensureCalendarEventsTableExists();

    $query = "SELECT * FROM calendar_events WHERE user_id = ?";
    $params = [$user_id];

    if ($start_date && $end_date) {
        $query .= " AND event_date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    } elseif ($start_date) {
        $query .= " AND event_date >= ?";
        $params[] = $start_date;
    } elseif ($end_date) {
        $query .= " AND event_date <= ?";
        $params[] = $end_date;
    }

    if ($status) {
        $query .= " AND status = ?";
        $params[] = $status;
    }

    $query .= " ORDER BY event_date ASC, start_time ASC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get a single calendar event
 */
function getCalendarEvent($event_id, $user_id) {
    global $conn;

    ensureCalendarEventsTableExists();

    $stmt = $conn->prepare("SELECT * FROM calendar_events WHERE id = ? AND user_id = ?");
    $stmt->execute([$event_id, $user_id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Create a new calendar event
 */
function createCalendarEvent($user_id, $event_data) {
    global $conn;

    ensureCalendarEventsTableExists();

    // Validate required fields
    if (empty($event_data['title']) || empty($event_data['event_date'])) {
        return ['error' => 'Title and event date are required'];
    }

    // Prepare data
    $attendees = !empty($event_data['attendees']) ? json_encode($event_data['attendees']) : null;

    $stmt = $conn->prepare(
        "INSERT INTO calendar_events
         (user_id, title, description, event_date, start_time, end_time, location,
          event_type, priority, status, attendees, reminder_minutes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $result = $stmt->execute([
        $user_id,
        $event_data['title'],
        $event_data['description'] ?? null,
        $event_data['event_date'],
        $event_data['start_time'] ?? null,
        $event_data['end_time'] ?? null,
        $event_data['location'] ?? null,
        $event_data['event_type'] ?? 'meeting',
        $event_data['priority'] ?? 'medium',
        $event_data['status'] ?? 'scheduled',
        $attendees,
        $event_data['reminder_minutes'] ?? 15
    ]);

    if ($result) {
        $event_id = $conn->lastInsertId();

        // Sync with Google Calendar if user has Google access
        $google_event_id = syncEventToGoogleCalendar($event_id, $user_id);
        if ($google_event_id) {
            $update_stmt = $conn->prepare("UPDATE calendar_events SET google_event_id = ? WHERE id = ?");
            $update_stmt->execute([$google_event_id, $event_id]);
        }

        return ['success' => true, 'event_id' => $event_id];
    }

    return ['error' => 'Failed to create calendar event'];
}

/**
 * Update a calendar event
 */
function updateCalendarEvent($event_id, $user_id, $event_data) {
    global $conn;

    ensureCalendarEventsTableExists();

    // Check if event exists and belongs to user
    $existing_event = getCalendarEvent($event_id, $user_id);
    if (!$existing_event) {
        return ['error' => 'Event not found'];
    }

    // Prepare data
    $attendees = !empty($event_data['attendees']) ? json_encode($event_data['attendees']) : null;

    $stmt = $conn->prepare(
        "UPDATE calendar_events SET
         title = ?, description = ?, event_date = ?, start_time = ?, end_time = ?,
         location = ?, event_type = ?, priority = ?, status = ?, attendees = ?,
         reminder_minutes = ?, updated_at = CURRENT_TIMESTAMP
         WHERE id = ? AND user_id = ?"
    );

    $result = $stmt->execute([
        $event_data['title'] ?? $existing_event['title'],
        $event_data['description'] ?? $existing_event['description'],
        $event_data['event_date'] ?? $existing_event['event_date'],
        $event_data['start_time'] ?? $existing_event['start_time'],
        $event_data['end_time'] ?? $existing_event['end_time'],
        $event_data['location'] ?? $existing_event['location'],
        $event_data['event_type'] ?? $existing_event['event_type'],
        $event_data['priority'] ?? $existing_event['priority'],
        $event_data['status'] ?? $existing_event['status'],
        $attendees ?? $existing_event['attendees'],
        $event_data['reminder_minutes'] ?? $existing_event['reminder_minutes'],
        $event_id,
        $user_id
    ]);

    if ($result) {
        // Update Google Calendar if synced
        if (!empty($existing_event['google_event_id'])) {
            updateGoogleCalendarEvent($event_id, $user_id);
        }

        return ['success' => true];
    }

    return ['error' => 'Failed to update calendar event'];
}

/**
 * Delete a calendar event
 */
function deleteCalendarEvent($event_id, $user_id) {
    global $conn;

    ensureCalendarEventsTableExists();

    // Get event to check Google sync
    $event = getCalendarEvent($event_id, $user_id);
    if (!$event) {
        return ['error' => 'Event not found'];
    }

    // Delete from Google Calendar if synced
    if (!empty($event['google_event_id'])) {
        deleteGoogleCalendarEvent($event['google_event_id'], $user_id);
    }

    $stmt = $conn->prepare("DELETE FROM calendar_events WHERE id = ? AND user_id = ?");
    $result = $stmt->execute([$event_id, $user_id]);

    if ($result) {
        return ['success' => true];
    }

    return ['error' => 'Failed to delete calendar event'];
}

/**
 * Sync event to Google Calendar
 */
function syncEventToGoogleCalendar($event_id, $user_id) {
    $event = getCalendarEvent($event_id, $user_id);
    if (!$event) {
        return false;
    }

    // Get user's Google access token
    $google_token = getUserGoogleToken($user_id);
    if (!$google_token) {
        return false;
    }

    // Prepare Google Calendar event data
    $google_event = [
        'summary' => $event['title'],
        'description' => $event['description'],
        'location' => $event['location'],
        'start' => [
            'dateTime' => $event['event_date'] . 'T' . ($event['start_time'] ?: '00:00:00'),
            'timeZone' => 'Asia/Manila'
        ],
        'end' => [
            'dateTime' => $event['event_date'] . 'T' . ($event['end_time'] ?: '23:59:59'),
            'timeZone' => 'Asia/Manila'
        ]
    ];

    // Add attendees if present
    if (!empty($event['attendees'])) {
        $attendees = json_decode($event['attendees'], true);
        if (is_array($attendees)) {
            $google_event['attendees'] = array_map(function($email) {
                return ['email' => $email];
            }, $attendees);
        }
    }

    // Add reminders
    $google_event['reminders'] = [
        'useDefault' => false,
        'overrides' => [
            ['method' => 'email', 'minutes' => $event['reminder_minutes']],
            ['method' => 'popup', 'minutes' => $event['reminder_minutes']]
        ]
    ];

    // Make API call to Google Calendar
    $ch = curl_init(GOOGLE_CALENDAR_URL . '/calendars/primary/events');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($google_event));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $google_token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200) {
        $response_data = json_decode($response, true);
        return $response_data['id'] ?? false;
    }

    return false;
}

/**
 * Update Google Calendar event
 */
function updateGoogleCalendarEvent($event_id, $user_id) {
    $event = getCalendarEvent($event_id, $user_id);
    if (!$event || empty($event['google_event_id'])) {
        return false;
    }

    $google_token = getUserGoogleToken($user_id);
    if (!$google_token) {
        return false;
    }

    // Prepare update data (same as create)
    $google_event = [
        'summary' => $event['title'],
        'description' => $event['description'],
        'location' => $event['location'],
        'start' => [
            'dateTime' => $event['event_date'] . 'T' . ($event['start_time'] ?: '00:00:00'),
            'timeZone' => 'Asia/Manila'
        ],
        'end' => [
            'dateTime' => $event['event_date'] . 'T' . ($event['end_time'] ?: '23:59:59'),
            'timeZone' => 'Asia/Manila'
        ]
    ];

    if (!empty($event['attendees'])) {
        $attendees = json_decode($event['attendees'], true);
        if (is_array($attendees)) {
            $google_event['attendees'] = array_map(function($email) {
                return ['email' => $email];
            }, $attendees);
        }
    }

    $google_event['reminders'] = [
        'useDefault' => false,
        'overrides' => [
            ['method' => 'email', 'minutes' => $event['reminder_minutes']],
            ['method' => 'popup', 'minutes' => $event['reminder_minutes']]
        ]
    ];

    // Update API call
    $ch = curl_init(GOOGLE_CALENDAR_URL . '/calendars/primary/events/' . $event['google_event_id']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($google_event));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $google_token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $http_code === 200;
}

/**
 * Delete Google Calendar event
 */
function deleteGoogleCalendarEvent($google_event_id, $user_id) {
    $google_token = getUserGoogleToken($user_id);
    if (!$google_token) {
        return false;
    }

    $ch = curl_init(GOOGLE_CALENDAR_URL . '/calendars/primary/events/' . $google_event_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $google_token
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $http_code === 204;
}

/**
 * Get user's Google access token
 */
function getUserGoogleToken($user_id) {
    return getValidGoogleToken($user_id);
}

/**
 * Get upcoming events for dashboard
 */
function getUpcomingEvents($user_id, $limit = 5) {
    global $conn;

    ensureCalendarEventsTableExists();

    $stmt = $conn->prepare(
        "SELECT * FROM calendar_events
         WHERE user_id = ? AND event_date >= CURDATE() AND status = 'scheduled'
         ORDER BY event_date ASC, start_time ASC LIMIT ?"
    );
    $stmt->execute([$user_id, $limit]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get events for a specific date
 */
function getEventsByDate($user_id, $date) {
    global $conn;

    ensureCalendarEventsTableExists();

    $stmt = $conn->prepare(
        "SELECT * FROM calendar_events
         WHERE user_id = ? AND event_date = ?
         ORDER BY start_time ASC"
    );
    $stmt->execute([$user_id, $date]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}