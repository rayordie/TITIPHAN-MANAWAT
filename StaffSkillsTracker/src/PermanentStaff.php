<?php
/**
 * File: PermanentStaff.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Specialized extension handling Permanent corporate staff member variations.
 */

require_once 'StaffMember.php';

class PermanentStaff extends StaffMember {
    
    /**
     * Custom override reflecting polymorphic formatting behavior for full-time members.
     */
    public function get_staff_summary(): string {
        return "[PERMANENT STAFF] Name: {$this->name} | Title: {$this->job_title} | Experience: {$this->years_experience} Years";
    }
}