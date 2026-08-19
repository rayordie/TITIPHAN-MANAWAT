<?php
/**
 * File: StaffTrackerApp.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Interactive entry routing engine running menu selection processes.
 */

require_once 'src/PermanentStaff.php';
require_once 'src/ContractStaff.php';
require_once 'src/FileManager.php';

class StaffTrackerApp {
    private array $staff_list = [];
    private FileManager $file_manager;

    public function __construct() {
        $this->file_manager = new FileManager();
        // Automatically attempt to populate runtime elements on application launch
        $this->staff_list = $this->file_manager->load_from_file();
    }

    public function run(): void {
        $active = true;
        while ($active) {
            echo "\n===== NOVA SOFT SOLUTIONS SKILLS TRACKER SYSTEM =====\n";
            echo "1. Register New Staff Profile\n";
            echo "2. Append Skill Capability to Profile\n";
            echo "3. Query Personnel Records via Capability Criteria\n";
            echo "4. Print Global System Database Profiles\n";
            echo "5. Export Changes to File System Disk Storage\n";
            echo "6. Import Records from Data Storage\n";
            echo "7. Shutdown Application Engine\n";
            echo "Select Option Number: ";

            $selection = trim(fgets(STDIN));

            switch ($selection) {
                case '1': $this->register_staff(); break;
                case '2': $this->append_skill(); break;
                case '3': $this->query_skills(); break;
                case '4': $this->print_database(); break;
                case '5': $this->file_manager->save_to_file($this->staff_list); break;
                case '6': $this->staff_list = $this->file_manager->load_from_file(); break;
                case '7': $active = false; break;
                default: echo ">> Input Error: Please enter a numeric option corresponding to menu configurations.\n";
            }
        }
    }

    private function register_staff(): void {
        echo "Select Classification (1: Permanent, 2: Contractor): ";
        $type = trim(fgets(STDIN));
        echo "Enter Full Name: ";
        $name = trim(fgets(STDIN));
        echo "Enter Job Title: ";
        $title = trim(fgets(STDIN));
        echo "Enter Designated Department: ";
        $dept = trim(fgets(STDIN));
        echo "Enter Total Years of Experience: ";
        $years = (int)trim(fgets(STDIN));

        if ($type === '2') {
            $employee = ContractStaff::createFull($name, $title, $dept, $years);
            echo "Enter Contract End Date (DD/MM/YYYY): ";
            $employee->contract_end_date = trim(fgets(STDIN));
        } else {
            $employee = PermanentStaff::createFull($name, $title, $dept, $years);
        }

        $this->staff_list[] = $employee;
        echo ">> Registration module committed profile into temporary program tracking memory structure successfully.\n";
    }

    private function append_skill(): void {
        echo "Enter Employee Name: ";
        $name = trim(fgets(STDIN));
        $target = null;

        foreach ($this->staff_list as $employee) {
            if (strcasecmp($employee->name, $name) === 0) {
                $target = $employee;
                break;
            }
        }

        if (!$target) {
            echo ">> Processing failure: No registration profile matches query string constraints.\n";
            return;
        }

        echo "Enter Skill Name: ";
        $s_name = trim(fgets(STDIN));
        echo "Enter Category Classification: ";
        $s_cat = trim(fgets(STDIN));
        echo "Enter Proficiency Tier (Beginner/Intermediate/Advanced): ";
        $s_tier = trim(fgets(STDIN));

        $target->add_skill(new Skill($s_name, $s_cat, $s_tier));
    }

    private function query_skills(): void {
        echo "Enter Target Skill Name to query against: ";
        $skill_query = trim(fgets(STDIN));
        $matches = 0;

        echo "\nMatches Found:\n";
        foreach ($this->staff_list as $employee) {
            foreach ($employee->skills as $skill) {
                if (strcasecmp($skill->skill_name, $skill_query) === 0) {
                    echo "- " . $employee->get_staff_summary() . " Tier: [{$skill->proficiency_level}]\n";
                    $matches++;
                    break;
                }
            }
        }
        if ($matches === 0) echo "No database entries matched requested key arguments.\n";
    }

    private function print_database(): void {
        if (empty($this->staff_list)) {
            echo ">> Global tracking indexes currently register empty metrics initialization status.\n";
            return;
        }

        foreach ($this->staff_list as $employee) {
            echo "\n" . $employee->get_staff_summary() . "\n";
            if ($employee->skill_count === 0) {
                echo "  (No technical skill profiles linked currently)\n";
            } else {
                foreach ($employee->skills as $skill) {
                    echo "  * Skill: {$skill->skill_name} | Cat: {$skill->category} | [{$skill->proficiency_level}]\n";
                }
            }
        }
    }
}

// Global invocation thread entry wrapper layer
$application_instance = new StaffTrackerApp();
$application_instance->run();