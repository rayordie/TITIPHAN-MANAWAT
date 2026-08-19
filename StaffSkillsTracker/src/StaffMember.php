<?php
/**
 * File: StaffMember.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Core abstract/base model handling generic staff information and skill collections.
 */

require_once 'Skill.php';

class StaffMember {
    public string $name;
    public string $job_title;
    public string $department;
    public int $years_experience;
    
    // Fixed array structure allocating slots for up to 10 Skill object pointers
    public array $skills = [];
    public int $skill_count = 0;

    /**
     * Static Factory Method: Generates an instance populated with comprehensive attributes.
     */
    public static function createFull(string $name, string $job_title, string $department, int $years_experience): self {
        $instance = new static();
        $instance->name = $name;
        $instance->job_title = $job_title;
        $instance->department = $department;
        $instance->years_experience = $years_experience;
        return $instance;
    }

    /**
     * Static Factory Method: Generates an instance using defaults for missing context fields.
     */
    public static function createWithNameOnly(string $name): self {
        $instance = new static();
        $instance->name = $name;
        $instance->job_title = "Unassigned";
        $instance->department = "General";
        $instance->years_experience = 0;
        return $instance;
    }

    /**
     * Weakly references/aggregates a single Skill object up to a rigid limit constraint of 10.
     * @param Skill $skill Object instance to combine.
     * @return void
     */
    public function add_skill(Skill $skill): void {
        if ($this->skill_count < 10) {
            $this->skills[] = $skill;
            $this->skill_count++;
            echo ">> Skill successfully added to member profiles.\n";
        } else {
            echo ">> Action blocked: Maximum storage limit of 10 skills has been hit.\n";
        }
    }

    /**
     * Placeholder descriptor definition intended to be overridden during extension pipelines.
     * @return string Formatted summary breakdown.
     */
    public function get_staff_summary(): string {
        return "Staff Name: {$this->name} | Department: {$this->department}";
    }
}