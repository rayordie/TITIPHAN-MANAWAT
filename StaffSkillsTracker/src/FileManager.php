<?php
/**
 * File: FileManager.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Utility coordinator executing secure persistent data storage management actions.
 */

require_once 'PermanentStaff.php';
require_once 'ContractStaff.php';
require_once 'Skill.php';

class FileManager {
    private string $storage_file = 'staff_data.txt';

    /**
     * Serializes arrays containing runtime objects cleanly into clear layout blocks.
     */
    public function save_to_file(array $staff_list): void {
        $file_handle = fopen($this->storage_file, 'w');
        if (!$file_handle) {
            echo ">> Fault detected: Serialization interface failed to acquire lock permissions.\n";
            return;
        }

        foreach ($staff_list as $employee) {
            $type = get_class($employee);
            $end_date = ($employee instanceof ContractStaff) ? $employee->contract_end_date : 'N/A';
            
            // Record structured line token string
            $line_data = sprintf(
                "STAFF|%s|%s|%s|%s|%d|%s\n",
                $type, $employee->name, $employee->job_title, $employee->department, $employee->years_experience, $end_date
            );
            fwrite($file_handle, $line_data);

            // Directly append aggregated skill subsets beneath their parent record block
            foreach ($employee->skills as $skill) {
                $skill_data = sprintf(
                    "SKILL|%s|%s|%s\n",
                    $skill->skill_name, $skill->category, $skill->proficiency_level
                );
                fwrite($file_handle, $skill_data);
            }
        }
        fclose($file_handle);
        echo ">> Runtime system parameters committed safely to file system repository storage map.\n";
    }

    /**
     * Safely processes token strings to reconstitute identical decoupled objects into memory.
     */
    public function load_from_file(): array {
        if (!file_exists($this->storage_file)) {
            return [];
        }

        $file_handle = fopen($this->storage_file, 'r');
        $staff_list = [];
        $current_employee = null;

        while (($line = fgets($file_handle)) !== false) {
            $line = trim($line);
            if (empty($line)) continue;

            $parts = explode('|', $line);
            if ($parts[0] === 'STAFF') {
                $type = $parts[1];
                $name = $parts[2];
                $title = $parts[3];
                $dept = $parts[4];
                $years = (int)$parts[5];
                $end_date = $parts[6];

                if ($type === 'PermanentStaff') {
                    $current_employee = PermanentStaff::createFull($name, $title, $dept, $years);
                } else {
                    $current_employee = ContractStaff::createFull($name, $title, $dept, $years);
                    $current_employee->contract_end_date = $end_date;
                }
                $staff_list[] = $current_employee;
            } elseif ($parts[0] === 'SKILL' && $current_employee !== null) {
                $skill = new Skill($parts[1], $parts[2], $parts[3]);
                $current_employee->add_skill($skill);
            }
        }
        fclose($file_handle);
        return $staff_list;
    }
}