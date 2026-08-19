<?php
/**
 * File: ContractStaff.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Specialized extension tracking Contract-specific resource attributes.
 */

require_once 'StaffMember.php';

class ContractStaff extends StaffMember {
    public string $contract_end_date;

    /**
     * Custom override incorporating specific short-term duration endpoints dynamically.
     */
    public function get_staff_summary(): string {
        return "[CONTRACT STAFF] Name: {$this->name} | Title: {$this->job_title} | End Date: {$this->contract_end_date}";
    }
}