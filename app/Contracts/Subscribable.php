<?php

namespace App\Contracts;

/**
 * Marker interface for Purchasable models whose access is time-limited —
 * a purchase grants the chosen number of months and must be renewed
 * afterwards. Implemented by Section, Book and User (teacher subscription).
 * Purchasable models that don't implement this (DTM/sertifikat/til imtihoni
 * testlari) keep the older one-time, never-expiring purchase behavior.
 */
interface Subscribable {}
