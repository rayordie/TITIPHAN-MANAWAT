<?php
/**
 * File: Skill.php
 * Author: Titiphan Manawat
 * Date: 19 Aug 2026
 * Description: Model representing an individual technical capability or skill.
 */

class Skill {
    public string $skill_name;
    public string $category;
    public string $proficiency_level;

    /**
     * Initializes a new Skill object instance.
     * @param string $skill_name Name of the technical skill.
     * @param string $category Group category (e.g. Programming, Management).
     * @param string $proficiency Proficiency tier (Beginner/Intermediate/Advanced).
     */
    public function __construct(string $skill_name, string $category, string $proficiency) {
        $this->skill_name = $skill_name;
        $this->category = $category;
        $this->proficiency_level = $proficiency;
    }
}