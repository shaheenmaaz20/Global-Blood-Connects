<?php

return [
    // Auth
    'login_success'          => 'Login successful.',
    'logout_success'         => 'Logged out.',
    'invalid_credentials'    => 'Invalid email or password.',

    // Donor statuses
    'pending_verification'   => 'Pending verification',
    'active'                 => 'Active',
    'deferred'               => 'Deferred',
    'deceased'               => 'Deceased',

    // Donation statuses
    'registered'             => 'Registered',
    'collected'              => 'Collected',
    'testing'                => 'In laboratory testing',
    'completed'              => 'Completed',

    // Blood unit statuses
    'quarantined'            => 'Quarantined',
    'released'               => 'Released',
    'reserved'               => 'Reserved',
    'issued'                 => 'Issued',
    'discarded'              => 'Discarded',
    'recalled'               => 'Recalled',
    'expired'                => 'Expired',

    // Request statuses
    'pending'                => 'Pending',
    'processing'             => 'Processing',
    'fulfilled'              => 'Fulfilled',
    'cancelled'              => 'Cancelled',

    // Eligibility
    'eligible'               => 'Eligible to donate',
    'deferred_temporary'     => 'Temporarily deferred',
    'deferred_permanent'     => 'Permanently deferred',

    // Errors
    'consent_required'       => 'Consent is required for this action.',
    'institution_inactive'   => 'This institution is not active.',
    'tenant_context_missing' => 'Institution context is unavailable.',
    'unit_not_available'     => 'Blood unit is not available.',
    'donor_not_found'        => 'Donor not found at this institution.',

    // Reported history
    'history_submitted'      => 'History submitted. Staff verification is required before this affects eligibility.',
];
